<div class="ergo-list-shell">
    <div class="w-full" id="oportunidades">
        <div class="ergo-page-shell">
            <div class="ergo-page-content">
                <div class="ergo-toolbar">
                    <div class="ergo-toolbar-copy">
                        <p class="ergo-kicker">Oportunidades</p>
                        <h2 class="ergo-page-title" id="titleMarca">Panel de oportunidades</h2>
                        <p class="ergo-page-copy">Consulta el pipeline comercial y entra al detalle de cada oportunidad desde una vista mas ordenada.</p>
                    </div>

                    <div class="ergo-toolbar-actions">
                        <div class="ergo-search">
                            <span class="ergo-search-icon">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input wire:model.lazy="search" type="text" class="ergo-search-input" placeholder="{{ __('Buscar oportunidad') }}..." id="buscadoroportunidad" name="buscadoroportunidad">
                            <span class="ergo-search-clear">
                                <svg class="w-5 h-5" wire:click="clear" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                        </div>

                        <x-button-form type="button" class="ergo-btn-primary" onclick="nuevaOportunidad();">{{ __('Nueva Oportunidad') }}</x-button-form>
                    </div>
                </div>

                <div class="mt-6 ergo-table-card">
                    <div class="ergo-table-header">
                        <div>
                            <h3 class="ergo-table-title">Listado comercial</h3>
                            <p class="ergo-table-copy">Seguimiento rapido de empresa, descripcion, fecha de solicitud y estado.</p>
                        </div>
                    </div>

                    <div class="ergo-table-scroll">
                        <table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                            <thead class="thead-ergo" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Empresa</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Descripcion</th>
                                    <th class="px-3 py-3 text-center" style="width: 18%">Fecha</th>
                                    <th class="px-3 py-3 text-center" style="width: 14%">Estado</th>
                                    <th class="px-3 py-3 text-center" style="width: 12%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaOportunidades">
                                @php
                                    $i = 0;
                                @endphp
                                @forelse ($oportunidades as $o)
                                    @php
                                        $i++;
                                    @endphp
                                    <tr class="ergo-border-top-width tr-ergo" id="oportunidad-{{ $o->id }}">
                                        <td class="ergo-table-cell text-center">{{ $i }}</td>
                                        <td class="ergo-table-cell"><p class="font-semibold text-slate-800">{{ $o->razon_social }}</p></td>
                                        <td class="ergo-table-cell">{{ $o->descripcion }}</td>
                                        <td class="ergo-table-cell text-center ergo-table-cell-muted">{{ $o->created_at }}</td>
                                        <td class="ergo-table-cell text-center">
                                            <span class="ergo-status-pill">
                                                @isset($o->Estados)
                                                    <i class="fa fa-circle" style="color:{{ $o->Estados->color }} !important"></i>
                                                    {{ $o->Estados->estado }}
                                                @else
                                                    {{ $o->estado }}
                                                @endisset
                                            </span>
                                        </td>
                                        <td class="ergo-table-cell text-center">
                                            <div class="ergo-action-group">
                                                <a class="ergo-icon-btn" href="{{ url('detalleOportunidad', array($o->id)) }}">
                                                    <i class="fi fi-rr-eye"></i>
                                                </a>
                                                <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarOportunidad({{ $o->id }});" type="button">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="ergo-empty-state">No hay oportunidades registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hidden w-full" id="nuevasoportunidades" style="min-height: 700px">
        @include('oportunidades.form')
    </div>
</div>
