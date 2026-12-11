<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoCuentaBancaria extends Model
{
    protected $table = 'tipo_cuentabancaria';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tipo',
        'status', 
        'created_by',
        'updated_by',
    ];
}
