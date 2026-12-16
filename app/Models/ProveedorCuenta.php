<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProveedorCuenta extends Model
{
    protected $table = 'proveedores_cuentas';
    protected $guarded = ['id'];
    protected $casts = ['state' => 'boolean'];

    public function Moneda() { return $this->belongsTo(Monedas::class, 'moneda_id'); }
}
