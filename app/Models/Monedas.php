<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monedas extends Model
{
    protected $table = 'monedas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'moneda',
        'simbolo',
        'state', 
        'created_by',
        'updated_by',
    ];
}
