<div class="w-full p-4 lg:p-10">
    <div class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div>
                    <p class="ergo-kicker">Empresas</p>
                    <h2 class="ergo-page-title" id="titleUnidadMedida">Proveedores</h2>
                    <p class="ergo-page-copy">
                        Gestiona proveedores desde una vista mas clara y ubica rápidamente cada registro comercial.
                    </p>
                </div>

                <div class="ergo-summary-card">
                    <span class="ergo-summary-label">Acciones</span>
                    <div class="ergo-summary-value">Base de compras</div>
                    <p class="ergo-summary-copy">Registra proveedores, revisa su información y manten actualizada la base comercial.</p>
                    <div class="ergo-toolbar-actions mt-4">
                        <div class="ergo-search relative flex items-center">
                            <button type="button" class="ergo-search-icon absolute left-3 top-1/2 z-10 -translate-y-1/2" onclick="buscarProveedor();" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input type="text" class="ergo-search-input pl-11 pr-11" placeholder="Buscar proveedor..." id="buscadorproveedor" name="buscadorproveedor">
                            <button type="button" class="ergo-search-clear absolute right-3 top-1/2 z-10 -translate-y-1/2" id="limpiarbuscadorproveedor" aria-label="Limpiar busqueda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>

                        <button type="button" class="ergo-btn-primary whitespace-nowrap" onclick="nuevoProveedor();">
                            <i class="fi fi-rr-plus mr-2"></i> Proveedor
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8 ergo-table-card">
                <div class="ergo-table-header">
                    <div>
                        <h3 class="ergo-table-title">Listado de proveedores</h3>
                        <p class="ergo-table-copy">Consulta razón social, RUC y datos de contacto desde una tabla mas consistente.</p>
                    </div>
                </div>

                <div class="w-full px-3 pb-3">
                    <table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                        <thead class="thead-ergo" style="height: 50px">
                            <tr class="tr-ergo">
                                <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                <th class="px-3 py-3 text-center" style="width: 28%">Razón Social</th>
                                <th class="px-3 py-3 text-center" style="width: 14%">RUC</th>
                                <th class="px-3 py-3 text-center" style="width: 25%">Dirección</th>
                                <th class="px-3 py-3 text-center" style="width: 10%">Teléfono</th>
                                <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-ergo" id="listaProveedores">
                            @php $i = 0; @endphp
                            @foreach ($proveedores as $p)
                                @php $i++; @endphp
                                <tr class="ergo-border-top-width tr-ergo" id="proveedor-{{ $p->id }}">
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $p->razon_social }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $p->ruc_dni }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $p->direccion }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $p->telefono }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <div class="ergo-action-group">
                                            <button class="ergo-icon-btn" onclick="mostrarProveedor({{ $p->id }});" type="button" title="Ver proveedor"><i class="fi fi-rr-eye"></i></button>
                                            <button class="ergo-icon-btn" onclick="actualizarProveedor({{ $p->id }});" type="button" title="Editar proveedor"><i class="fi fi-rr-pencil"></i></button>
                                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarProveedor({{ $p->id }});" type="button" title="Eliminar proveedor"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($proveedores, 'links'))
                        <div class="flex justify-end mt-6">
                            {{ $proveedores->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>