<?php

namespace App\Http\Livewire\Cotizaciones;

use App\Http\Controllers\CotizacionesController;
use App\Models\{CotizacionesProductos, Productos};
use App\Services\QuotationCopies;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Copy extends \App\Http\Livewire\Modules\Cotizaciones
{
    public $draftHeader = [];
    public $draftLines = [];
    public $nextLineId = 1;
    public $closed = false;
    public $savedQuotationId;
    public $savedOpportunityId;

    public function mount($mode = 'index', $recordId = null)
    {
        $this->authorizeModule();
        $this->recordId = (int) $recordId;
        $this->mode = 'copy';
        $snapshot = app(QuotationCopies::class)->snapshot($this->recordId);
        $this->draftHeader = $snapshot['header'];
        foreach ($snapshot['lines'] as $line) $this->draftLines[$line['id']] = $line;
        $this->nextLineId = count($this->draftLines) + 1;
    }

    public function operate(string $method, string $path, array $data = []): array
    {
        $this->authorizeModule();
        $this->skipRender();
        try {
            if ($this->closed) throw ValidationException::withMessages(['copia' => 'La copia fue cancelada.']);
            $body = ['state' => 1, 'message' => 'Borrador actualizado.', 'error' => ''];
            $id = $data['cotizacionesproducto_id'] ?? $data['id'] ?? null;
            if (in_array($path, ['/updateCotizacionProducto', '/comentCotizacionProducto', '/deleteCotizacionProducto'], true)) {
                if (!isset($this->draftLines[$id])) throw ValidationException::withMessages(['producto' => 'El producto no pertenece a este borrador.']);
            }
            switch ($path) {
                case '/storeCotizacionProducto':
                    $product = Productos::where('state', 1)->findOrFail($data['productos_id'] ?? null);
                    $id = $this->nextLineId++;
                    $this->draftLines[$id] = ['id' => $id, 'productos_id' => $product->id, 'descripcion_producto' => $product->producto,
                        'cantidad' => 0, 'costo' => 0, 'margen_ganancia' => 0, 'precio' => 0, 'importe_subtotal' => 0,
                        'importe_igv' => 0, 'importe_total' => 0, 'stock' => '', 'comentario' => '', 'proveedores_id' => null];
                    break;
                case '/updateCotizacionProducto':
                    $fields = Validator::make($data, ['descripcion_producto' => 'sometimes|nullable|string|max:10000',
                        'stock' => 'nullable|string|max:255', 'cantidad' => 'required|numeric|min:0',
                        'costo' => 'required|numeric|min:0', 'margen' => 'required|numeric',
                        'proveedores_id' => 'nullable|integer|exists:empresas,id'])->validate();
                    $line = array_merge($this->draftLines[$id], Arr::only($fields, ['descripcion_producto', 'stock', 'cantidad', 'costo', 'proveedores_id']));
                    $line['margen_ganancia'] = $fields['margen'];
                    $line['precio'] = round($line['costo'] * (1 + $fields['margen'] / 100), 5);
                    $line['importe_subtotal'] = round($line['cantidad'] * $line['precio'], 2);
                    $this->draftLines[$id] = $line;
                    break;
                case '/comentCotizacionProducto':
                    $comment = Validator::make($data, ['comentario' => 'nullable|string|max:5000'])->validate();
                    $this->draftLines[$id]['comentario'] = $comment['comentario'] ?? null;
                    break;
                case '/deleteCotizacionProducto':
                    unset($this->draftLines[$id]);
                    break;
                case '/showCotizacionProducto': break;
                case '/copyCotizacion':
                    if (!$this->savedQuotationId) {
                        $lines = [];
                        foreach ($data['lineas'] ?? array_values($this->draftLines) as $line) {
                            if (!isset($this->draftLines[$line['id'] ?? null])) throw ValidationException::withMessages(['producto' => 'El producto no pertenece a este borrador.']);
                            $lines[] = array_merge($this->draftLines[$line['id']], Arr::only($line, QuotationCopies::LINE));
                        }
                        $quote = app(QuotationCopies::class)->save($this->recordId, $data['header'] ?? $this->draftHeader, $lines);
                        $this->savedQuotationId = $quote->id;
                        $this->savedOpportunityId = $quote->oportunidades_id;
                    }
                    return ['status' => 201, 'body' => $body + ['url' => url('/detalleCotizacion/'.$this->savedOpportunityId).'?cotizacion_id='.$this->savedQuotationId,
                        'cotizacion_id' => $this->savedQuotationId, 'oportunidad_id' => $this->savedOpportunityId]];
                default:
                    // Catalog lookups may read existing data; a draft never forwards an update to an original row.
                    if (in_array($path, ['/listPersona', '/listCliente', '/listMoneda', '/searchProducto'], true)) return parent::operate($method, $path, $data);
                    throw ValidationException::withMessages(['copia' => 'Guarda primero la nueva cotización para realizar esta acción.']);
            }
            return ['status' => 200, 'body' => $body + ['cotizacionproducto' => $this->draftLines[$id] ?? null, 'cotizacionesproductos' => array_values($this->draftLines)]];
        } catch (ValidationException $e) {
            return ['status' => 422, 'body' => ['message' => $e->getMessage(), 'errors' => $e->errors()]];
        }
    }

    public function cancel()
    {
        $this->closed = true;
        $this->draftLines = [];
        $this->draftHeader = [];
        $this->skipRender();
        $this->redirectRoute('cotizaciones');
    }

    public function render()
    {
        $this->authorizeModule();
        $source = app(QuotationCopies::class)->source($this->recordId);
        $request = Request::create('/', 'GET', ['cotizacion_id' => $source->id]);
        $data = app(CotizacionesController::class)->show($source->oportunidades_id, $request)->getData();
        $data['oportunidad'] = (clone $source->Oportunidades)->forceFill($this->draftHeader + ['id' => 0, 'estados_id' => 1]);
        $data['cotizacion'] = (clone $source)->forceFill(['id' => 0, 'oportunidades_id' => 0]);
        $data['cotizacionproductos'] = collect(array_values($this->draftLines))->map(fn ($line) => (new CotizacionesProductos)->forceFill($line));
        return view('livewire.modules.module', $data + ['moduleName' => 'Cotizaciones', 'modulePartial' => 'livewire.modules.cotizaciones-detail', 'isQuotationCopy' => true]);
    }
}
