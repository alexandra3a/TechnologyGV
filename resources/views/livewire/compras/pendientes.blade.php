<div id="purchase-pending-list" class="ergo-page-shell" x-data="{ automatico: @entangle('autoRefresh') }">
    <div class="ergo-page-content">
        <div class="ergo-toolbar">
            <div><p class="ergo-kicker">Compras a proveedores</p><h2 class="ergo-page-title">Productos por comprar</h2>
                <p class="ergo-page-copy">Productos de cotizaciones aprobadas con número y archivo de OC del cliente. Selecciona los que comprarás a un proveedor.</p></div>
            <a href="{{ route('ordencompra') }}" class="ergo-btn-secondary">Órdenes de compra</a>
        </div>
        <div class="ergo-toolbar mt-6">
            <input type="search" wire:model.debounce.350ms="search" class="ergo-field-input" placeholder="Producto, parte, orden de venta, OC del cliente o proveedor cotizado" aria-label="Buscar productos pendientes">
            <button type="button" wire:click="comprar" wire:loading.attr="disabled" class="ergo-btn-primary">Comprar seleccionados ({{ count($seleccionados) }})</button>
        </div>
        @error('seleccionados')<p role="alert" class="text-red-700 mt-3">{{ $message }}</p>@enderror
        <div class="flex items-center gap-3 mt-4">
            <label><input type="checkbox" x-model="automatico"> Actualizar automáticamente</label>
            <button type="button" class="ergo-btn-secondary" wire:click="$refresh">Actualizar</button>
            <span wire:loading role="status">Actualizando...</span>
        </div>
        <div @if($autoRefresh) wire:poll.10s="refreshIfEnabled" @endif class="ergo-table-card mt-6">
            <div class="ergo-table-scroll" wire:loading.class="opacity-50">
                <table class="w-full table-ergo ergo-table-modern">
                    <thead class="thead-ergo"><tr>
                        <th class="ergo-table-cell">Seleccionar</th><th class="ergo-table-cell">Producto</th>
                        <th class="ergo-table-cell">Orden de venta / cliente</th><th class="ergo-table-cell">OC del cliente</th>
                        <th class="ergo-table-cell">Proveedor cotizado</th><th class="ergo-table-cell">Costo cotizado</th>
                        <th class="ergo-table-cell">Cantidad / comprada / pendiente</th>
                    </tr></thead>
                    <tbody>
                        @forelse($pendientes as $linea)
                            <tr wire:key="pendiente-{{ $linea->id }}" class="purchase-pending-row {{ in_array((string) $linea->id, $seleccionados) ? 'is-selected' : '' }}"
                                tabindex="0" @click="if (!$event.target.closest('a,button,input,label,select,textarea')) $el.querySelector('input[type=checkbox]').click()"
                                @keydown.space="if ($event.target === $el) { $event.preventDefault(); $el.querySelector('input[type=checkbox]').click() }"
                                @keydown.enter="if ($event.target === $el) { $event.preventDefault(); $el.querySelector('input[type=checkbox]').click() }">
                                <td class="ergo-table-cell"><input class="purchase-pending-checkbox" type="checkbox" wire:model="seleccionados" value="{{ $linea->id }}" aria-label="Seleccionar {{ $linea->Productos->producto }}"></td>
                                <td class="ergo-table-cell">{{ $linea->Productos->producto }}<p class="ergo-page-copy">{{ $linea->Productos->numero_parte }}</p></td>
                                <td class="ergo-table-cell"><a href="{{ route('showOrdenVenta', $linea->orden_venta_id) }}">{{ $linea->OrdenVenta->numero ?: $linea->orden_venta_id }}</a><p class="ergo-page-copy">{{ $linea->OrdenVenta->Cotizaciones->Oportunidades->Clientes->razon_social ?? 'Sin cliente' }}</p></td>
                                <td class="ergo-table-cell">{{ $linea->OrdenVenta->numero_orden_compra }}</td>
                                <td class="ergo-table-cell">{{ $linea->CotizacionProducto->Proveedor->razon_social ?? 'Sin proveedor registrado' }}</td>
                                <td class="ergo-table-cell">{{ $linea->OrdenVenta->Cotizaciones->Oportunidades->Monedas->simbolo ?? '' }} {{ number_format($linea->costo_cotizacion ?? 0, 5) }}</td>
                                <td class="ergo-table-cell">{{ $linea->cantidad }} / {{ $linea->cantidad_comprada ?? 0 }} / <strong>{{ round($linea->cantidad - ($linea->cantidad_comprada ?? 0), 3) }}</strong></td>
                            </tr>
                        @empty<tr><td colspan="7" class="ergo-empty-state">No hay productos pendientes con estos filtros.</td></tr>@endforelse
                    </tbody>
                </table>
            </div><div class="p-4">{{ $pendientes->links() }}</div>
        </div>
    </div>
</div>
