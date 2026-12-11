<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoArchivo extends Model
{
    protected $table = 'tipos_archivos';
    protected $primaryKey = 'id';
    public $fillable = [
        'tipo',
        'state',
        'created_by',
        'updated_by',
    ];

    public function Archivos(){
        return $this->hasMany(Archivos::class, 'tipoarchivo_id', 'id');
	}
}
