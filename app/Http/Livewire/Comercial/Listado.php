<?php

namespace App\Http\Livewire\Comercial;

use App\Http\Livewire\AuthenticatedComponent;
use App\Models\{Oportunidades, Cotizaciones, OrdenVenta, OrdenCompra, Estados};
use Livewire\WithPagination;

abstract class Listado extends AuthenticatedComponent
{
    use WithPagination;

    protected const KIND = '';
    public $search = '';
    public $estado = '';
    public $desde = '';
    public $hasta = '';
    public $proveedor_id = '';
    public $showForm = false;
    public $editingId;
    public $form = [];
    public $message = '';
    public $confirmId;
    protected $queryString = ['search' => ['except' => ''], 'estado' => ['except' => ''], 'desde' => ['except' => ''], 'hasta' => ['except' => ''], 'proveedor_id' => ['except' => '']];

    public function updated($name): void
    {
        if (in_array($name, ['search', 'estado', 'desde', 'hasta', 'proveedor_id'])) $this->resetPage();
        if ($name === 'form.clientes_id') $this->form['contactos_id'] = '';
    }

    protected function query()
    {
        return match (static::KIND) {
            'cotizaciones' => Cotizaciones::with('Oportunidades.Clientes', 'Estados')->where('state', 1),
            'oportunidades' => Oportunidades::with('Clientes', 'Estados', 'Cotizaciones')->where('state', 1),
            'ventas' => OrdenVenta::with('Cotizaciones.Oportunidades.Clientes', 'Estados')->where('state', 1),
            'compras' => OrdenCompra::with('Estados', 'Monedas')->where('state', 1),
        };
    }

    public function create(): void
    {
        abort_unless(in_array(static::KIND, ['cotizaciones', 'oportunidades']), 403);
        $this->resetValidation(); $this->editingId = null;
        $this->form = ['descripcion' => '', 'clientes_id' => '', 'contactos_id' => '', 'monedas_id' => '', 'formas_pago_id' => 1, 'estados_id' => 1, 'ejecutiva_ventas_id' => ''];
        $this->showForm = true;
    }

    public function editOpportunity($id): void
    {
        abort_unless(static::KIND === 'oportunidades', 403);
        $this->create();
        $this->editingId = Oportunidades::where('state', 1)->findOrFail($id)->id;
        $this->form = Oportunidades::findOrFail($id)->only(array_keys($this->form));
    }

    public function save()
    {
        abort_unless(in_array(static::KIND, ['cotizaciones', 'oportunidades']), 403);
        $service = app(\App\Services\Quotations::class);
        $this->validate(collect($service->rules())->mapWithKeys(fn ($rule, $field) => ['form.'.$field => $rule])->all());
        $opportunity = $service->save($this->form, $this->editingId, static::KIND === 'cotizaciones');
        $this->showForm = false;
        $this->message = 'Registro guardado correctamente.';
        if (static::KIND === 'cotizaciones') return redirect()->route('showCotizacion', $opportunity->id);
    }

    public function copy($id)
    {
        abort_unless(static::KIND === 'cotizaciones', 403);
        $copy = app(\App\Services\Quotations::class)->copy(Cotizaciones::where('state', 1)->findOrFail($id));
        return redirect()->route('showCotizacion', ['id' => $copy->oportunidades_id, 'cotizacion_id' => $copy->id]);
    }

    public function confirmDelete($id): void { abort_unless(in_array(static::KIND, ['cotizaciones', 'oportunidades']), 403); $this->query()->findOrFail($id); $this->confirmId = $id; }
    public function delete(): void
    {
        abort_unless(in_array(static::KIND, ['cotizaciones', 'oportunidades']), 403);
        $record = $this->query()->findOrFail($this->confirmId);
        $quotes = static::KIND === 'cotizaciones' ? [$record->id] : Cotizaciones::where('oportunidades_id', $record->id)->pluck('id')->all();
        if (OrdenVenta::whereIn('cotizaciones_id', $quotes)->where('state', 1)->exists()) {
            $this->addError('delete', 'El registro tiene órdenes de venta activas y no puede eliminarse.'); return;
        }
        $record->state = 0; $record->updated_by = auth()->id(); $record->save();
        $this->confirmId = null; $this->message = 'Registro desactivado.';
    }

    public function render()
    {
        \Illuminate\Support\Facades\Validator::make($this->only(['search','desde','hasta','estado','proveedor_id']), ['search' => 'string|max:200', 'desde' => 'nullable|date_format:Y-m-d', 'hasta' => 'nullable|date_format:Y-m-d', 'estado' => 'nullable|integer', 'proveedor_id' => 'nullable|integer'])->validate();
        $query = $this->query(); $term = trim($this->search);
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($filter) use ($term, $operator) {
                if (static::KIND === 'compras') $filter->where('proveedor', $operator, '%'.$term.'%')->orWhere('ruc', $operator, '%'.$term.'%')->orWhere('numero', $operator, '%'.$term.'%');
                elseif (static::KIND === 'ventas') $filter->where('numero_orden_compra', $operator, '%'.$term.'%')->orWhereHas('Cotizaciones.Oportunidades.Clientes', fn ($q) => $q->where('razon_social', $operator, '%'.$term.'%'));
                else {
                    $filter->where('descripcion', $operator, '%'.$term.'%')->orWhereHas(static::KIND === 'cotizaciones' ? 'Oportunidades.Clientes' : 'Clientes', fn ($q) => $q->where('razon_social', $operator, '%'.$term.'%'));
                }
                if (ctype_digit($term)) $filter->orWhere('id', (int) $term);
            });
        }
        if ($this->estado !== '') $query->where('estados_id', $this->estado);
        if ($this->desde) $query->whereDate('created_at', '>=', $this->desde);
        if ($this->hasta) $query->whereDate('created_at', '<=', $this->hasta);
        if (static::KIND === 'compras' && $this->proveedor_id) $query->where('proveedores_id', $this->proveedor_id);
        $records = $query->orderByDesc('id')->paginate(15);
        if ($this->page > $records->lastPage()) { $this->setPage($records->lastPage()); $records = $query->paginate(15); }
        $kind = static::KIND;
        $options = $this->showForm ? \App\Support\CommercialOptions::get($this->form['clientes_id'] ?? null) : [];
        return view('livewire.comercial.listado', ['records' => $records, 'kind' => $kind, 'options' => $options, 'estados' => Estados::where('state', 1)->get()]);
    }
}
