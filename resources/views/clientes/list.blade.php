<div class="w-full p-4 lg:p-10">
    <div class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div>
                    <p class="ergo-kicker">Empresas</p>
                    <h2 class="ergo-page-title" id="titleUnidadMedida">Clientes</h2>
                    <p class="ergo-page-copy">
                        Gestiona clientes, revisa sus datos principales y accede a sus contactos desde un listado unificado.
                    </p>
                </div>

                <div class="ergo-summary-card">
                    <span class="ergo-summary-label">Acciones</span>
                    <div class="ergo-summary-value">Base comercial</div>
                    <p class="ergo-summary-copy">Registra clientes, consulta sus contactos y mantén actualizada la información comercial.</p>
                    <div class="ergo-toolbar-actions mt-4">
                        <div class="ergo-search relative flex items-center">
                            <button type="button" class="ergo-search-icon absolute left-3 top-1/2 z-10 -translate-y-1/2" data-listing-search="Clientes" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input wire:model.lazy="search" type="text" class="ergo-search-input pl-11 pr-11" placeholder="Buscar cliente..." id="buscadorcliente" name="buscadorcliente">
                            <button type="button" class="ergo-search-clear absolute right-3 top-1/2 z-10 -translate-y-1/2" id="limpiarbuscadorcliente" aria-label="Limpiar busqueda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>

                        <button type="button" class="ergo-btn-primary whitespace-nowrap" onclick="nuevoCliente();">
                            <i class="fi fi-rr-plus mr-2"></i> Cliente
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8 ergo-table-card">
                <div class="ergo-table-header">
                    <div>
                        <h3 class="ergo-table-title">Listado de clientes</h3>
                        <p class="ergo-table-copy">Busca por razón social o RUC y administra el registro con acciones rápidas.</p>
                    </div>
                </div>
                
                <div class="ergo-table-scroll" id="tablaClientes" name="tablaClientes">
                    @include('clientes.table-clientes')
                </div>

                <div class="px-4 pb-4" id="paginacionClientes" name="paginacionClientes">
                    {{ $clientes->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</div>
