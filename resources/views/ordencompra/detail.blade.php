<x-app-layout>
    <div class="w-full p-4 lg:p-10 ergo-orders"><div class="ergo-page-shell"><div class="ergo-page-content">
        <div class="ergo-toolbar"><div><p class="ergo-kicker">Detalle y seguimiento</p><h2 class="ergo-page-title">Orden de compra {{ str_pad($ordencompra->id, 6, '0', STR_PAD_LEFT) }}</h2><p class="ergo-page-copy">Registrada el {{ $ordencompra->created_at?->format('d/m/Y H:i') }} · {{ $ordencompra->Estados->estado ?? 'Sin estado' }}</p></div><div class="ergo-toolbar-actions"><a class="ergo-btn-secondary" href="{{ route('productoscomprarproveedores') }}">Volver al listado</a><a class="ergo-btn-primary" href="{{ route('previewordencompra', $ordencompra->id) }}" target="_blank" rel="noopener">Vista previa PDF</a></div></div>
        <form id="purchaseOrderForm" action="{{ route('ordencompra.update', $ordencompra->id) }}" method="POST" class="mt-6" data-mode="edit">
            @csrf
            <input type="hidden" id="orden_compra_id" value="{{ $ordencompra->id }}">
            <div id="purchase-errors" class="ergo-panel-card mb-4 hidden" role="alert" tabindex="-1"></div>
            <div class="ergo-panel-card">@include('ordencompra.form-fields')</div>
            @unless($moderna)<p class="ergo-page-copy mt-4">Orden histórica: las cantidades originales se conservan; puedes actualizar costos, observaciones y estado.</p>@endunless
            <div class="ergo-table-card mt-6"><div class="ergo-table-scroll"><table class="w-full table-ergo ergo-table-modern"><thead class="thead-ergo"><tr><th class="ergo-table-cell">Producto</th><th class="ergo-table-cell">Orden de venta</th><th class="ergo-table-cell">Cantidad</th><th class="ergo-table-cell">Costo unitario</th><th class="ergo-table-cell">Subtotal</th></tr></thead>
                <tbody id="purchase-selected" class="tbody-ergo">
                    @forelse($ordenproductos as $linea)
                    @php $venta = $moderna ? $linea->Origen?->OrdenVenta : $linea->OrdenVenta; @endphp
                    <tr class="js-purchase-line" data-line-id="{{ $linea->id }}"><td class="ergo-table-cell">{{ $linea->Productos->producto ?? 'Producto no disponible' }}</td><td class="ergo-table-cell">{{ $venta?->numero ?: $venta?->id }}<p class="ergo-page-copy">OC cliente: {{ $venta?->numero_orden_compra }}</p></td>
                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input js-purchase-quantity" min="0.001" max="999999999" step="0.001" required value="{{ $linea->cantidad }}" @readonly(!$moderna) aria-label="Cantidad del producto {{ $loop->iteration }}"></td>
                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input js-purchase-cost" min="0.00001" max="999999999" step="0.00001" required value="{{ $linea->costo_compra }}" aria-label="Costo del producto {{ $loop->iteration }}"></td>
                        <td class="ergo-table-cell js-purchase-subtotal">{{ number_format($linea->importe_subtotal ?? 0, 2) }}</td>
                    </tr>
                    @empty<tr><td colspan="5" class="ergo-empty-state">Esta orden no tiene productos registrados.</td></tr>@endforelse
                </tbody>
            </table></div></div>
            @include('ordencompra.totals')
            <div class="ergo-toolbar-actions mt-6"><x-button-form type="submit" class="ergo-btn-primary">Guardar cambios</x-button-form></div>
        </form>
        <div class="ergo-panel-card mt-6"><h3 class="ergo-panel-title">Historial de seguimiento</h3>
            @forelse($ordencompra->Eventos as $evento)<div class="py-3 border-b"><p>{{ $evento->descripcion }}</p><p class="ergo-page-copy">{{ $evento->created_at->format('d/m/Y H:i') }} · {{ $evento->Usuario->name ?? 'Usuario no disponible' }}</p></div>
            @empty<p class="ergo-page-copy">No hay eventos anteriores registrados para esta orden.</p>@endforelse
        </div>
    </div></div></div>
</x-app-layout>
