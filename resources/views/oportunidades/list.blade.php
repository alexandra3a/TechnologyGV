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
                            <button type="button" class="ergo-search-icon" onclick="buscarOportunidad()" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input wire:model.lazy="search" type="text" class="ergo-search-input" placeholder="{{ __('Buscar oportunidad') }}..." id="buscadoroportunidad" name="buscadoroportunidad">
                            <button data-listing-clear="Oportunidades" type="button" class="ergo-search-clear" aria-label="Limpiar búsqueda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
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
                        <div id="tablaOportunidades">@include('oportunidades.table-listing')</div><div id="paginacionOportunidades" class="px-4 py-4">{{ $oportunidades->links('pagination::tailwind') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hidden w-full" id="nuevasoportunidades" style="min-height: 700px">
        @include('oportunidades.form')
    </div>
</div>
