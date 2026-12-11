<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadesMedidas extends Model
{
    protected $table = 'unidades_medidas';
    protected $primaryKey = 'id';
    public $fillable = [
        'unidad_medida',
        'abreviatura',
        'state',
        'created_by',
        'updated_by',
    ];
}
