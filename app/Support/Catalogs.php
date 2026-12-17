<?php

namespace App\Support;

use App\Models\{Marcas, UnidadesMedidas, Productos, Clientes, Proveedores, Personas};
use Illuminate\Validation\Rule;

class Catalogs
{
    public static function definition(string $kind): array
    {
        $company = ['razon_social' => ['Razón social', 'required|string|max:255'], 'ruc_dni' => ['RUC / documento', 'required|string|max:20'],
            'direccion' => ['Dirección', 'nullable|string|max:255'], 'correo' => ['Correo', 'nullable|email|max:255'],
            'celular' => ['Celular', 'nullable|string|max:50'], 'telefono' => ['Teléfono', 'nullable|string|max:50']];
        return match ($kind) {
            'marcas' => ['title' => 'Marcas', 'model' => Marcas::class, 'fields' => ['marca' => ['Marca', 'required|string|max:100'], 'descripcion' => ['Descripción', 'nullable|string|max:255']]],
            'unidades' => ['title' => 'Unidades de medida', 'model' => UnidadesMedidas::class, 'fields' => ['unidad_medida' => ['Unidad de medida', 'required|string|max:100'], 'abreviatura' => ['Abreviatura', 'required|string|max:20']]],
            'productos' => ['title' => 'Productos', 'model' => Productos::class, 'fields' => [
                'producto' => ['Producto', 'required|string|max:500'], 'numero_parte' => ['Número de parte', 'nullable|string|max:100'],
                'descripcion' => ['Descripción', 'nullable|string|max:5000'],
                'marcas_id' => ['Marca', ['nullable', 'integer', Rule::exists('marcas', 'id')->where('state', 1)], 'marcas'],
                'unidades_medidas_id' => ['Unidad de medida', ['nullable', 'integer', Rule::exists('unidades_medidas', 'id')->where('state', 1)], 'unidades'],
            ]],
            'clientes' => ['title' => 'Clientes', 'model' => Clientes::class, 'type' => 2, 'fields' => $company],
            'proveedores' => ['title' => 'Proveedores', 'model' => Proveedores::class, 'type' => 1, 'fields' => $company],
            'personas' => ['title' => 'Contactos', 'model' => Personas::class, 'fields' => [
                'nombres' => ['Nombres', 'required|string|max:100'], 'apellidos' => ['Apellidos', 'nullable|string|max:100'],
                'empresas_id' => ['Empresa', ['required', 'integer', Rule::exists('empresas', 'id')->where('state', 1)], 'empresas'],
                'cargo' => ['Cargo', 'nullable|string|max:100'], 'correo' => ['Correo', 'nullable|email|max:255'],
                'celular' => ['Celular', 'nullable|string|max:50'], 'telefono' => ['Teléfono', 'nullable|string|max:50'],
            ]],
        };
    }

    public static function options(string $name): array
    {
        return match ($name) {
            'marcas' => Marcas::where('state', 1)->orderBy('marca')->pluck('marca', 'id')->all(),
            'unidades' => UnidadesMedidas::where('state', 1)->orderBy('unidad_medida')->pluck('unidad_medida', 'id')->all(),
            'empresas' => Clientes::where('state', 1)->orderBy('razon_social')->pluck('razon_social', 'id')->all(),
            'monedas' => \App\Models\Monedas::where('state', 1)->pluck('moneda', 'id')->all(),
        };
    }
}
