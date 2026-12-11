<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompra extends Model
{
    use HasFactory;
    protected $table = 'orden_compra';
    protected $primaryKey = 'id';
    public $fillable =[
        'numero',
        'proveedor',
        'ruc',
        'ejecutivo',
        'numero_cuenta',
        'moneda_id',
        'estados_id',
        'comentario',
        'total',
        'state',
        'created_by',
        'updated_by'

    ];

    public function Cotizaciones(){
      return $this->belongsTo(Cotizaciones::class,'cotizaciones_id','id');
    }

    public function Estados(){
      return $this->belongsTo(Estados::class,'estados_id','id');
    }

    public function Monedas(){
      return $this->belongsTo(Monedas::class,'moneda_id','id');
    }

    public function Proveedor() { return $this->belongsTo(Proveedores::class, 'proveedores_id'); }
    public function Detalles() { return $this->hasMany(OrdenCompraDetalle::class, 'orden_compra_id')->orderBy('id'); }
    public function ProductosAnteriores() { return $this->hasMany(OrdenVentaProductos::class, 'orden_compra_id')->where('state', 1)->orderBy('id'); }
    public function Eventos() { return $this->hasMany(OrdenCompraEvento::class, 'orden_compra_id')->orderByDesc('id'); }
}
