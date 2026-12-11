<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    protected $table = 'Roles';
    protected $primaryKey = 'id';
    public $fillable = [
        'rol',
        'descripcion',
        'clave_rol',
        'secuencia',
        'state',
        'created_by',
        'updated_by',
    ];

    public function Personas(){
        return $this->belongsToMany(Personas::class,'personas_roles','roles_id','personas_id')->withTimestamps();
    }
    
}
