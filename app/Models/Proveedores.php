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
}
