<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archivos extends Model
{
    protected $table = 'Archivos';
    protected $primaryKey = 'id';
    public $fillable = [
        'personas_id',
        'titulo',
        'archivo',
        'tipoarchivo_id',
        'tipo',
        'ext',
        'state',
        'created_by',
        'updated_by',
    ];

    public function Etiquetas()
    {
        return $this->belongsToMany(Etiquetas::class,'archivos_etiquetas','archivos_id','etiquetas_id')->withTimestamps();
    }

    public function TipoArchivo(){
        return $this->belongsTo(TipoArchivo::class, 'tipoarchivo_id', 'id');
	}
}
