<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipo_documento';
    protected $primaryKey = 'id';
    protected $fillable = [
        'numero',
        'descripcion',
        'descripcion_abreviada',
        'alias',
        'state', 
        'created_by',
        'updated_by',
    ];
}
