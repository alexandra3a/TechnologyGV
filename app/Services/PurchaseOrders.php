<?php

namespace App\Services;

use App\Models\{OrdenCompra, OrdenCompraDetalle, OrdenCompraEvento, OrdenVentaProductos, Proveedores, Estados};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrders
{
    public function pendingQuery(string $search = '')
    {
        $query = OrdenVentaProductos::with(['Productos', 'OrdenVenta.Cotizaciones.Oportunidades.Monedas',
                'OrdenVenta.Cotizaciones.Oportunidades.Clientes', 'CotizacionProducto.Proveedor'])
            ->where('state', 1)->whereNull('orden_compra_id')
            ->whereHas('OrdenVenta', fn ($q) => $q->readyForPurchase())
            ->whereHas('Productos', fn ($q) => $q->where('state', 1))
            ->where('cantidad', '>', function ($q) {
                $q->from('orden_compra_detalles as detalle')->selectRaw('COALESCE(SUM(detalle.cantidad), 0)')
                    ->whereColumn('detalle.orden_venta_producto_id', 'orden_venta_productos.id')
                    ->whereExists(fn ($order) => $order->selectRaw('1')->from('orden_compra')
                        ->whereColumn('orden_compra.id', 'detalle.orden_compra_id')->where('orden_compra.state', 1));
            })
            ->withSum(['ComprasDetalles as cantidad_comprada' => fn ($q) => $q->whereHas('OrdenCompra', fn ($order) => $order->where('state', 1))], 'cantidad');

        $term = trim($search);
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($filter) use ($term, $operator) {
                $filter->whereHas('Productos', fn ($product) => $product->where('producto', $operator, '%'.$term.'%')
                    ->orWhere('numero_parte', $operator, '%'.$term.'%'))
                    ->orWhereHas('OrdenVenta', fn ($sale) => $sale->where('numero_orden_compra', $operator, '%'.$term.'%'))
                    ->orWhereHas('CotizacionProducto.Proveedor', fn ($supplier) => $supplier->where('razon_social', $operator, '%'.$term.'%'));
                if (ctype_digit($term)) $filter->orWhere('orden_venta_id', (int) $term);
            });
        }
        return $query;
    }

    public function lines(OrdenCompra $order)
    {
        // Legacy orders keep their original rows; no historical data is rewritten.
        $lines = $order->Detalles()->with('Productos', 'Origen.OrdenVenta')->get();
        return $lines->isNotEmpty() ? $lines : $order->ProductosAnteriores()->with('Productos', 'OrdenVenta')->get();
    }

    public function create(array $data, int $userId): OrdenCompra
    {
        return DB::transaction(function () use ($data, $userId) {
            $ids = collect($data['lineas'])->pluck('id')->sort()->values();
            $sources = $this->pendingQuery()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            if ($sources->count() !== $ids->count()) {
                $this->invalid('lineas', 'Uno de los productos ya no está pendiente. Actualice la selección.');
            }
            // Re-read allocations after acquiring source locks, including concurrent purchases.
            foreach ($data['lineas'] as $line) {
                $source = $sources[$line['id']];
                $bought = $source->ComprasDetalles()->whereHas('OrdenCompra', fn ($q) => $q->where('state', 1))->sum('cantidad');
                if ((float) $line['cantidad'] > round((float) $source->cantidad - (float) $bought, 3)) {
                    $this->invalid('lineas', 'La cantidad supera el saldo pendiente del producto '.$source->productos_id.'.');
                }
            }
            $supplier = Proveedores::where('state', 1)->where('tipos_empresas_id', 1)->findOrFail($data['proveedores_id']);
            $order = new OrdenCompra;
            $order->proveedores_id = $supplier->id;
            $order->proveedor = $supplier->razon_social;
            $order->ruc = $supplier->ruc_dni;
            $order->moneda_id = $data['moneda_id'];
            $order->ejecutivo = $data['ejecutivo'] ?? '';
            $order->numero_cuenta = $data['numero_cuenta'] ?? '';
            $this->bankAccount($order, $data);
            $order->comentario = $data['comentario'] ?? '';
            $order->estados_id = Estados::where('state', 1)->where('id', 1)->value('id')
                ?? Estados::where('state', 1)->orderBy('id')->value('id');
            if (!$order->estados_id) $this->invalid('estados_id', 'Configure un estado activo para registrar la orden.');
            $order->state = 1;
            $order->created_by = $userId;
            $order->save();
            $order->numero = str_pad($order->id, 6, '0', STR_PAD_LEFT);
            $order->save();
            foreach ($data['lineas'] as $line) {
                $detail = new OrdenCompraDetalle;
                $detail->orden_compra_id = $order->id;
                $detail->orden_venta_producto_id = $line['id'];
                $detail->productos_id = $sources[$line['id']]->productos_id;
                $this->price($detail, $line);
                $detail->save();
            }
            $this->totals($order);
            $this->event($order, $userId, 'Orden registrada con '.count($data['lineas']).' producto(s).');
            return $order;
        });
    }

    public function update(OrdenCompra $order, array $data, int $userId): OrdenCompra
    {
        return DB::transaction(function () use ($order, $data, $userId) {
            // Use the same lock order as creation: sources, then purchase header.
            $modern = $order->Detalles()->exists();
            $lines = $this->lines($order);
            $sourceIds = $modern ? $lines->pluck('orden_venta_producto_id') : $lines->pluck('id');
            $sources = OrdenVentaProductos::whereIn('id', $sourceIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            if ($sources->count() !== $sourceIds->unique()->count()) {
                $this->invalid('lineas', 'No se encontró una de las líneas de venta originales de esta compra.');
            }
            $order = OrdenCompra::where('state', 1)->lockForUpdate()->findOrFail($order->id);
            $lines = $this->lines($order)->keyBy('id');
            $ids = collect($data['lineas'])->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            if ($ids !== $lines->keys()->sort()->values()->all()) {
                $this->invalid('lineas', 'Los productos no corresponden al detalle completo de esta orden.');
            }
            if (isset($data['proveedores_id']) && (int) $data['proveedores_id'] !== (int) $order->proveedores_id) {
                $this->invalid('proveedores_id', 'El proveedor de una orden registrada no puede cambiarse.');
            }
            if (isset($data['moneda_id']) && (int) $data['moneda_id'] !== (int) $order->moneda_id) {
                $this->invalid('moneda_id', 'La moneda de una orden registrada no puede cambiarse.');
            }
            foreach ($data['lineas'] as $line) {
                $detail = $lines[$line['id']];
                $sourceId = $modern ? $detail->orden_venta_producto_id : $detail->id;
                $source = $sources[$sourceId];
                if ($modern) {
                    $other = $source->ComprasDetalles()->where('orden_compra_id', '!=', $order->id)
                        ->whereHas('OrdenCompra', fn ($q) => $q->where('state', 1))->sum('cantidad');
                    if ((float) $line['cantidad'] > round((float) $source->cantidad - (float) $other, 3)) {
                        $this->invalid('lineas', 'La cantidad supera el saldo disponible para esta orden.');
                    }
                } elseif ((float) $line['cantidad'] !== (float) $detail->cantidad) {
                    $this->invalid('lineas', 'La cantidad de una compra histórica se conserva; puede actualizar su costo.');
                }
                $this->price($detail, $line);
                if (!$modern) $detail->updated_by = $userId;
                $detail->save();
            }
            $before = $order->estados_id;
            foreach (['ejecutivo', 'numero_cuenta', 'banco', 'cci', 'comentario', 'estados_id'] as $field) {
                if (array_key_exists($field, $data)) $order->$field = $data[$field] ?? '';
            }
            if (array_key_exists('cuenta_bancaria_id', $data)) $this->bankAccount($order, $data);
            $order->updated_by = $userId;
            $this->totals($order);
            $description = 'Datos, cantidades y costos actualizados.';
            if ((int) $before !== (int) $order->estados_id) {
                $description .= ' Estado: '.(Estados::find($before)?->estado ?? 'Sin estado').' → '.Estados::find($order->estados_id)->estado.'.';
            }
            $this->event($order, $userId, $description);
            return $order;
        });
    }

    public function totals(OrdenCompra $order): void
    {
        $lines = $this->lines($order);
        $order->monto_subtotal = round($lines->sum('importe_subtotal'), 2);
        $order->monto_igv = round($lines->sum('importe_igv'), 2);
        $order->monto_total = round($lines->sum('importe_total'), 2);
        if ($order->monto_total > 999999999999.99) {
            $this->invalid('lineas', 'El total de la orden supera el máximo permitido. Divida la compra en varias órdenes.');
        }
        $order->save();
    }

    private function price($detail, array $line): void
    {
        $detail->cantidad = $line['cantidad'];
        $detail->costo_compra = $line['costo'];
        $detail->importe_subtotal = round((float) $line['cantidad'] * (float) $line['costo'], 2);
        $detail->importe_igv = round($detail->importe_subtotal * 0.18, 2);
        $detail->importe_total = round($detail->importe_subtotal + $detail->importe_igv, 2);
        if (!is_finite($detail->importe_total) || $detail->importe_total > 999999999999.99) {
            $this->invalid('lineas', 'El importe de un producto supera el máximo permitido. Revise la cantidad y el costo.');
        }
    }

    private function bankAccount(OrdenCompra $order, array $data): void
    {
        $query = \App\Models\ProveedorCuenta::where('proveedores_id', $order->proveedores_id)
            ->where('moneda_id', $order->moneda_id)->where('state', true);
        if (!empty($data['cuenta_bancaria_id'])) {
            $account = $query->lockForUpdate()->find($data['cuenta_bancaria_id']);
            if (!$account) $this->invalid('cuenta_bancaria_id', 'La cuenta debe pertenecer al proveedor y a la moneda de esta compra.');
            $order->cuenta_bancaria_id = $account->id;
            $order->banco = $account->banco;
            $order->numero_cuenta = $account->numero_cuenta;
            $order->cci = $account->cci;
        } elseif ($query->exists()) {
            $this->invalid('cuenta_bancaria_id', 'Seleccione una cuenta bancaria del proveedor en la moneda de compra.');
        } else {
            $order->cuenta_bancaria_id = null;
            $order->banco = $data['banco'] ?? null;
            $order->cci = $data['cci'] ?? null;
        }
    }

    private function event(OrdenCompra $order, int $userId, string $description): void
    {
        OrdenCompraEvento::create(['orden_compra_id' => $order->id, 'usuarios_id' => $userId,
            'descripcion' => $description, 'created_at' => now()]);
    }

    private function invalid(string $field, string $message): void
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
