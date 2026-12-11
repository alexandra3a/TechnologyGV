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
                            @php $i = $productos->firstItem() - 1; @endphp
                            @forelse ($productos as $p)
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
                            @empty
<tr><td colspan="5" class="ergo-empty-state">No se encontraron registros con la búsqueda actual.</td></tr>
@endforelse
                        </tbody>
                    </table>
