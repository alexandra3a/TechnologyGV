<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiemposValidez extends Model
{
    protected $table = 'tiempos_validez';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tiempo_validez',
        'descripcion',
        'abreviatura',
        'state', 
        'created_by',
        'updated_by',
    ];
}
