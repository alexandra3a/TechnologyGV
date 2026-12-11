<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenCompraEvento extends Model
{
    protected $table = 'orden_compra_eventos';
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $casts = ['created_at' => 'datetime'];

    public function Usuario() { return $this->belongsTo(User::class, 'usuarios_id'); }
}
