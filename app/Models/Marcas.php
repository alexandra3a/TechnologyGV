<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marcas extends Model
{
    protected $table = 'marcas';
    protected $primaryKey = 'id';
    public $fillable = [
        'marcas',
        'descripcion',
        'state',
        'created_by',
        'updated_by',
    ];
}
