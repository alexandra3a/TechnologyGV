<?php

namespace App\Http\Livewire\Ventas;

use App\Http\Livewire\AuthenticatedComponent;
use App\Models\{OrdenVenta, Estados};

class Detalle extends AuthenticatedComponent
{
    public $orderId;
    public $estado;
    public $message = '';
    public function mount($orderId): void { $this->orderId = (int) $orderId; $this->estado = $this->order()->estados_id; }
    public function updatingOrderId(): void { abort(403); }
    protected function order() { return OrdenVenta::with('Cotizaciones.Oportunidades.Clientes', 'Cotizaciones.ProductosActivos')->where('state', 1)->findOrFail($this->orderId); }
    public function save(): void
    {
        $this->validate(['estado' => ['required', 'integer', \Illuminate\Validation\Rule::exists('estados', 'id')->where('state', 1)]]);
        $order = $this->order(); $order->estados_id = $this->estado; $order->updated_by = auth()->id(); $order->save();
        $this->message = 'Orden de venta actualizada.';
    }
    public function render() { return view('livewire.ventas.detalle', ['order' => $this->order(), 'states' => Estados::where('state', 1)->get()]); }
}
