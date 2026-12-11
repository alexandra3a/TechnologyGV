<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Cotizaciones extends Model
{
    use HasFactory;
    protected $table = 'cotizaciones';
    protected $primaryKey = 'id';
    public $fillable =[
        'oportunidades_id',
        'descripcion',
        'ejecutiva_ventas_id',
        'tiempos_validez_id',
        'numero',
        'estados_id',
        'secuencia',
        'state',
        'created_by',
        'updated_by'

    ];

    public function TiemposValidez(){
        return $this->belongsTo(TiemposValidez::class,'tiempos_validez_id','id');
    }

    public function Estados(){
        return $this->belongsTo(Estados::class,'estados_id','id');
    }

    public function Oportunidades(){
        return $this->belongsTo(Oportunidades::class,'oportunidades_id','id');
    }

    public function ProductosActivos()
    {
        return $this->hasMany(CotizacionesProductos::class, 'cotizaciones_id', 'id')
            ->where('state', 1)->orderBy('id')->with('Productos');
    }

    public static function resolveForPreview($oportunidadId, $cotizacionId)
    {
        $query = self::with([
            'Oportunidades.Clientes', 'Oportunidades.Contactos',
            'Oportunidades.Monedas', 'Oportunidades.FormasPago', 'TiemposValidez',
        ])->where('oportunidades_id', $oportunidadId)->where('state', 1);

        $cotizacion = (clone $query)->whereKey($cotizacionId)->first();
        // Older detail screens sent the opportunity ID in both URL segments.
        if (!$cotizacion && (string) $oportunidadId === (string) $cotizacionId) {
            $cotizacion = $query->orderByDesc('id')->first();
        }

        abort_unless($cotizacion && $cotizacion->Oportunidades, 404, 'No se encontró la cotización de esta oportunidad.');

        return $cotizacion;
    }

    public function Clientes(){
        return $this->hasMany(Clientes::class,'clientes_id','id');
    }
}
