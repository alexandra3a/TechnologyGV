<table class="w-full table-ergo ergo-table-modern">
    <thead class="thead-ergo"><tr><th class="ergo-table-cell">Producto</th><th class="ergo-table-cell">Orden de venta</th><th class="ergo-table-cell">OC del cliente</th><th class="ergo-table-cell">Proveedor cotizado</th><th class="ergo-table-cell">Moneda cotizada</th><th class="ergo-table-cell">Pendiente</th><th class="ergo-table-cell">Costo cotizado</th><th class="ergo-table-cell">Acción</th></tr></thead>
    <tbody class="tbody-ergo">
    @forelse($pendientes as $pendiente)
        @php $saldo = round($pendiente->cantidad - ($pendiente->cantidad_comprada ?? 0), 3); @endphp
        <tr class="tr-ergo" data-pending-id="{{ $pendiente->id }}" data-product="{{ $pendiente->Productos->producto }}" data-part="{{ $pendiente->Productos->numero_parte }}" data-quantity="{{ $saldo }}" data-cost="{{ $pendiente->costo_cotizacion ?? 0 }}" data-currency="{{ $pendiente->OrdenVenta->Cotizaciones->Oportunidades->monedas_id ?? '' }}" data-sale="{{ $pendiente->OrdenVenta->numero ?: $pendiente->orden_venta_id }}" data-customer-order="{{ $pendiente->OrdenVenta->numero_orden_compra }}">
            <td class="ergo-table-cell">{{ $pendiente->Productos->producto }}<p class="ergo-page-copy">{{ $pendiente->Productos->numero_parte }}</p></td>
            <td class="ergo-table-cell"><a href="{{ route('showOrdenVenta', $pendiente->orden_venta_id) }}">{{ $pendiente->orden_venta_id }}</a></td>
            <td class="ergo-table-cell">{{ $pendiente->OrdenVenta->numero_orden_compra }}</td>
            <td class="ergo-table-cell">{{ $pendiente->CotizacionProducto->Proveedor->razon_social ?? 'Sin proveedor registrado' }}</td>
            <td class="ergo-table-cell">{{ $pendiente->OrdenVenta->Cotizaciones->Oportunidades->Monedas->simbolo ?? 'Sin moneda' }}</td>
            <td class="ergo-table-cell">{{ $saldo }}</td><td class="ergo-table-cell">{{ number_format($pendiente->costo_cotizacion ?? 0, 5) }}</td>
            <td class="ergo-table-cell"><button type="button" class="ergo-icon-btn js-purchase-add" title="Agregar a la orden"><i class="fi fi-rr-plus"></i></button></td>
        </tr>
    @empty<tr><td colspan="8" class="ergo-empty-state">No hay productos pendientes con esta búsqueda.</td></tr>@endforelse
    </tbody>
</table>
