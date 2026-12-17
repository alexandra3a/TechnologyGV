<?php

namespace App\Services;

use App\Models\{Oportunidades, Cotizaciones, Secuencia};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class Quotations
{
    public function rules(): array
    {
        return ['descripcion' => 'required|string|max:500',
            'clientes_id' => ['required', 'integer', Rule::exists('empresas', 'id')->where('state', 1)->where('tipos_empresas_id', 2)],
            'contactos_id' => ['nullable', 'integer', Rule::exists('personas', 'id')->where('state', 1)],
            'monedas_id' => ['required', 'integer', Rule::exists('monedas', 'id')->where('state', 1)],
            'formas_pago_id' => ['required', 'integer', Rule::exists('formas_pago', 'id')->where('state', 1)],
            'ejecutiva_ventas_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('state', 1)],
            'estados_id' => ['required', 'integer', Rule::exists('estados', 'id')->where('state', 1)]];
    }

    public function save(array $data, ?int $opportunityId = null, bool $withQuotation = false): Oportunidades
    {
        return DB::transaction(function () use ($data, $opportunityId, $withQuotation) {
            if (!empty($data['contactos_id'])) {
                \Illuminate\Support\Facades\Validator::make($data, ['contactos_id' => [Rule::exists('personas', 'id')->where('empresas_id', $data['clientes_id'])]])->validate();
            }
            $opportunity = $opportunityId ? Oportunidades::where('state', 1)->lockForUpdate()->findOrFail($opportunityId) : new Oportunidades;
            foreach (array_keys($this->rules()) as $field) $opportunity->$field = ($data[$field] ?? '') === '' ? null : $data[$field];
            if (!$opportunityId) {
                $sequence = Secuencia::lockForUpdate()->findOrFail(1);
                $opportunity->secuencia = $sequence->secuencia;
                $opportunity->numero = 'OP-'.str_pad($sequence->secuencia, 6, '0', STR_PAD_LEFT);
                $sequence->increment('secuencia');
                $opportunity->state = 1;
                $opportunity->created_by = auth()->id();
            } else $opportunity->updated_by = auth()->id();
            $opportunity->save();
            if ($withQuotation) {
                $quotationSequence = $opportunity->secuencia;
                if ($opportunityId) {
                    $sequence = Secuencia::lockForUpdate()->findOrFail(1);
                    $quotationSequence = $sequence->secuencia; $sequence->increment('secuencia');
                }
                $quotation = new Cotizaciones;
                $quotation->oportunidades_id = $opportunity->id;
                $quotation->descripcion = $opportunity->descripcion;
                $quotation->tiempos_validez_id = 1;
                $quotation->numero = 'CT-'.str_pad($quotationSequence, 6, '0', STR_PAD_LEFT);
                $quotation->secuencia = $quotationSequence;
                $quotation->estados_id = $opportunity->estados_id;
                $quotation->state = 1;
                $quotation->created_by = auth()->id();
                $quotation->save();
            }
            return $opportunity;
        });
    }

    public function copy(Cotizaciones $quotation): Cotizaciones
    {
        return DB::transaction(function () use ($quotation) {
            $data = $quotation->Oportunidades->only(array_keys($this->rules()));
            $data['estados_id'] = 1;
            $opportunity = $this->save($data, null, true);
            $copy = Cotizaciones::where('oportunidades_id', $opportunity->id)->firstOrFail();
            foreach ($quotation->ProductosActivos as $line) {
                $newLine = $line->replicate();
                $newLine->cotizaciones_id = $copy->id;
                $newLine->created_by = auth()->id();
                $newLine->save();
            }
            return $copy;
        });
    }
}
