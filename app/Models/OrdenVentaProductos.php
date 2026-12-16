<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenVentaProductos extends Model
{
    use HasFactory;
    protected $table = 'orden_venta_productos';
    protected $primaryKey = 'id';
    public $fillable =[
        'orden_venta_id',
        'productos_id',
        'cantidad',
        'numero_parte',
        'state',
        'created_by',
        'updated_by'

    ];

    public function OrdenVenta(){
		return $this->belongsTo(OrdenVenta::class,'orden_venta_id','id');
	}

    public function Productos(){
		return $this->belongsTo(Productos::class,'productos_id','id');
	}

    public function ComprasDetalles() { return $this->hasMany(OrdenCompraDetalle::class, 'orden_venta_producto_id'); }
    public function CotizacionProducto() { return $this->belongsTo(CotizacionesProductos::class, 'cotizacion_producto_id'); }
}
