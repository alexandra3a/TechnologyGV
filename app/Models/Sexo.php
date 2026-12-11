<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sexo extends Model
{
    protected $table = 'Sexo';
    protected $primaryKey = 'id';
    public $fillable = [
        'sexo',
        'abreviado',
        'state',
        'created_by',
        'updated_by',
    ];
}
