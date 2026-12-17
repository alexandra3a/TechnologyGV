<?php

namespace App\Services;

use App\Models\{Cotizaciones, CotizacionesProductos, Oportunidades, Secuencia};
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{Auth, DB, Validator};
use Illuminate\Validation\Rule;

class QuotationCopies
{
    public const HEADER = ['descripcion', 'clientes_id', 'contactos_id', 'formas_pago_id', 'monedas_id', 'ejecutiva_ventas_id'];
    public const LINE = ['productos_id', 'descripcion_producto', 'proveedores_id', 'stock', 'cantidad', 'costo',
        'margen_ganancia', 'precio', 'importe_subtotal', 'importe_igv', 'importe_total', 'comentario', 'comentarios', 'disponibilidad'];

    public function source(int $id): Cotizaciones
    {
        $source = Cotizaciones::with(['Oportunidades', 'ProductosActivos'])->where('state', 1)->findOrFail($id);
        abort_unless($source->Oportunidades, 404);
        return $source;
    }

    public function snapshot(int $id): array
    {
        $source = $this->source($id);
        return [
            'header' => Arr::only($source->Oportunidades->getAttributes(), self::HEADER),
            'lines' => $source->ProductosActivos->map(fn ($line, $index) =>
                ['id' => $index + 1] + Arr::only($line->getAttributes(), self::LINE))->all(),
        ];
    }

    /** Inserts only new records. Source IDs and incoming line IDs are never assigned to models. */
    public function save(int $sourceId, array $header, array $lines): Cotizaciones
    {
        $source = $this->source($sourceId);
        $header = array_merge(Arr::only($source->Oportunidades->getAttributes(), self::HEADER), Arr::only($header, self::HEADER));
        foreach (['clientes_id', 'contactos_id', 'formas_pago_id', 'monedas_id', 'ejecutiva_ventas_id'] as $field) {
            if (isset($header[$field]) && is_string($header[$field])) $header[$field] = explode('-', $header[$field])[0] ?: null;
        }
        $data = Validator::make(['header' => $header, 'lines' => $lines], [
            'header.descripcion' => 'nullable|string|max:5000',
            'header.clientes_id' => ['required', 'integer', Rule::exists('empresas', 'id')->where('tipos_empresas_id', 2)],
            'header.contactos_id' => ['nullable', 'integer', Rule::exists('personas', 'id')->where('empresas_id', $header['clientes_id'] ?? null)],
            'header.formas_pago_id' => 'nullable|integer|exists:formas_pago,id',
            'header.monedas_id' => 'required|integer|exists:monedas,id',
            'header.ejecutiva_ventas_id' => 'nullable|integer|exists:users,id',
            'lines' => 'required|array|min:1|max:1000',
            'lines.*.productos_id' => 'nullable|integer|exists:productos,id',
            'lines.*.descripcion_producto' => 'nullable|string|max:10000',
            'lines.*.proveedores_id' => ['nullable', 'integer', Rule::exists('empresas', 'id')->where('tipos_empresas_id', 1)],
            'lines.*.stock' => 'nullable|string|max:255',
            'lines.*.cantidad' => 'required|numeric|min:0',
            'lines.*.costo' => 'required|numeric|min:0',
            'lines.*.margen_ganancia' => 'required|numeric',
            'lines.*.precio' => 'required|numeric|min:0',
            'lines.*.comentario' => 'nullable|string|max:5000',
            'lines.*.comentarios' => 'nullable|string|max:5000',
            'lines.*.disponibilidad' => 'nullable|string|max:255',
        ])->validate();

        return DB::transaction(function () use ($source, $data) {
            $sequence = Secuencia::whereKey(1)->lockForUpdate()->firstOrFail();
            $number = $sequence->secuencia;
            $opportunity = new Oportunidades;
            $opportunity->forceFill($data['header'] + ['estados_id' => 1, 'state' => 1,
                'numero' => 'OP-'.str_pad($number, 6, '0'), 'secuencia' => $number, 'created_by' => Auth::id()]);
            $opportunity->save();
            $quotation = new Cotizaciones;
            $quotation->forceFill(['oportunidades_id' => $opportunity->id, 'descripcion' => $opportunity->descripcion,
                'tiempos_validez_id' => $source->tiempos_validez_id ?? 1, 'estados_id' => 1, 'state' => 1,
                'numero' => 'CT-'.str_pad($number, 6, '0'), 'secuencia' => $number, 'created_by' => Auth::id()]);
            $quotation->save();
            $totals = ['monto_subtotal' => 0, 'monto_igv' => 0, 'monto_total' => 0];
            // ID order is the existing module's canonical position; insert in the submitted order.
            foreach ($data['lines'] as $attributes) {
                $attributes = Arr::only($attributes, self::LINE);
                $attributes['importe_subtotal'] = round($attributes['cantidad'] * $attributes['precio'], 2);
                $attributes['importe_igv'] = round($attributes['importe_subtotal'] * .18, 2);
                $attributes['importe_total'] = round($attributes['importe_subtotal'] + $attributes['importe_igv'], 2);
                $line = new CotizacionesProductos;
                $line->forceFill($attributes + ['cotizaciones_id' => $quotation->id, 'state' => 1, 'created_by' => Auth::id()]);
                $line->save();
                $totals['monto_subtotal'] += $line->importe_subtotal;
                $totals['monto_igv'] += $line->importe_igv;
                $totals['monto_total'] += $line->importe_total;
            }
            $opportunity->forceFill(array_map(fn ($amount) => round($amount, 2), $totals))->save();
            $sequence->secuencia = $number + 1;
            $sequence->save();
            return $quotation;
        });
    }
}
