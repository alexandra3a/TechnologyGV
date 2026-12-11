<table class="w-full table-ergo ergo-table-modern">
    <thead class="thead-ergo"><tr><th class="ergo-table-cell">Nro</th><th class="ergo-table-cell">Orden</th><th class="ergo-table-cell">Proveedor / RUC</th><th class="ergo-table-cell">Fecha</th><th class="ergo-table-cell">Total</th><th class="ergo-table-cell">Estado</th><th class="ergo-table-cell">Opciones</th></tr></thead>
    <tbody class="tbody-ergo">
    @forelse($orden_compra as $orden)
        <tr class="tr-ergo ergo-hover-row"><td class="ergo-table-cell">{{ $orden_compra->firstItem() + $loop->index }}</td>
            <td class="ergo-table-cell">{{ $orden->numero ?: str_pad($orden->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td class="ergo-table-cell"><p class="font-semibold">{{ $orden->proveedor }}</p><p>{{ $orden->ruc }}</p></td>
            <td class="ergo-table-cell">{{ $orden->created_at?->format('d/m/Y') }}</td>
            <td class="ergo-table-cell text-right">{{ $orden->Monedas->simbolo ?? '' }} {{ number_format($orden->monto_total ?? 0, 2) }}</td>
            <td class="ergo-table-cell"><span class="ergo-status-pill">{{ $orden->Estados->estado ?? 'Sin estado' }}</span></td>
            <td class="ergo-table-cell"><a class="ergo-icon-btn" href="{{ route('showOrdenCompra', $orden->id) }}" title="Ver detalle y seguimiento"><i class="fi fi-rr-eye"></i></a></td>
        </tr>
    @empty<tr><td colspan="7" class="ergo-empty-state">No se encontraron órdenes con los filtros actuales.</td></tr>@endforelse
    </tbody>
</table>
