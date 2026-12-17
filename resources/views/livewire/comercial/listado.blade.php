<div class="ergo-page-shell reactive-page" x-data="{ formulario: @entangle('showForm') }"><div class="ergo-page-content">
    @php $title = ['cotizaciones' => 'Cotizaciones', 'oportunidades' => 'Oportunidades', 'ventas' => 'Órdenes de venta', 'compras' => 'Órdenes de compra'][$kind]; @endphp
    <div class="ergo-toolbar"><h1 class="ergo-page-title">{{ $title }}</h1>
        @if(in_array($kind, ['cotizaciones','oportunidades']))<button type="button" wire:click="create" class="ergo-btn-primary">Nuevo registro</button>
        @elseif($kind === 'compras')<a href="{{ route('productoscomprarproveedores') }}" class="ergo-btn-primary">Comprar productos pendientes</a>@endif
    </div>
    @if($message)<p role="status">{{ $message }}</p>@endif
    <div class="grid gap-3 mt-6 md:grid-cols-4"><input type="search" wire:model.debounce.350ms="search" class="ergo-field-input" placeholder="Buscar..." aria-label="Buscar {{ $title }}">
        <select wire:model="estado" class="ergo-field-input" aria-label="Estado"><option value="">Todos los estados</option>@foreach($estados as $state)<option value="{{ $state->id }}">{{ $state->estado }}</option>@endforeach</select>
        <label>Desde<input type="date" wire:model="desde" class="ergo-field-input w-full"></label><label>Hasta<input type="date" wire:model="hasta" class="ergo-field-input w-full"></label>
    </div><span wire:loading role="status">Actualizando...</span>
    <div class="ergo-table-card mt-5"><div class="ergo-table-scroll"><table class="w-full ergo-table-modern"><thead class="thead-ergo"><tr><th class="ergo-table-cell">Número</th><th class="ergo-table-cell">Cliente / proveedor</th><th class="ergo-table-cell">Descripción / OC cliente</th><th class="ergo-table-cell">Estado</th><th class="ergo-table-cell">Fecha</th><th class="ergo-table-cell">Acciones</th></tr></thead>
        <tbody>@forelse($records as $record)
            @php
                $opportunity = $kind === 'cotizaciones' ? $record->Oportunidades : ($kind === 'ventas' ? $record->Cotizaciones?->Oportunidades : $record);
                $client = $kind === 'compras' ? $record->proveedor : ($opportunity?->Clientes?->razon_social ?? 'Sin cliente');
                $url = match($kind) { 'cotizaciones' => route('showCotizacion', ['id' => $record->oportunidades_id, 'cotizacion_id' => $record->id]), 'oportunidades' => route('showoportunidad', $record->id), 'ventas' => route('showOrdenVenta', $record->id), 'compras' => route('showOrdenCompra', $record->id) };
            @endphp
            <tr wire:key="comercial-{{ $record->id }}"><td class="ergo-table-cell">{{ $record->numero ?: $record->id }}</td><td class="ergo-table-cell">{{ $client }}</td><td class="ergo-table-cell">{{ $kind === 'ventas' ? $record->numero_orden_compra : ($kind === 'compras' ? $record->ejecutivo : $record->descripcion) }}</td><td class="ergo-table-cell">{{ $record->Estados->estado ?? 'Sin estado' }}</td><td class="ergo-table-cell">{{ $record->created_at?->format('d/m/Y') }}</td><td class="ergo-table-cell"><div class="ergo-action-group"><a class="ergo-btn-secondary" href="{{ $url }}">Abrir</a>@if($kind === 'cotizaciones')<button type="button" wire:click="copy({{ $record->id }})" class="ergo-btn-secondary">Copiar</button>@endif @if(in_array($kind,['cotizaciones','oportunidades']))<button type="button" wire:click="confirmDelete({{ $record->id }})" class="ergo-btn-secondary">Eliminar</button>@endif</div></td></tr>
        @empty<tr><td colspan="6" class="ergo-empty-state">No se encontraron registros.</td></tr>@endforelse</tbody></table></div><div class="p-4">{{ $records->links() }}</div></div>
    @if($confirmId)<div class="ergo-panel-card" role="alertdialog" aria-label="Confirmar eliminación"><p>¿Deseas desactivar este registro?</p><button type="button" wire:click="delete" class="ergo-btn-primary">Confirmar</button><button type="button" wire:click="$set('confirmId', null)" class="ergo-btn-secondary">Cancelar</button></div>@endif
    <div x-show="formulario" x-cloak class="reactive-modal" @keydown.escape.window="formulario = false"><section class="reactive-modal-content" role="dialog" aria-modal="true" aria-label="Nuevo registro"><form wire:submit.prevent="save">@include('livewire.comercial.fields')<div class="ergo-toolbar-actions mt-6"><button type="submit" class="ergo-btn-primary" wire:loading.attr="disabled">Guardar</button><button type="button" @click="formulario = false" class="ergo-btn-secondary">Cancelar</button></div></form></section></div>
    @if($errors->any())<div role="alert" class="text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
</div></div>
