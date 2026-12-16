<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CotizacionesProductos extends Model
{
    use HasFactory;
    protected $table = 'cotizaciones_productos';
    protected $primaryKey = 'id';
    public $fillable =[
        'cotizaciones_id',
        'productos_id',
        'descripcion_producto',
        'disponibilidad',
        'comentarios',        
        'proveedores_id',
        'stock',
        'cantidad',
        'costo',
        'margen_ganancia',
        'precio',
        'importe_subtotal',
        'importe_igv',
        'importe_total',
        'state',
        'created_by',
        'updated_by'

    ];

    public function Cotizaciones(){
		return $this->belongsTo(Cotizaciones::class,'cotizaciones_id','id');
	}

    public function Productos(){
		return $this->belongsTo(Productos::class,'productos_id','id');
	}

    public function Proveedor() { return $this->belongsTo(Proveedores::class, 'proveedores_id'); }
}
