<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

use DB;

class Oportunidades extends Model
{
    use HasFactory;
    protected $table = 'oportunidades';
    protected $primaryKey = 'id';

    public $fillable =[
        'ejecutiva_ventas_id',    
        'clientes_id',        
        'contactos_id',
        'description',
        'monedas_id',
        'formas_pago_id',
        'estados_id',
        'monto_total',
        'monto_subtotal',
        'monto_igv',
        'state',
        'created_at',
        'updated_at'

    ];

    public function Cotizaciones(){
      return $this->belongsTo(Cotizaciones::class,'id','oportunidades_id');
    }

    public function CotizacionesActivas()
    {
        return $this->hasMany(Cotizaciones::class, 'oportunidades_id', 'id')->where('state', 1)->orderByDesc('id');
    }

    public function Clientes(){
      return $this->belongsTo(Clientes::class,'clientes_id','id');
    }

    public function Contactos(){
      return $this->belongsTo(Personas::class,'contactos_id','id');
    }

    public function Monedas(){
      return $this->belongsTo(Monedas::class,'monedas_id','id');
    }
    
    public function Estados(){
      return $this->belongsTo(Estados::class,'estados_id','id');
    }
    
    public function FormasPago(){
      return $this->belongsTo(FormasPago::class,'formas_pago_id','id');
    }
    
    public static function getOportunidades()
    {
        return self::query()
            ->select([
                'oportunidades.id as id',
                'cotizaciones.id as numero',
                'empresas.id as clientes_id',
                'empresas.razon_social',
                'empresas.ruc_dni',
                'empresas.direccion',
                'personas.id as contactos_id',
                'personas.nombres',
                'personas.apellidos',
                'personas.celular',
                'personas.correo',
                'oportunidades.descripcion',
                'monedas.id as monedas_id',
                'monedas.moneda',
                'estados.id as estados_id',
                'estados.estado',
                'estados.color as color_estado',
                'oportunidades.created_at'
            ])
            ->leftJoin('empresas', 'oportunidades.clientes_id', '=', 'empresas.id')
            ->leftJoin('personas', 'oportunidades.contactos_id', '=', 'personas.id')
            ->leftJoin('monedas', 'oportunidades.monedas_id', '=', 'monedas.id')
            ->leftJoin('estados', 'oportunidades.estados_id', '=', 'estados.id')
            ->leftJoin('cotizaciones', 'cotizaciones.oportunidades_id', '=', 'oportunidades.id')
            ->where('oportunidades.state', 1)
            ->orderByDesc('oportunidades.id')
            ->paginate(10);
    }
    
    public static function searchOportunidades($termino)
    {
        $termino = trim((string) $termino);
        $operator = (new static)->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return self::with([
                'Clientes:id,razon_social,ruc_dni,direccion',
                'Contactos:id,nombres,apellidos,celular,correo',
                'Monedas:id,moneda',
                'Estados:id,estado,color',
                'Cotizaciones:id,oportunidades_id',
                'CotizacionesActivas:id,oportunidades_id'
            ])
            ->where('state', 1)
            ->where(function ($query) use ($termino, $operator) {
                if ($termino !== '') {
                    $query->where('descripcion', $operator, "%$termino%")
                        ->orWhereHas('Clientes', function ($q) use ($termino, $operator) {
                            $q->where('razon_social', $operator, "%$termino%")
                              ->orWhere('ruc_dni', $operator, "%$termino%");
                        });

                    if (ctype_digit($termino)) {
                        $query->orWhere('id', (int) $termino)
                            ->orWhereHas('Cotizaciones', function ($q) use ($termino) {
                                $q->where('id', (int) $termino);
                            });
                    }
                }
            })
            ->orderByDesc('id')
            ->paginate(10);
    }

}
