<?php

namespace App\Support;

use App\Models\{Clientes, Personas, Monedas, FormasPago, User, Estados};

class CommercialOptions
{
    public static function get($clientId = null): array
    {
        return ['clientes_id' => ['Cliente', Clientes::where('state', 1)->where('tipos_empresas_id', 2)->orderBy('razon_social')->pluck('razon_social', 'id')->all()],
            'contactos_id' => ['Contacto', Personas::where('state', 1)->where('empresas_id', $clientId ?: 0)->get()->mapWithKeys(fn ($p) => [$p->id => trim($p->nombres.' '.$p->apellidos)])->all()],
            'monedas_id' => ['Moneda', Monedas::where('state', 1)->pluck('moneda', 'id')->all()],
            'formas_pago_id' => ['Forma de pago', FormasPago::where('state', 1)->pluck('forma_pago', 'id')->all()],
            'ejecutiva_ventas_id' => ['Ejecutiva de ventas', User::where('state', 1)->orderBy('name')->pluck('name', 'id')->all()],
            'estados_id' => ['Estado', Estados::where('state', 1)->pluck('estado', 'id')->all()]];
    }
}
