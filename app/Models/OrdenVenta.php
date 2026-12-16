<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class OrdenVenta extends Model
{
    use HasFactory;
    protected $table = 'orden_venta';
    protected $primaryKey = 'id';
    public $fillable =[
        'cotizaciones_id',
        'numero_orden_compra',
        'archivo_orden_Compra',
        'numero',
        'estados_id',
        'secuencia',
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

    public function scopeReadyForPurchase($query)
    {
        return $query->where('state', 1)
            ->whereRaw("TRIM(COALESCE(numero_orden_compra, '')) <> ''")
            ->whereRaw("TRIM(COALESCE(archivo_orden_compra, '')) <> ''")
            ->whereHas('Cotizaciones', fn ($quotation) => $quotation->where('state', 1)
                ->whereHas('Estados', fn ($status) => $status->whereRaw("LOWER(TRIM(estado)) = 'aprobado'")));
    }

    public static function searchOrdenVenta($termino){
      $termino = trim((string) $termino);
      $patron = '%'.$termino.'%';

      $query = DB::table('orden_venta as a')
        ->leftJoin('cotizaciones as f', 'f.id', '=', 'a.cotizaciones_id')
        ->leftJoin('oportunidades as h', 'h.id', '=', 'f.oportunidades_id')
        ->leftJoin('empresas as b', 'b.id', '=', 'h.clientes_id')
        ->leftJoin('personas as c', 'c.id', '=', 'h.contactos_id')
        ->leftJoin('monedas as d', 'd.id', '=', 'h.monedas_id')
        ->leftJoin('estados as e', 'e.id', '=', 'h.estados_id')
        ->where('a.state', 1)
        ->where(function ($consulta) use ($termino, $patron) {
          $consulta->where('b.razon_social', 'like', $patron)
            ->orWhere('a.numero_orden_compra', 'like', $patron)
            ->orWhere('h.descripcion', 'like', $patron);

          if (ctype_digit($termino)) {
            $id = (int) $termino;
            $consulta->orWhere('a.id', $id)
              ->orWhere('f.id', $id)
              ->orWhere('h.id', $id);
          }
        })
        ->select([
          'a.id as id', 'f.id as numero', 'a.numero_orden_compra',
          'a.direccion_entrega', 'h.clientes_id as clientes_id',
          'b.razon_social', 'b.ruc_dni', 'b.direccion',
          'h.contactos_id', 'c.nombres', 'c.apellidos', 'c.celular', 'c.correo',
          'h.descripcion', 'h.monedas_id', 'd.moneda',
          'a.estados_id', 'e.estado', 'e.color as color_estado', 'a.created_at'
        ])
        ->orderByDesc('a.id')
        ->limit(200)
        ->get();

      return $query;
    }
}
