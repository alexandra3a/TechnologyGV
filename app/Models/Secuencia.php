<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secuencia extends Model
{
    protected $table = 'secuencia';
    protected $primaryKey = 'id';
    public $fillable = [
        'descripcion',
        'secuencia',
        'state',
        'created_by',
        'updated_by',
    ];
}
