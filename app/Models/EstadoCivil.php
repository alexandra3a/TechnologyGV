<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    protected $table = 'estadocivil';
    protected $primaryKey = 'id';
    protected $fillable = [
        'estado',
        'state', 
        'created_by',
        'updated_by',
    ];
}
