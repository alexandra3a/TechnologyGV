<table id="table_id0" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                    <tr class="tr-ergo">
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 30%">Marcas</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Descripción</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Opciones</th>
                    </tr>
                </thead>
                <tbody class="tbody-ergo" id=listaMarcas>
                    @php
                        $i = $marcas->firstItem() - 1;
                    @endphp
                    @forelse ($marcas as $m)
                    @php
                        $i++;
                    @endphp
                    <tr class="ergo-border-top-width tr-ergo" id="marca-{{ $m->id }}">
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $m->marca }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $m->descripcion }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  >
                            <p class="text-center text-gray-900 whitespace-no-wrap">
                                <button class="mr-4" onclick="mostrarMarca({{ $m->id }});"><i class="fi fi-rr-eye"></i></button> 
                                <button class="ml-4 mr-4" onclick="actualizarMarca({{ $m->id }});"><i class="fi fi-rr-pencil"></i></button> 
                                <button class="ml-4" onclick="eliminarMarca({{ $m->id }});"><i class="fi fi-rr-trash"></i></button>
                            </p>
                        </td>
                    </tr>
                    @empty
<tr><td colspan="4" class="ergo-empty-state">No se encontraron registros con la búsqueda actual.</td></tr>
@endforelse
                </tbody>
            </table>
