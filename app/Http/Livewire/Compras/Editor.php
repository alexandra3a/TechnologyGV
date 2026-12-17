<?php

namespace App\Http\Livewire\Compras;

use App\Http\Livewire\AuthenticatedComponent;
use App\Models\{OrdenCompra, OrdenVentaProductos, Proveedores, Monedas, Estados};
use App\Services\PurchaseOrders;

class Editor extends AuthenticatedComponent
{
    public $orderId;
    public $form = [];
    public $search = '';
    public $limit = 100;
    public $showPending = false;
    public $message = '';
    public $confirmRemove;

    public function mount($orderId = null, array $selected = []): void
    {
        $this->orderId = $orderId ? (int) $orderId : null;
        $this->form = ['ejecutivo' => '', 'numero_cuenta' => '', 'banco' => '', 'cci' => '', 'comentario' => '', 'lineas' => []];
        if ($this->orderId) {
            $order = $this->order();
            $this->form = array_merge($this->form, $order->only(['ejecutivo', 'numero_cuenta', 'banco', 'cci', 'comentario', 'estados_id']));
            $this->form['lineas'] = app(PurchaseOrders::class)->lines($order)->map(fn ($line) => ['id' => $line->id, 'cantidad' => $line->cantidad, 'costo' => $line->costo_compra])->all();
        } else {
            $this->form += ['proveedores_id' => '', 'moneda_id' => '', 'cuenta_bancaria_id' => ''];
            abort_if(count($selected) > 200 || count(array_unique($selected)) !== count($selected), 422);
            foreach ($selected as $id) $this->add($id);
            $this->showPending = empty($selected);
        }
    }
    public function updatingOrderId(): void { abort(403); }
    protected function order() { return OrdenCompra::where('state', 1)->findOrFail($this->orderId); }
    public function updatingSearch(): void { $this->limit = 100; }
    public function loadMore(): void { $this->limit += 100; }

    public function updatedForm($value, $key): void
    {
        if (!$this->orderId && in_array($key, ['proveedores_id', 'moneda_id'])) {
            $this->form['cuenta_bancaria_id'] = ''; $this->form['numero_cuenta'] = ''; $this->form['banco'] = ''; $this->form['cci'] = '';
            if ($key === 'proveedores_id') $this->form['ejecutivo'] = '';
            else foreach ($this->form['lineas'] as &$line) $line['costo'] = '';
            $account = $this->accounts()->first();
            if ($account) { $this->form['cuenta_bancaria_id'] = $account->id; $this->selectAccount(); }
        }
        if ($key === 'cuenta_bancaria_id') $this->selectAccount();
    }

    protected function accounts()
    {
        return \App\Models\ProveedorCuenta::where('proveedores_id', $this->form['proveedores_id'] ?: 0)->where('moneda_id', $this->form['moneda_id'] ?: 0)->where('state', true)->orderBy('id')->get();
    }
    protected function selectAccount(): void
    {
        $account = $this->accounts()->firstWhere('id', $this->form['cuenta_bancaria_id']);
        foreach (['numero_cuenta', 'banco', 'cci'] as $field) $this->form[$field] = $account?->$field ?? '';
    }

    public function add($id): void
    {
        abort_if($this->orderId, 403);
        if (count($this->form['lineas']) >= 200) { $this->addError('form.lineas', 'Selecciona hasta 200 productos.'); return; }
        if (collect($this->form['lineas'])->contains('id', $id)) return;
        $source = app(PurchaseOrders::class)->pendingQuery()->findOrFail($id);
        $currency = $source->OrdenVenta->Cotizaciones->Oportunidades->monedas_id;
        if (!$this->form['moneda_id']) $this->form['moneda_id'] = $currency;
        $this->form['lineas'][] = ['id' => $source->id, 'cantidad' => round($source->cantidad - ($source->cantidad_comprada ?? 0), 3),
            'costo' => (int) $currency === (int) $this->form['moneda_id'] ? $source->costo_cotizacion : ''];
    }
    public function remove($index): void { abort_if($this->orderId, 403); unset($this->form['lineas'][$index]); $this->form['lineas'] = array_values($this->form['lineas']); }

    public function save()
    {
        $rules = (new \App\Http\Requests\PurchaseOrderRequest)->rulesFor((bool) $this->orderId);
        $this->validate(collect($rules)->mapWithKeys(fn ($rule, $key) => ['form.'.$key => $rule])->all());
        $data = \Illuminate\Support\Facades\Validator::make($this->form, $rules)->validate();
        $service = app(PurchaseOrders::class);
        if ($this->orderId) { $service->update($this->order(), $data, auth()->id()); $this->message = 'Orden actualizada.'; }
        else { $order = $service->create($data, auth()->id()); return redirect()->route('showOrdenCompra', $order->id); }
    }

    public function render()
    {
        \Illuminate\Support\Facades\Validator::make(['search' => $this->search], ['search' => 'string|max:200'])->validate();
        $service = app(PurchaseOrders::class);
        $order = $this->orderId ? $this->order()->load('Monedas', 'Eventos.Usuario', 'Estados') : null;
        $pending = !$order && $this->showPending ? $service->pendingQuery($this->search)->orderBy('id')->limit($this->limit + 1)->get() : collect();
        $labels = $order ? $service->lines($order)->keyBy('id') : OrdenVentaProductos::with('Productos', 'OrdenVenta')->whereIn('id', collect($this->form['lineas'])->pluck('id'))->get()->keyBy('id');
        $supplierId = $order?->proveedores_id ?? ($this->form['proveedores_id'] ?? 0);
        $contacts = \App\Models\Personas::where('state', 1)->where('empresas_id', $supplierId)->get();
        $subtotal = 0; $tax = 0;
        foreach ($this->form['lineas'] as $line) {
            $amount = round((float) ($line['cantidad'] ?: 0) * (float) ($line['costo'] ?: 0), 2);
            if (is_finite($amount)) { $subtotal += $amount; $tax += round($amount * .18, 2); }
        }
        return view('livewire.compras.editor', ['order' => $order, 'labels' => $labels, 'pending' => $pending,
            'accounts' => $order ? collect() : $this->accounts(), 'contacts' => $contacts,
            'suppliers' => Proveedores::where('state', 1)->where('tipos_empresas_id', 1)->orderBy('razon_social')->get(),
            'currencies' => Monedas::where('state', 1)->get(), 'states' => Estados::where('state', 1)->get(),
            'subtotal' => round($subtotal, 2), 'tax' => round($tax, 2)]);
    }
}
