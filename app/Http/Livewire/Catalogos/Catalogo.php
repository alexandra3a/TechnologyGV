<?php

namespace App\Http\Livewire\Catalogos;

use App\Http\Livewire\AuthenticatedComponent;
use App\Support\Catalogs;
use Livewire\WithPagination;

abstract class Catalogo extends AuthenticatedComponent
{
    use WithPagination;

    protected const KIND = '';
    public $search = '';
    public $editingId = null;
    public $form = [];
    public $showForm = false;
    public $readOnly = false;
    public $confirmId = null;
    public $message = '';
    protected $queryString = ['search' => ['except' => '']];

    protected function query()
    {
        $definition = Catalogs::definition(static::KIND);
        $query = $definition['model']::where('state', 1);
        if (isset($definition['type'])) $query->where('tipos_empresas_id', $definition['type']);
        return $query;
    }

    public function updatingSearch(): void { $this->resetPage(); }

    public function create(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->form = array_fill_keys(array_keys(Catalogs::definition(static::KIND)['fields']), '');
        if (static::KIND === 'proveedores') $this->form['cuentas'] = [$this->emptyAccount()];
        $this->readOnly = false;
        $this->showForm = true;
    }

    public function edit($id, bool $readOnly = false): void
    {
        $record = $this->query()->findOrFail($id);
        $this->create();
        $this->editingId = $record->id;
        foreach (Catalogs::definition(static::KIND)['fields'] as $field => $definition) $this->form[$field] = $record->$field ?? '';
        if (static::KIND === 'proveedores') $this->form['cuentas'] = $record->Cuentas->map(fn ($account) => $account->only(['id', 'moneda_id', 'banco', 'numero_cuenta', 'cci']))->all() ?: [$this->emptyAccount()];
        $this->readOnly = $readOnly;
    }

    protected function emptyAccount(): array { return ['moneda_id' => '', 'banco' => '', 'numero_cuenta' => '', 'cci' => '']; }
    public function addAccount(): void { abort_unless(static::KIND === 'proveedores', 403); if (count($this->form['cuentas']) < 30) $this->form['cuentas'][] = $this->emptyAccount(); }
    public function removeAccount($index): void { unset($this->form['cuentas'][$index]); $this->form['cuentas'] = array_values($this->form['cuentas']); }

    public function save(): void
    {
        abort_if($this->readOnly, 403);
        $definition = Catalogs::definition(static::KIND);
        $rules = static::KIND === 'proveedores' ? (new \App\Http\Requests\SupplierRequest)->rules()
            : array_map(fn ($field) => $field[1], $definition['fields']);
        $this->validate(collect($rules)->mapWithKeys(fn ($rule, $field) => ['form.'.$field => $rule])->all());
        $data = \Illuminate\Support\Facades\Validator::make($this->form, $rules)->validate();
        if (static::KIND === 'proveedores') {
            app(\App\Services\Suppliers::class)->save($data, auth()->id(), $this->editingId ? (int) $this->editingId : null);
        } else {
            $record = $this->editingId ? $this->query()->findOrFail($this->editingId) : new $definition['model'];
            foreach ($data as $field => $value) $record->$field = str_ends_with($field, '_id') && $value === '' ? null : $value;
            if (isset($definition['type'])) $record->tipos_empresas_id = $definition['type'];
            $record->state = 1;
            $record->{$this->editingId ? 'updated_by' : 'created_by'} = auth()->id();
            $record->save();
        }
        $this->showForm = false;
        $this->message = 'Registro guardado correctamente.';
    }

    public function confirmDelete($id): void { $this->query()->findOrFail($id); $this->confirmId = $id; }
    public function delete(): void
    {
        $record = $this->query()->findOrFail($this->confirmId);
        $record->state = 0;
        $record->updated_by = auth()->id();
        $record->save();
        $this->confirmId = null;
        $this->message = 'Registro desactivado. Se conserva su historial.';
    }

    public function render()
    {
        $definition = Catalogs::definition(static::KIND);
        \Illuminate\Support\Facades\Validator::make(['search' => $this->search], ['search' => 'string|max:200'])->validate();
        $query = $this->query();
        $term = trim($this->search);
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($query) use ($definition, $term, $operator) {
                foreach ($definition['fields'] as $field => $info) if (!isset($info[2])) $query->orWhere($field, $operator, '%'.$term.'%');
                if (ctype_digit($term)) $query->orWhere('id', (int) $term);
            });
        }
        $records = $query->orderByDesc('id')->paginate(15);
        if ($this->page > $records->lastPage()) { $this->setPage($records->lastPage()); $records = $query->paginate(15); }
        $options = [];
        foreach ($definition['fields'] as $info) if (isset($info[2])) $options[$info[2]] = Catalogs::options($info[2]);
        if (static::KIND === 'proveedores') $options['monedas'] = Catalogs::options('monedas');
        return view('livewire.catalogos.catalogo', compact('definition', 'records', 'options'));
    }
}
