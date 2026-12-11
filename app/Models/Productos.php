<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    use HasFactory;
    protected $table = 'productos';
    protected $primaryKey = 'id';
    public $fillable =[
        'numero_parte',
        'producto',
        'descripcion',
        'unidades_medidas_id',
        'marcas_id',
        'state',
        'created_by',
        'updated_by'

    ];

    public function Marcas(){
        return $this->belongsTo(Marcas::class, 'marcas_id', 'id');
	}
    
    public function UnidadesMedidas(){
        return $this->belongsTo(UnidadesMedidas::class, 'unidades_medidas_id', 'id');
	}
}
