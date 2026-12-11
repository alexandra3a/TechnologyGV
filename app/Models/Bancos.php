<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bancos extends Model
{
    protected $table = 'bancos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre',
        'alias',
        'logo',
        'state', 
        'created_by',
        'updated_by',
    ];
}
