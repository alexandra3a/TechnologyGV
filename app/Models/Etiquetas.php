<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etiquetas extends Model
{
    protected $table = 'Etiquetas';
    protected $primaryKey = 'id';
    public $fillable = [
        'etiqueta',
        'created_by',
        'updated_by',
    ];

    public function Archivos()
    {
        return $this->belongsToMany(Archivos::class,'archivos_etiquetas','archivos_id','etiquetas_id')->withTimestamps();
    }
}
