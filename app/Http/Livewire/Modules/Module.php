<?php

namespace App\Http\Livewire\Modules;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\JsonResponse;

/** Keeps the existing module views and dialog widgets while Livewire owns transport. */
abstract class Module extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $filters = ['estado' => '', 'proveedor_id' => '', 'desde' => '', 'hasta' => ''];
    public $mode = 'index';
    public $recordId;
    public $initialSelection = [];
    public $customerOrderFile;

    protected $module;
    protected $folder;
    protected $controller;

    public function mount($mode = 'index', $recordId = null)
    {
        $this->authorizeModule();
        $this->mode = $mode;
        $this->recordId = $recordId;
        $this->search = (string) request('search', '');
        foreach (array_keys($this->filters) as $filter) {
            $this->filters[$filter] = (string) request($filter, '');
        }
        $this->initialSelection = request('productos', []);
    }

    public function hydrate() { $this->authorizeModule(); }

    protected function authorizeModule(): void
    {
        abort_unless(Auth::check(), 401);
        $user = Auth::user();
        abort_if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail(), 403);
    }

    public function updatedSearch() { $this->resetPage(); }
    public function paginationView() { return 'pagination::tailwind'; }
    public function paginationSimpleView() { return 'pagination::simple-tailwind'; }
    public function updatedFilters() { $this->resetPage(); }
    public function clearSearch() { $this->search = ''; $this->resetPage(); }

    /** Only existing, explicitly allowed module routes can be invoked. */
    public function operate(string $method, string $path, array $data = []): array
    {
        $this->authorizeModule();
        $this->skipRender(); // Dialog and detail widgets retain their current client state.
        abort_unless(in_array(strtoupper($method), ['GET', 'POST'], true) && str_starts_with($path, '/') && !str_starts_with($path, '//'), 404);
        $request = $this->moduleRequest($path, strtoupper($method), $data);
        $route = app('router')->getRoutes()->match($request);
        $allowed = [
            'MarcasController' => ['store', 'show', 'update', 'delete'],
            'UnidadesMedidasController' => ['store', 'show', 'update', 'delete'],
            'ProductosController' => ['store', 'show', 'search', 'update', 'delete'],
            'ClientesController' => ['store', 'show', 'search', 'update', 'delete', 'list'],
            'ProveedoresController' => ['store', 'show', 'search', 'update', 'delete', 'purchaseData'],
            'PersonasController' => ['store', 'show', 'update', 'delete', 'list'],
            'MonedasController' => ['list'],
            'OportunidadesController' => ['store', 'search', 'update', 'delete'],
            'CotizacionesController' => ['store', 'search', 'copy', 'update', 'delete', 'send'],
            'CotizacionesProductosController' => ['store', 'show', 'update', 'delete', 'coment'],
            'OrdenVentaController' => ['form', 'store', 'search', 'update'],
            'OrdenCompraController' => ['store', 'selected', 'pendingProducts', 'updateOrder', 'update'],
        ];
        [$controller, $action] = explode('@', $route->getActionName()) + [null, null];
        abort_unless(str_starts_with($controller, 'App\\Http\\Controllers\\') && in_array($action, $allowed[class_basename($controller)] ?? [], true), 404);
        $request->setRouteResolver(fn () => $route);
        try {
            if ($this->customerOrderFile && $controller === \App\Http\Controllers\OrdenVentaController::class && $action === 'store') {
                $this->validateOnly('customerOrderFile', ['customerOrderFile' => 'file|mimes:pdf,jpg,jpeg,png|max:10240']);
                $request->files->set('archivo_orden_compra', $this->customerOrderFile);
            }
            $response = $this->withRequest($request, fn () => $route->run());
            abort_unless($response instanceof JsonResponse, 422);
            if ($controller === \App\Http\Controllers\OrdenVentaController::class && $action === 'store') $this->customerOrderFile = null;
            return ['status' => $response->getStatusCode(), 'body' => $response->getData(true)];
        } catch (ValidationException $e) {
            return ['status' => 422, 'body' => ['message' => $e->getMessage(), 'errors' => $e->errors()]];
        }
    }

    protected function moduleRequest(string $path, string $method, array $data): Request
    {
        $request = Request::create($path, $method, $data);
        $request->setUserResolver(fn () => Auth::user());
        $request->setLaravelSession(request()->hasSession() ? request()->session() : app('session.store'));
        $request->headers->set('Accept', 'application/json');
        return $request;
    }

    protected function withRequest(Request $request, callable $callback)
    {
        $previous = app('request');
        app()->instance('request', $request);
        try { return $callback(); }
        finally { app()->instance('request', $previous); }
    }

    public function render()
    {
        $this->authorizeModule();
        abort_unless(in_array($this->mode, ['index', 'detail', 'create'], true), 404);
        abort_if($this->mode !== 'index' && !in_array($this->module, ['Oportunidades', 'Cotizaciones', 'OrdenVenta', 'OrdenCompra'], true), 404);
        abort_if($this->mode === 'create' && $this->module !== 'OrdenCompra', 404);
        $request = $this->moduleRequest('/', 'GET', array_merge($this->filters, [
            'search' => $this->search, 'page' => $this->page, 'id' => $this->recordId, 'productos' => $this->initialSelection,
        ]));
        // Index controllers return their original view data; the component uses the same partial.
        $data = $this->withRequest($request, function () use ($request) {
            $controller = app('App\\Http\\Controllers\\'.$this->controller.'Controller');
            if ($this->mode === 'detail') {
                $view = app()->call([$controller, 'show'], ['id' => $this->recordId, 'request' => $request]);
            } elseif ($this->mode === 'create') {
                $view = $controller->create($request);
            } else {
                $view = app()->call([$controller, 'index'], ['request' => $request]);
            }
            if ($view instanceof \Illuminate\Http\RedirectResponse) return ['redirectTo' => $view->getTargetUrl()];
            $data = $view->getData();
            if ($this->module === 'Cotizaciones' && $this->mode === 'index') {
                $data['oportunidades'] = \App\Models\Oportunidades::searchOportunidades($this->search);
            }
            return $data;
        });
        if (isset($data['redirectTo'])) $this->redirect($data['redirectTo']);
        if ($this->mode === 'index') {
            foreach ($data as $records) {
                if ($records instanceof \Illuminate\Pagination\LengthAwarePaginator && $records->currentPage() > $records->lastPage()) {
                    $this->setPage($records->lastPage());
                    return $this->render();
                }
            }
        }
        return view('livewire.modules.module', $data + ['moduleName' => $this->module,
            'modulePartial' => $this->mode === 'index' ? $this->folder.'.list' : 'livewire.modules.'.$this->folder.'-'.$this->mode]);
    }
}
