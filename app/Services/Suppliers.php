<?php

namespace App\Services;

use App\Models\Proveedores;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Suppliers
{
    public function save(array $data, int $userId, ?int $id = null): Proveedores
    {
        return DB::transaction(function () use ($data, $userId, $id) {
            $supplier = $id ? Proveedores::where('tipos_empresas_id', 1)->where('state', 1)->lockForUpdate()->findOrFail($id) : new Proveedores;
            foreach (['razon_social', 'ruc_dni', 'direccion', 'correo', 'celular', 'telefono'] as $field) {
                $supplier->$field = $data[$field] ?? null;
            }
            $supplier->tipos_empresas_id = 1;
            $supplier->state = 1;
            $supplier->{$id ? 'updated_by' : 'created_by'} = $userId;
            $supplier->save();
            $kept = [];
            foreach ($data['cuentas'] as $account) {
                if (!empty($account['id'])) {
                    $record = $supplier->Cuentas()->lockForUpdate()->find($account['id']);
                    if (!$record) throw ValidationException::withMessages(['cuentas' => 'Una cuenta no pertenece a este proveedor o ya no está activa.']);
                } else {
                    $record = new \App\Models\ProveedorCuenta;
                    $record->proveedores_id = $supplier->id;
                }
                foreach (['moneda_id', 'banco', 'numero_cuenta', 'cci'] as $field) $record->$field = $account[$field] ?? null;
                $record->state = true;
                $record->save();
                $kept[] = $record->id;
            }
            $supplier->Cuentas()->whereNotIn('id', $kept)->update(['state' => false]);
            return $supplier->load('Cuentas.Moneda');
        });
    }
}
