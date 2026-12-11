<table id="tableOrdenVentaProductos" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                <thead class="rounded-l-lg thead-ergo" id="cabeceraOrdenVentaProductos" style="height: 50px">
                    <tr class="tr-ergo">
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 30%">N° Orden Compra</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Proveedor</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Ejecutivo</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Importe</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Estado</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 20%">Opciones</th>
                    </tr>
                </thead>
                <tbody class="tbody-ergo" id=listaOrdenCompra>
                    @php
                        $i = $orden_compra->firstItem() - 1;
                    @endphp
                    @forelse ($orden_compra as $o)
                    @php
                        $i++;
                    @endphp
                    <tr class="ergo-border-top-width tr-ergo" id="pago{{ $o->id }}" data-pid="{{ $o->id }}">
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->id }}</p></td>
                        
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->proveedor }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->ejecutivo }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->importe_total }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->Estados->estado }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  >
                            <div class="flex items-center">
                                <div class="ml-4 text-sm">
                                    <a class="mr-4" href="{{url('detalleOrdenCompra',array($o->id))}}"><i class="fi fi-rr-eye"></i></a> 
                                    <button class="ml-4" onclick="eliminarOrdebCompra({{ $o->id }});"><i class="fi fi-rr-trash"></i></button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
<tr><td colspan="7" class="ergo-empty-state">No se encontraron órdenes de compra.</td></tr>
@endforelse
                </tbody>
            </table>