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
                            <button type="button" class="ergo-search-icon absolute left-3 top-1/2 z-10 -translate-y-1/2" onclick="buscarCliente();" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input type="text" class="ergo-search-input pl-11 pr-11" placeholder="Buscar cliente..." id="buscadorcliente" name="buscadorcliente">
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

                <div class="w-full px-3 pb-3">
                    <table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                        <thead class="thead-ergo" style="height: 50px">
                            <tr class="tr-ergo">
                                <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                <th class="px-3 py-3 text-center" style="width: 28%">Razón Social</th>
                                <th class="px-3 py-3 text-center" style="width: 14%">RUC</th>
                                <th class="px-3 py-3 text-center" style="width: 25%">Dirección/th>
                                <th class="px-3 py-3 text-center" style="width: 10%">Teléfono</th>
                                <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-ergo" id="listaClientes">
                            @php $i = 0; @endphp
                            @foreach ($clientes as $c)
                                @php $i++; @endphp
                                <tr class="ergo-border-top-width tr-ergo" id="cliente-{{ $c->id }}">
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $c->razon_social }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->ruc_dni }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $c->direccion }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->telefono }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <div class="ergo-action-group">
                                            <button class="ergo-icon-btn" onclick="mostrarCliente({{ $c->id }});" title="Ver cliente" type="button"><i class="fi fi-rr-eye"></i></button>
                                            <button class="ergo-icon-btn" onclick="actualizarCliente({{ $c->id }});" title="Editar cliente" type="button"><i class="fi fi-rr-pencil"></i></button>
                                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCliente({{ $c->id }});" title="Eliminar cliente" type="button"><i class="fi fi-rr-trash"></i></button>
                                            <button class="ergo-icon-btn" onclick="mostrarContactos({{ $c->id }})" title="Ver contactos" type="button"><i class="fi fi-rr-users"></i></button>
                                            <button class="ergo-icon-btn" onclick="nuevaPersona({{ $c->id }})" title="Nuevo contacto" type="button"><i class="fi fi-rr-user-add"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($clientes, 'links'))
                        <div class="flex justify-end mt-6">
                            {{ $clientes->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>