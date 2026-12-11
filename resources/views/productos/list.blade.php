<div class="w-full px-4 pb-4 pt-2 lg:px-10 lg:pb-10 lg:pt-4">
    <div class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div>
                    <p class="ergo-kicker">Catalogos</p>
                    <h2 class="ergo-page-title" id="titleMarca">Productos</h2>
                    <p class="ergo-page-copy">
                        Administra el catalogo de productos con una vista mas clara, busqueda directa y acciones rápidas.
                    </p>
                </div>

                <div class="ergo-summary-card">
                    <span class="ergo-summary-label">Acciones</span>
                    <div class="ergo-summary-value">Catalogo activo</div>
                    <p class="ergo-summary-copy">Crea productos, revisa su detalle y mantén actualizado el número de parte.</p>
                    <div class="ergo-toolbar-actions justify-start mt-4">
                        <div class="ergo-search relative flex items-center">
                            <button type="button" class="ergo-search-icon absolute left-3 top-1/2 z-10 -translate-y-1/2" onclick="buscarProducto();" aria-label="Buscar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            <input type="text" class="ergo-search-input pl-11 pr-11" placeholder="Buscar producto o numero de parte..." id="buscadorproductos" name="buscadorproductos">
                            <button type="button" class="ergo-search-clear absolute right-3 top-1/2 z-10 -translate-y-1/2" id="limpiarbuscadorproductos" aria-label="Limpiar busqueda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>

                        <button type="button" class="ergo-btn-primary whitespace-nowrap" onclick="nuevoProducto();">
                            <i class="fi fi-rr-plus mr-2"></i>Nuevo producto
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-12 ergo-table-card">
                <div class="ergo-table-header">
                    <div>
                        <h3 class="ergo-table-title">Listado de productos</h3>
                        <p class="ergo-table-copy">Busca por nombre o número de parte y administra el catálogo desde una sola tabla.</p>
                    </div>
                </div>

                <div class="w-full px-3 pb-3">
                    <table id="table_id0" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                        <thead class="thead-ergo" style="height: 50px">
                            <tr class="tr-ergo">
                                <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                <th class="px-3 py-3 text-center" style="width: 34%">Producto</th>
                                <th class="px-3 py-3 text-center" style="width: 28%">Descripcion</th>
                                <th class="px-3 py-3 text-center" style="width: 15%">Número de Parte</th>
                                <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-ergo" id="listaProductos">
                            @php $i = 0; @endphp
                            @foreach ($productos as $p)
                                @php $i++; @endphp
                                <tr class="ergo-border-top-width tr-ergo" id="producto-{{ $p->id }}">
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $p->producto }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-left text-gray-900">{{ $p->descripcion }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <p class="text-center text-gray-900 whitespace-no-wrap">{{ $p->numero_parte }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                        <div class="ergo-action-group">
                                            <button class="ergo-icon-btn" onclick="mostrarProducto({{ $p->id }});" title="Ver producto" type="button"><i class="fi fi-rr-eye"></i></button>
                                            <button class="ergo-icon-btn" onclick="actualizarProducto({{ $p->id }});" title="Editar producto" type="button"><i class="fi fi-rr-pencil"></i></button>
                                            <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarProducto({{ $p->id }});" title="Eliminar producto" type="button"><i class="fi fi-rr-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($productos, 'links'))
                        <div class="flex justify-end mt-6">
                            {{ $productos->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>