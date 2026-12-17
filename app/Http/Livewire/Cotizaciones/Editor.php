<?php

namespace App\Http\Livewire\Cotizaciones;

use App\Http\Livewire\AuthenticatedComponent;
use App\Models\{Cotizaciones, CotizacionesProductos, Productos, OrdenVenta};
use Livewire\WithFileUploads;

class Editor extends AuthenticatedComponent
{
    use WithFileUploads;
    public $oportunidadId;
    public $cotizacionId;
    public $form = [];
    public $lineas = [];
    public $archivo;
    public $numeroOrden = '';
    public $direccionEntrega = '';
    public $message = '';

    public function mount($oportunidadId, $cotizacionId): void
    {
        $this->oportunidadId = (int) $oportunidadId; $this->cotizacionId = (int) $cotizacionId;
        $this->form = $this->quotation()->Oportunidades->only(array_keys(app(\App\Services\Quotations::class)->rules()));
        $this->loadLines();
    }
    public function updatingOportunidadId(): void { abort(403); }
    public function updatingCotizacionId(): void { abort(403); }
    protected function quotation() { return Cotizaciones::resolveForPreview($this->oportunidadId, $this->cotizacionId); }
    public function updatedForm($value, $key): void { if ($key === 'clientes_id') $this->form['contactos_id'] = ''; }

    protected function loadLines(bool $preserveEdits = false): void
    {
        $loaded = $this->quotation()->ProductosActivos->mapWithKeys(fn ($line) => [$line->id => [
            'descripcion_producto' => $line->descripcion_producto, 'cantidad' => $line->cantidad, 'costo' => $line->costo,
            'margen' => $line->margen_ganancia, 'precio' => $line->precio, 'stock' => $line->stock, 'proveedores_id' => $line->proveedores_id ?: '', 'comentario' => $line->comentario,
        ]])->all();
        $this->lineas = $preserveEdits ? array_replace($loaded, array_intersect_key($this->lineas, $loaded)) : $loaded;
    }

    public function updatedLineas($value, $key): void
    {
        [$id, $field] = explode('.', $key, 2);
        if (!isset($this->lineas[$id])) return;
        $cost = (float) ($this->lineas[$id]['costo'] ?: 0);
        if ($field === 'precio') $this->lineas[$id]['margen'] = $cost > 0 ? round(((float) $value / $cost - 1) * 100, 5) : 0;
        elseif (in_array($field, ['costo', 'margen'])) $this->lineas[$id]['precio'] = round($cost * (1 + (float) ($this->lineas[$id]['margen'] ?: 0) / 100), 5);
    }

    public function save(): void
    {
        $service = app(\App\Services\Quotations::class);
        $this->validate(collect($service->rules())->mapWithKeys(fn ($rule, $field) => ['form.'.$field => $rule])->all());
        \Illuminate\Support\Facades\DB::transaction(function () use ($service) {
            $quotation = $this->quotation();
            $service->save($this->form, $quotation->oportunidades_id);
            $quotation->descripcion = $this->form['descripcion']; $quotation->estados_id = $this->form['estados_id']; $quotation->save();
        });
        $this->message = 'Cotización guardada.';
    }

    public function addProduct($id): void
    {
        $this->quotation();
        $product = Productos::where('state', 1)->findOrFail($id);
        $line = new CotizacionesProductos;
        $line->cotizaciones_id = $this->cotizacionId; $line->productos_id = $product->id;
        $line->descripcion_producto = $product->producto; $line->cantidad = 1; $line->costo = 0; $line->state = 1; $line->created_by = auth()->id(); $line->save();
        $this->loadLines(true);
    }

    public function saveLine($id): void
    {
        $line = $this->quotation()->ProductosActivos()->findOrFail($id);
        $rules = ['descripcion_producto' => 'required|string|max:5000', 'cantidad' => 'required|integer|min:1|max:999999',
            'costo' => 'required|numeric|min:0|max:999999999', 'margen' => 'nullable|numeric|min:-100|max:100000',
            'stock' => 'nullable|string|max:255', 'comentario' => 'nullable|string|max:5000',
            'proveedores_id' => ['nullable', 'integer', \Illuminate\Validation\Rule::exists('empresas', 'id')->where('tipos_empresas_id', 1)->where('state', 1)]];
        $this->validate(collect($rules)->mapWithKeys(fn ($rule, $field) => ['lineas.'.$id.'.'.$field => $rule])->all());
        $data = $this->lineas[$id]; $data['proveedores_id'] = $data['proveedores_id'] ?: null;
        $request = \Illuminate\Http\Request::create('/updateCotizacionProducto', 'POST', array_merge($data, ['cotizacionesproducto_id' => $id, 'cotizaciones_id' => $this->cotizacionId]));
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $line, $data) {
            app(\App\Http\Controllers\CotizacionesProductosController::class)->update($request);
            $line->refresh(); $line->descripcion_producto = $data['descripcion_producto']; $line->comentario = $data['comentario'] ?? null; $line->save();
        });
        $this->message = 'Producto guardado.';
    }

    public function removeLine($id): void
    {
        $line = $this->quotation()->ProductosActivos()->findOrFail($id);
        if (OrdenVenta::where('cotizaciones_id', $this->cotizacionId)->where('state', 1)->exists()) { $this->addError('lineas', 'Esta cotización ya tiene una orden de venta.'); return; }
        $line->state = 0; $line->save(); unset($this->lineas[$id]);
        app(\App\Http\Controllers\CotizacionesProductosController::class)->recalcularMonto($this->cotizacionId);
    }

    public function createSale(): void
    {
        $this->quotation();
        $this->validate(['archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', 'numeroOrden' => 'required|string|max:100', 'direccionEntrega' => 'required|string|max:500']);
        $request = \Illuminate\Http\Request::create('/storeOrdenVenta', 'POST', ['cotizaciones_id' => $this->cotizacionId, 'numero_orden_compra' => $this->numeroOrden, 'direccion_entrega' => $this->direccionEntrega], [], ['archivo_orden_compra' => $this->archivo]);
        $request->setUserResolver(fn () => auth()->user());
        app(\App\Http\Controllers\OrdenVentaController::class)->store($request);
        $this->form['estados_id'] = $this->quotation()->estados_id;
        $this->archivo = null; $this->message = 'OC del cliente registrada. Los productos están disponibles en compras pendientes.';
    }

    public function send(): void
    {
        $quotation = $this->quotation();
        $email = $quotation->Oportunidades->Contactos?->correo;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $this->addError('envio', 'Registra un correo válido para el contacto.'); return; }
        app(\App\Http\Controllers\CotizacionesController::class)->send(\Illuminate\Http\Request::create('/sendCotizacion', 'POST', ['oportunidad_id' => $this->oportunidadId, 'cotizaciones_id' => $this->cotizacionId]));
        $this->message = 'Cotización enviada.';
    }

    public function render()
    {
        return view('livewire.cotizaciones.editor', ['quotation' => $this->quotation(),
            'options' => \App\Support\CommercialOptions::get($this->form['clientes_id'] ?? null),
            'suppliers' => \App\Models\Proveedores::where('state', 1)->where('tipos_empresas_id', 1)->pluck('razon_social', 'id'),
            'sale' => OrdenVenta::where('cotizaciones_id', $this->cotizacionId)->where('state', 1)->first()]);
    }
}
