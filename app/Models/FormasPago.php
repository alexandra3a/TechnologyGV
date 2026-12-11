<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormasPago extends Model
{
    protected $table = 'formas_pago';
    protected $primaryKey = 'id';
    protected $fillable = [
        'formas_pago',
        'abreviatura',
        'state', 
        'created_by',
        'updated_by',
    ];
}
