<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedores extends Model
{
    use HasFactory;
    protected $table = 'empresas';
    protected $primaryKey = 'id';
    public $fillable =[
        'razon_social',
        'ruc_dni',
        'direccion',
        'correo',
        'celular',
        'telefono',
        'tipos_empresas_id',
        'state',
        'created_by',
        'updated_by'

    ];

    public function Cuentas() { return $this->hasMany(ProveedorCuenta::class, 'proveedores_id')->where('state', true)->orderBy('id'); }
    public function Contactos() { return $this->hasMany(Personas::class, 'empresas_id')->where('state', 1)->orderBy('nombres'); }
}
