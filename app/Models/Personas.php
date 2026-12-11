<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personas extends Model
{
    protected $table = 'personas';
    protected $primaryKey = 'id';
    public $fillable = [
        'nombres',
        'apellidos',
        'sexo',
        'correo',
        'celular',
        'telefono',
        'empresas_id',
        'cargo',
        'foto',
        'state',
        'created_by',
        'updated_by',
    ];
    
    public function TipoDocumento(){
        return $this->belongsTo(TipoDocumento::class, 'tipodocumento_id', 'id');
	}

    public function EstadoCivil(){
        return $this->belongsTo(Estadocivil::class, 'estadocivil_id', 'id');
	}

    public function Bancos(){
        return $this->belongsTo(Bancos::class, 'banco_id', 'id');
	}

    public function Monedas(){
        return $this->belongsTo(Monedas::class, 'moneda_id', 'id');
	}

    public function Roles(){
		return $this->belongsToMany(roles::class,'personas_roles','personas_id','roles_id')->withTimestamps();
	}

    public function hasRol($name){
		foreach ($this->Roles as $r) {
			if($r->clave_rol == $name && $r->state==1) return true;
		}
        return false;
	}

    public function TipoPersonas($tipo)
    {
        $result=[];
        $personas = Personas::Where('state',1)->get();
        foreach ($personas as $p) {
            if($p->hasRol($tipo)==true){
                $result[]=$p;
            }
		}
        return $result;
    }

    public function User(){
		return $this->hasOne(User::class, 'personas_id', 'id');
	}
}
