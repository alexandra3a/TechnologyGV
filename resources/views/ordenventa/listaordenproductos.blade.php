
<div class="w-full">
    <div class="inline-block w-full">
        <div class="w-full">
            <table id="table_id1" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                    <tr class="tr-ergo">
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 5%">N°</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 50%">Producto</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Cant.</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo Cot.</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo Act.</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Importe</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 15%">Opciones</th>
                    </tr>
                </thead>
                <tbody class="tbody-ergo" id=listaOrdenCompraProductos>
                    @php
                        $i=1;
                    @endphp
                    @isset($ordenproductos)
                        @foreach($ordenproductos as $cotprod)
                            <tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto{{ $cotprod->id }}">
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" id="descripcion{{ $cotprod->id }}" value="{{ $cotprod->Productos->producto }}" onchange="actualizarCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad{{ $cotprod->id }}" value="{{ $cotprod->cantidad }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costocotizacion{{ $cotprod->id }}" value="{{ $cotprod->costo_cotizacion }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costocompra{{ $cotprod->id }}" value="{{ $cotprod->costo_compra }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe{{ $cotprod->id }}" value="{{ $cotprod->importe_subtotal }}" onchange="calcularImporteCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">
                                    <button class="mr-4" onclick="actualizarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-disk"></i></button> 
                                    <button class="ml-4 mr-4" onclick="comentarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-comment-alt"></i></button>
                                    <button class="ml-4" onclick="eliminarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-trash"></i></button>
                                </p></td>
                            </tr>
                        @php
                            $i++;
                        @endphp
                        @endforeach
                    @endisset
                </tbody> 
            </table>
        </div>
    </div>
</div>