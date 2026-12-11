<div class="ergo-list-shell">
    <div class="hidden w-full" id="nuevascotizaciones">
        @include('cotizaciones.form')
    </div>

    <div id="cotizaciones" class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="ergo-toolbar">
                <div class="ergo-toolbar-copy">
                    <p class="ergo-kicker">Cotizaciones</p>
                    <h2 class="ergo-page-title">Cotizaciones relacionadas</h2>
                    <p class="ergo-page-copy">Vista resumida para trabajar dentro de otros modulos manteniendo la misma linea visual.</p>
                </div>

                <div class="ergo-toolbar-actions">
                    <x-button-form type="button" class="ergo-btn-primary" id="btnNuevaCotizacion">{{ __('Crear Cotizacion') }}</x-button-form>
                </div>
            </div>

            <div class="mt-6 ergo-table-card">
                <div class="ergo-table-header">
                    <div>
                        <h3 class="ergo-table-title">Historial</h3>
                        <p class="ergo-table-copy">Resumen rapido de cotizaciones generadas para este contexto.</p>
                    </div>
                </div>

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
                                            <button class="ergo-icon-btn" onclick="mostrarCotizacion({{ $c->id }});" type="button">
                                                <i class="fi fi-rr-eye"></i>
                                            </button>
                                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacion({{ $c->id }});" type="button">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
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
