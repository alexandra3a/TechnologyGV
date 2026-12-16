<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'razon_social' => ['required', 'string', 'max:255'],
            'ruc_dni' => ['required', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'correo' => ['nullable', 'email', 'max:255'],
            'celular' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'cuentas' => ['required', 'array', 'min:1', 'max:30'],
            'cuentas.*.id' => ['nullable', 'integer', 'min:1', 'distinct'],
            'cuentas.*.moneda_id' => ['required', 'integer', Rule::exists('monedas', 'id')->where('state', 1)],
            'cuentas.*.banco' => ['required', 'string', 'max:100'],
            'cuentas.*.numero_cuenta' => ['required', 'string', 'max:50'],
            'cuentas.*.cci' => ['required', 'regex:/^[0-9]{20}$/'],
        ];
    }
}
