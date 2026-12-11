<div class="ergo-list-shell">
    <div class="hidden w-full" id="nuevacotizacion" style="min-height: 550px">
        @include('cotizaciones.form')
    </div>

    <div id="cotizaciones" class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="ergo-toolbar">
                <div class="ergo-toolbar-copy">
                    <p class="ergo-kicker">Cotizaciones</p>
                    <h2 class="ergo-page-title" id="titleMarca">Listado alterno</h2>
                    <p class="ergo-page-copy">Version compacta del listado con la misma base visual modernizada.</p>
                </div>

                <div class="ergo-toolbar-actions">
                    <div class="ergo-search">
                        <span class="ergo-search-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input wire:model.lazy="search" type="text" class="ergo-search-input" placeholder="{{ __('Buscar cotizacion') }}...">
                    </div>

                    <button class="ergo-btn-primary" id="btnNuevaCotizacion" type="button">
                        <i class="fi fi-rr-plus"></i>
                    </button>
                </div>
            </div>

            <div class="mt-6 ergo-table-card">
                <div class="ergo-table-scroll">
                    <table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                        <thead class="thead-ergo" style="height: 50px">
                            <tr class="tr-ergo">
                                <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                <th class="px-3 py-3 text-center" style="width: 28%">Descripcion</th>
                                <th class="px-3 py-3 text-center" style="width: 18%">Validez</th>
                                <th class="px-3 py-3 text-center" style="width: 22%">Fecha</th>
                                <th class="px-3 py-3 text-center" style="width: 12%">Estado</th>
                                <th class="px-3 py-3 text-center" style="width: 12%">Opciones</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-ergo" id="listaCotizaciones">
                            @php
                                $i = 0;
                            @endphp
                            @forelse ($cotizaciones as $c)
                                @php
                                    $i++;
                                @endphp
                                <tr class="ergo-border-top-width tr-ergo" id="cotizacion-{{ $c->id }}">
                                    <td class="ergo-table-cell text-center">{{ $i }}</td>
                                    <td class="ergo-table-cell">{{ $c->descripcion }}</td>
                                    <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $c->tiempos_validez_id }}</td>
                                    <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $c->created_at }}</td>
                                    <td class="ergo-table-cell text-center">
                                        <span class="ergo-status-pill">{{ $c->estados_id }}</span>
                                    </td>
                                    <td class="ergo-table-cell text-center">
                                        <div class="ergo-action-group">
                                            <button class="ergo-icon-btn" onclick="abrirCotizacion({{ $c->id }});" type="button"><i class="fi fi-rr-eye"></i></button>
                                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacion({{ $c->id }});" type="button"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="ergo-empty-state">No hay cotizaciones registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
