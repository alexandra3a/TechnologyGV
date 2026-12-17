<table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
    <thead class="thead-ergo" style="height: 50px">
        <tr class="tr-ergo">
            <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
            <th class="px-3 py-3 text-center" style="width: 10%">Número</th>
            <th class="px-3 py-3 text-center" style="width: 24%">Empresa</th>
            <th class="px-3 py-3 text-center" style="width: 24%">Descripción</th>
            <th class="px-3 py-3 text-center" style="width: 16%">Fecha</th>
            <th class="px-3 py-3 text-center" style="width: 10%">Estado</th>
            <th class="px-3 py-3 text-center" style="width: 14%">Opciones</th>
        </tr>
    </thead>
    <tbody class="tbody-ergo" id="listaCotizaciones">
        @php
            use Carbon\Carbon;
            $i = $oportunidades->firstItem();
        @endphp
        @isset($oportunidades)
            @forelse ($oportunidades as $o)
                @php
                    $copySource = $o->CotizacionesActivas->firstWhere('id', $o->id) ?? $o->CotizacionesActivas->first();
                @endphp
                <tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="oportunidad-{{ $o->id }}">
                    <td class="ergo-table-cell text-center">{{ $i }}</td>
                    <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $o->id }}</td>
                    <td class="ergo-table-cell">
                        <p class="font-semibold text-slate-800">{{ $o->Clientes->razon_social ?? 'Sin empresa' }}</p>
                    </td>
                    <td class="ergo-table-cell">
                        <p class="text-slate-700">{{ $o->descripcion }}</p>
                    </td>
                    <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ Carbon::parse($o->created_at)->format('d-m-Y H:i') }}</td>
                    <td class="ergo-table-cell text-center">
                        <span class="ergo-status-pill">
                            <i class="fa fa-circle" style="color:{{ $o->Estados->color ?? '#0C5FAB' }} !important"></i>
                            {{ $o->Estados->estado ?? 'Sin estado' }}
                        </span>
                    </td>
                    <td class="ergo-table-cell text-center">
                        <div class="ergo-action-group">
                            <button class="ergo-icon-btn" onclick="abrirCotizacion({{ $o->id }});" title="Abrir Cotizacion" type="button">
                                <i class="fi fi-rr-eye"></i>
                            </button>
                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarOportunidad({{ $o->id }});" title="Eliminar Cotizacion" type="button">
                                <i class="fi fi-rr-trash"></i>
                            </button>
                            <button class="ergo-icon-btn" onclick="copiarCotizacion({{ $copySource?->id }});" title="Copiar Cotizacion" type="button" @disabled(!$copySource)>
                                <i class="fi fi-rr-duplicate"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @php
                    $i++;
                @endphp
            @empty
                <tr>
                    <td colspan="7" class="ergo-empty-state">
                        No se encontraron cotizaciones con los filtros actuales.
                    </td>
                </tr>
            @endforelse
        @endisset
    </tbody>
</table>
