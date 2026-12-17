<?php

namespace App\Http\Livewire;

class Inicio extends AuthenticatedComponent
{
    public function render()
    {
        return view('livewire.inicio', ['quotes' => \App\Models\Cotizaciones::where('state',1)->count(), 'sales' => \App\Models\OrdenVenta::where('state',1)->count(), 'purchases' => \App\Models\OrdenCompra::where('state',1)->count()]);
    }
}
