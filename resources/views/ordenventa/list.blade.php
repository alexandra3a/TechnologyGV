<div class="ergo-list-shell ergo-orders">
    <div class="w-full" id="ordenescompras">
        <div class="ergo-page-shell">
            <div class="ergo-page-content">
                <div class="ergo-toolbar">
                    <div class="ergo-toolbar-copy">
                        <p class="ergo-kicker">Orden venta</p>
                        <h2 class="ergo-page-title" id="titleMarca">Panel de ordenes de venta</h2>
                        <p class="ergo-page-copy">Consulta ordenes generadas, valida el cliente asociado y abre el detalle desde un listado mas claro.</p>
                    </div>

                    <div class="ergo-toolbar-actions">
                        <div class="ergo-search">
                            <button type="button" class="ergo-search-icon" onclick="buscarOrdenVenta()" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input wire:model.debounce.300ms="search" type="text" class="ergo-search-input" placeholder="{{ __('Buscar orden de venta') }}..." id="buscadorordenventa" name="buscadorordenventa" value="{{ request('search', request('termino')) }}">
                            <button data-listing-clear="OrdenVenta" type="button" class="ergo-search-clear" aria-label="Limpiar búsqueda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                @include('ordencompra.list-filters', ['modulo' => 'OrdenVenta'])
                <div class="mt-6 ergo-table-card">
                    <div class="ergo-table-header">
                        <div>
                            <h3 class="ergo-table-title">Listado de ordenes</h3>
                            <p class="ergo-table-copy">Resumen de numero de orden, cliente, direccion de entrega y estado actual.</p>
                        </div>
                    </div>

                    <div class="ergo-table-scroll">
                        <table id="tableOrdenVenta" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                            <thead class="thead-ergo" id="cabeceraOrdenVenta" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                    <th class="px-3 py-3 text-center" style="width: 12%">Orden venta</th>
                                    <th class="px-3 py-3 text-center" style="width: 16%">Orden compra</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Cliente</th>
                                    <th class="px-3 py-3 text-center" style="width: 22%">Direccion entrega</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Estado</th>
                                    <th class="px-3 py-3 text-center" style="width: 8%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaOrdenVenta">
                                @include('ordenventa.table-orden-venta')
                            </tbody>
                        </table><div id="paginacionOrdenVenta" class="px-4 py-4">{{ $orden_venta->links('pagination::tailwind') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
