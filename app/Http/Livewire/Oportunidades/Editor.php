<?php

namespace App\Http\Livewire\Oportunidades;

use App\Http\Livewire\AuthenticatedComponent;
use App\Models\{Oportunidades, Cotizaciones};

class Editor extends AuthenticatedComponent
{
    public $opportunityId;
    public $form = [];
    public $message = '';
    public function mount($opportunityId): void { $this->opportunityId = (int) $opportunityId; $this->form = $this->opportunity()->only(array_keys(app(\App\Services\Quotations::class)->rules())); }
    public function updatingOpportunityId(): void { abort(403); }
    public function updatedForm($value, $key): void { if ($key === 'clientes_id') $this->form['contactos_id'] = ''; }
    protected function opportunity() { return Oportunidades::where('state', 1)->findOrFail($this->opportunityId); }
    public function save(): void
    {
        $service = app(\App\Services\Quotations::class);
        $this->validate(collect($service->rules())->mapWithKeys(fn ($rule, $key) => ['form.'.$key => $rule])->all());
        $service->save($this->form, $this->opportunityId); $this->message = 'Oportunidad guardada.';
    }
    public function createQuotation()
    {
        $this->save();
        app(\App\Services\Quotations::class)->save($this->form, $this->opportunityId, true);
        $quote = Cotizaciones::where('oportunidades_id', $this->opportunityId)->orderByDesc('id')->firstOrFail();
        return redirect()->route('showCotizacion', ['id' => $this->opportunityId, 'cotizacion_id' => $quote->id]);
    }
    public function render() { return view('livewire.oportunidades.editor', ['opportunity' => $this->opportunity(), 'options' => \App\Support\CommercialOptions::get($this->form['clientes_id'] ?? null), 'quotes' => Cotizaciones::where('oportunidades_id', $this->opportunityId)->where('state', 1)->orderByDesc('id')->get()]); }
}
