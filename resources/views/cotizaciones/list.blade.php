<div class="ergo-list-shell">
    {{-- The draft belongs to client widgets; nested Livewire selectors update independently. --}}
    <div wire:ignore class="hidden w-full" id="nuevacotizacion" style="min-height: 550px">
        @include('cotizaciones.form')
    </div>

    <div wire:ignore.self id="cotizaciones" class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="ergo-toolbar">
                <div class="ergo-toolbar-copy">
                    <p class="ergo-kicker">Cotizaciones</p>
                    <h2 class="ergo-page-title" id="titleMarca">Panel de cotizaciones</h2>
                    <p class="ergo-page-copy">Consulta, busca y abre cotizaciones desde una tabla mas limpia y consistente con el resto del modulo.</p>
                </div>

                <div class="ergo-toolbar-actions">
                    <div class="ergo-search relative flex items-center">
                        <button type="button" class="ergo-search-icon absolute left-3 top-1/2 z-10 -translate-y-1/2" data-listing-search="Cotizaciones" aria-label="Buscar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        <input wire:model.lazy="search" type="text" class="ergo-search-input pl-11 pr-11" placeholder="{{ __('Buscar cotizacion') }}..." id="buscadorcotizaciones" name="buscadorcotizaciones">
                        <button type="button" class="ergo-search-clear absolute right-3 top-1/2 z-10 -translate-y-1/2" id="limpiarbuscadorcotizaciones" aria-label="Limpiar busqueda">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </button>
                    </div>

                    <x-button-form type="button" class="ergo-btn-primary" id="btnNuevaCotizacion">{{ __('Nueva Cotizacion') }}</x-button-form>
                </div>
            </div>

            <div class="mt-6 ergo-table-card">
                <div class="ergo-table-header">
                    <div>
                        <h3 class="ergo-table-title">Listado general</h3>
                        <p class="ergo-table-copy">La tabla se actualiza con búsqueda y paginación manteniendo la misma estructura visual.</p>
                    </div>
                </div>

                <div class="ergo-table-scroll" id="tablaCotizaciones" name="tablaCotizaciones">
                    @include('cotizaciones.table-cotizaciones')
                </div>

                <div class="px-4 pb-4" id="paginacionCotizaciones" name="paginacionCotizaciones">
                    {{ $oportunidades->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</div>
