<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoUsuario extends Model
{
    use HasFactory;

    protected $table = 'tipos_usuarios';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tipo', 
        'state', 
        'created_by',
        'updated_by',
    ];

    public function Users(){
        return $this->hasMany(User::class, 'tipos_usuarios_id', 'id');
	}
}
