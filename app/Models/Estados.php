<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estados extends Model
{
    protected $table = 'estados';
    protected $primaryKey = 'id';
    public $fillable = [
        'estado',
        'color',
        'descripcion',
        'state',
        'created_by',
        'updated_by',
    ];
}
