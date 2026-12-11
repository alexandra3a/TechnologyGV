<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Clientes extends Model
{
    use HasFactory;
    protected $table = 'empresas';
    protected $primaryKey = 'id';
    public $fillable =[
        'razon_social',
        'ruc_dni',
        'direccion',
        'correo',
        'celular',
        'telefono',
        'tipos_empresas_id',
        'state',
        'created_by',
        'updated_by'
    ];

    /*public function searchClientes($termino){
      $termino = $termino;
       // return DB::select('SELECT a.id as id, a.numero as numero, a.clientes_id as clientes_id, b.razon_social as razon_social, b.ruc_dni as ruc_dni, b.direccion as direccion, a.contactos_id as contactos_id, c.nombres as nombres, c.apellidos as apellidos, c.celular as celular, c.correo as correo, a.descripcion as descripcion, a.monedas_id as monedas_id, d.moneda as moneda, a.estados_id as estados_id, e.estado as estado, a.created_at as created_at FROM oportunidades as a LEFT JOIN empresas as b on a.clientes_id=b.id LEFT JOIN personas as c on a.contactos_id=c.id LEFT JOIN monedas as d on a.monedas_id=d.id LEFT JOIN estados as e on a.estados_id=e.id WHERE a.id like "'.$termino.'" or b.razon_social like "'.$termino.'" or a.numero like "%'.$termino.'%" and a.state=1 ORDER BY id DESC');
      return DB::select("SELECT a.id as id, a.razon_social as razon_social, a.ruc_dni as ruc_dni, a.razon_social as razon_social, a.ruc_dni as ruc_dni, a.direccion as direccion, a.correo as correo, a.celular as celular, a.telefono as telefono, a.tipos_empresas_id as tipos_empresas_id, a.state as state FROM empresas as a WHERE (a.ruc_dni ilike '%".$termino."%' or a.razon_social ilike '%".$termino."%') and a.tipos_empresas_id = 2 and a.state=1 ORDER BY id DESC");
    }*/

    public static function searchClientes($termino){
        return selft::select(
            'id',
            'razon_social',
            'ruc_dni',
            'direccion',
            'correo',
            'celular',
            'telefono',
            'tipos_empresas_id',
            'state'
        )
        ->where(function ($query) use ($termino) {
            $query->where('ruc_dni', 'ILIKE', '%' . $termino . '%')
                ->orWhere('razon_social', 'ILIKE', '%' . $termino . '%');
        })
        ->where('tipos_empresas_id', 2)
        ->where('state', 1)
        ->orderByDesc('id')
        ->paginate(10);
    }
}
