<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenCompraDetalle extends Model
{
    protected $table = 'orden_compra_detalles';
    protected $guarded = ['id'];
    protected $casts = ['cantidad' => 'decimal:3', 'costo_compra' => 'decimal:5'];

    public function OrdenCompra() { return $this->belongsTo(OrdenCompra::class, 'orden_compra_id'); }
    public function Productos() { return $this->belongsTo(Productos::class, 'productos_id'); }
    public function Origen() { return $this->belongsTo(OrdenVentaProductos::class, 'orden_venta_producto_id'); }
}
