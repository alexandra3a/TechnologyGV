<?php

namespace App\Http\Controllers;

use App\Clases\Fechas;
use App\Http\Requests\PurchaseOrderRequest;
use App\Models\{OrdenCompra, Proveedores, Monedas, Estados};
use App\Services\PurchaseOrders;
use App\Support\{ModuleListing, OrderListings};
use Illuminate\Http\Request;
use PDF;

class OrdenCompraController extends Controller
{
    public function __construct(private PurchaseOrders $purchases) {}

    public function index(Request $request)
    {
        $request->validate(['proveedor_id' => ['nullable', 'integer', 'min:1']]);
        $query = OrdenCompra::with('Estados', 'Monedas')->where('state', 1);
        $term = trim((string) $request->input('search', ''));
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($filter) use ($term, $operator) {
                $filter->where('proveedor', $operator, '%'.$term.'%')->orWhere('ruc', $operator, '%'.$term.'%')
                    ->orWhere('ejecutivo', $operator, '%'.$term.'%')->orWhere('numero', $operator, '%'.$term.'%');
                if (ctype_digit($term)) $filter->orWhere('id', (int) $term);
            });
        }
        if ($request->filled('proveedor_id')) {
            // Historical orders have a supplier snapshot but no supplier ID.
            $supplier = Proveedores::where('tipos_empresas_id', 1)->find($request->input('proveedor_id'));
            $query->where(function ($q) use ($supplier, $request) {
                $q->where('proveedores_id', $request->input('proveedor_id'));
                if ($supplier && $supplier->ruc_dni) {
                    $q->orWhere(fn ($old) => $old->whereNull('proveedores_id')->where('ruc', $supplier->ruc_dni));
                }
            });
        }
        $orden_compra = OrderListings::paginate($query, $request);
        if ($request->ajax()) {
            return ModuleListing::response($orden_compra, 'ordencompra.table-listing', compact('orden_compra'));
        }
        $estados = Estados::where('state', 1)->get();
        $proveedores = $this->suppliers();
        return view('ordencompra.index', compact('orden_compra', 'estados', 'proveedores'));
    }

    public function create(Request $request)
    {
        $proveedores = $this->suppliers();
        $monedas = Monedas::where('state', 1)->get();
        $pendientes = $this->pending($request);
        return view('ordencompra.create', compact('proveedores', 'monedas', 'pendientes'));
    }

    public function pendingProducts(Request $request)
    {
        $pendientes = $this->pending($request);
        return response()->json(['state' => 1,
            'tabla' => view('ordencompra.pending-products', compact('pendientes'))->render(),
            'paginacion' => $pendientes->links()->render()]);
    }

    public function selected(Request $request)
    {
        $data = $request->validate(['ordenventaproductos_id' => ['required', 'array', 'min:1', 'max:200'],
            'ordenventaproductos_id.*' => ['required', 'integer', 'distinct']]);
        $ordenproductos = $this->purchases->pendingQuery()->whereIn('id', $data['ordenventaproductos_id'])->get();
        abort_unless($ordenproductos->count() === count($data['ordenventaproductos_id']), 422, 'La selección contiene productos que ya no están pendientes.');
        return response()->json(['state' => 1, 'ordenproductos' => $ordenproductos]);
    }

    public function store(PurchaseOrderRequest $request)
    {
        $order = $this->purchases->create($request->validated(), $request->user()->id);
        return response()->json(['state' => 1, 'message' => 'Orden de compra registrada correctamente.',
            'id' => $order->id, 'url' => route('showOrdenCompra', $order->id)], 201);
    }

    public function show($id)
    {
        $ordencompra = OrdenCompra::with(['Monedas', 'Estados', 'Eventos.Usuario'])->where('state', 1)->findOrFail($id);
        $ordenproductos = $this->purchases->lines($ordencompra);
        $estados = Estados::where('state', 1)->get();
        $moderna = $ordencompra->Detalles()->exists();
        return view('ordencompra.detail', compact('ordencompra', 'ordenproductos', 'estados', 'moderna'));
    }

    public function updateOrder($id, PurchaseOrderRequest $request)
    {
        $order = OrdenCompra::where('state', 1)->findOrFail($id);
        $order = $this->purchases->update($order, $request->validated(), $request->user()->id);
        return response()->json(['state' => 1, 'message' => 'Orden actualizada correctamente.',
            'subtotal' => $order->monto_subtotal, 'igv' => $order->monto_igv, 'total' => $order->monto_total]);
    }

    public function update(Request $request)
    {
        // Keep the existing single-line endpoint, with ownership and quantity validation.
        $data = $request->validate(['orden_compra_id' => ['required', 'integer'],
            'orden_compra_producto_id' => ['required', 'integer'],
            'cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,3'],
            'costo' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,5']]);
        $order = OrdenCompra::where('state', 1)->findOrFail($data['orden_compra_id']);
        $lines = $this->purchases->lines($order);
        abort_unless($lines->contains('id', $data['orden_compra_producto_id']), 404);
        $payload = ['estados_id' => $order->estados_id, 'lineas' => $lines->map(fn ($line) => [
            'id' => $line->id, 'cantidad' => $line->id == $data['orden_compra_producto_id'] ? $data['cantidad'] : $line->cantidad,
            'costo' => $line->id == $data['orden_compra_producto_id'] ? $data['costo'] : $line->costo_compra,
        ])->all()];
        $this->purchases->update($order, $payload, $request->user()->id);
        return response()->json(['state' => 1, 'message' => 'Producto actualizado correctamente.']);
    }

    public function preview($orden_compra_id)
    {
        $ordencompra = OrdenCompra::with('Monedas')->where('state', 1)->findOrFail($orden_compra_id);
        $fecha = $ordencompra->created_at ? (new Fechas)->getFechaLetras($ordencompra->created_at->format('Y-m-d')) : 'Fecha no registrada';
        $numero = str_pad($ordencompra->id, 6, '0', STR_PAD_LEFT);
        $productos = $this->purchases->lines($ordencompra);
        $titulo = 'ORDEN DE COMPRA N° '.$numero;
        $contenido = '';
        $pdf = PDF::loadView('ordencompra.preview', compact('ordencompra', 'fecha', 'numero', 'productos', 'titulo', 'contenido'));
        return $pdf->stream('Orden de compra '.$numero.'.pdf');
    }

    private function suppliers()
    {
        return Proveedores::where('tipos_empresas_id', 1)->where('state', 1)->orderBy('razon_social')->get();
    }

    private function pending(Request $request)
    {
        $request->validate(['search' => ['nullable', 'string', 'max:200'], 'page' => ['nullable', 'integer', 'min:1']]);
        $query = $this->purchases->pendingQuery();
        $term = trim((string) $request->input('search', ''));
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(fn ($q) => $q->whereHas('Productos', fn ($product) => $product
                ->where('producto', $operator, '%'.$term.'%')->orWhere('numero_parte', $operator, '%'.$term.'%'))
                ->when(ctype_digit($term), fn ($filter) => $filter->orWhere('orden_venta_id', (int) $term)));
        }
        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}
