<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return $this->rulesFor($this->route('id') !== null);
    }

    public function rulesFor(bool $editing): array
    {
        return [
            'proveedores_id' => [$editing ? 'sometimes' : 'required', 'integer', Rule::exists('empresas', 'id')->where('state', 1)->where('tipos_empresas_id', 1)],
            'moneda_id' => [$editing ? 'sometimes' : 'required', 'integer', Rule::exists('monedas', 'id')->where('state', 1)],
            'ejecutivo' => ['nullable', 'string', 'max:250'],
            'numero_cuenta' => ['nullable', 'string', 'max:50'],
            'cuenta_bancaria_id' => ['nullable', 'integer', 'min:1'],
            'banco' => ['nullable', 'string', 'max:100'],
            'cci' => ['nullable', 'regex:/^[0-9]{20}$/'],
            'comentario' => ['nullable', 'string', 'max:5000'],
            'estados_id' => [$editing ? 'required' : 'sometimes', 'integer', Rule::exists('estados', 'id')->where('state', 1)],
            'lineas' => ['required', 'array', 'min:1', 'max:200'],
            'lineas.*.id' => ['required', 'integer', 'distinct', 'min:1'],
            'lineas.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,3'],
            'lineas.*.costo' => ['required', 'numeric', 'gt:0', 'max:999999999', 'decimal:0,5'],
        ];
    }

    public function attributes(): array
    {
        return ['proveedores_id' => 'proveedor', 'moneda_id' => 'moneda', 'lineas' => 'productos',
            'lineas.*.cantidad' => 'cantidad', 'lineas.*.costo' => 'costo unitario'];
    }
}
