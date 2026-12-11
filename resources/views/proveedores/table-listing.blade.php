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
                            @php $i = $proveedores->firstItem() - 1; @endphp
                            @forelse ($proveedores as $p)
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
                            @empty
<tr><td colspan="6" class="ergo-empty-state">No se encontraron registros con la búsqueda actual.</td></tr>
@endforelse
                        </tbody>
                    </table>
