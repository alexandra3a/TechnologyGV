<?php

namespace App\Http\Livewire\Compras;

use App\Services\PurchaseOrders;
use Livewire\{Component, WithPagination};

class Pendientes extends Component
{
    use WithPagination;

    public $search = '';
    public $seleccionados = [];
    public $autoRefresh = true;
    protected $queryString = ['search' => ['except' => '']];

    public function updatingSearch(): void { $this->resetPage(); }

    public function refreshIfEnabled()
    {
        if (!$this->autoRefresh) $this->skipRender();
    }

    public function comprar()
    {
        $this->validate(['seleccionados' => ['required', 'array', 'min:1', 'max:200'],
            'seleccionados.*' => ['integer', 'distinct', 'min:1']]);
        return redirect()->route('ordencompra.create', ['productos' => $this->seleccionados]);
    }

    public function render()
    {
        \Illuminate\Support\Facades\Validator::make(['search' => $this->search], ['search' => 'string|max:200'])->validate();
        $query = app(PurchaseOrders::class)->pendingQuery($this->search);
        $pendientes = $query->orderBy('id')->paginate(15);
        if ($this->page > $pendientes->lastPage()) {
            $this->setPage($pendientes->lastPage());
            $pendientes = $query->paginate(15);
        }
        return view('livewire.compras.pendientes', compact('pendientes'));
    }
}
