@php
    $i = method_exists($orden_venta, 'firstItem') ? $orden_venta->firstItem() - 1 : 0;
@endphp
@forelse ($orden_venta as $o)
    @php
        $i++;
    @endphp
    <tr class="ergo-border-top-width tr-ergo" id="pago{{ $o->id }}" data-pid="{{ $o->id }}">
        <td class="ergo-table-cell text-center">{{ $i }}</td>
        <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $o->id }}</td>
        <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $o->numero_orden_compra }}</td>
        <td class="ergo-table-cell">
            <p class="font-semibold text-slate-800">
                @isset($o->Cotizaciones->Oportunidades){{ $o->Cotizaciones?->Oportunidades?->Clientes?->razon_social }}@endisset
                @isset($o->razon_social) {{ $o->razon_social }} @endisset
            </p>
        </td>
        <td class="ergo-table-cell">{{ $o->direccion_entrega }}</td>
        <td class="ergo-table-cell text-center">
            <span class="ergo-status-pill">
                <i class="fa fa-circle" style="color:@isset($o->Estados->color){{ $o->Estados->color }}@endisset @isset($o->color_estado){{ $o->color_estado }}@endisset !important"></i>
                @isset($o->Estados->estado){{ $o->Estados?->estado }}@endisset
                @isset($o->estado){{ $o->estado }}@endisset
            </span>
        </td>
        <td class="ergo-table-cell text-center">
            <div class="ergo-action-group">
                <a class="ergo-icon-btn" href="{{ url('detalleOrdenVenta', array($o->id)) }}" target="_blank">
                    <i class="fi fi-rr-eye"></i>
                </a>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="ergo-empty-state">No hay ordenes de venta registradas.</td>
    </tr>
@endforelse
