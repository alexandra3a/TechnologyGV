<x-app-layout>
    <div class="w-full p-12">
        <div class="w-full p-2 m-2">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                ORDEN COMPRA N° @isset($ordencompra->id) {{$ordencompra->id}} @endisset
            </h2>
            <input class="hidden" type="text" id="orden_compra_id" name="orden_compra_id" value="{{$id}}">
            <div class="flex flex-wrap mb-6 -mx-3">
                <div class="w-full px-3 mb-6 md:w-1/2 md:mb-0">
                <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-first-name">Proveedor : </label>
                <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="proveedor" name="proveedor" type="text" placeholder="PROVEEDOR" value="{{ $ordencompra->proveedor }}">
                </div>
                <div class="w-full px-3 mb-6 md:w-1/2 md:mb-0">
                <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-first-name">Ruc : </label>
                <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="ruc" name="ruc" type="text" placeholder="RUC" value="{{ $ordencompra->ruc }}">
                </div>
                <div class="w-full px-3 md:w-1/2">
                <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Ejecutivo(a) : </label>
                <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="ejecutivos_proveedores" name="ejecutivos_proveedores" type="text" placeholder="EJECUTIVO" value="{{ $ordencompra->ejecutivo }}">
                </div>
                <div class="w-full px-3 md:w-1/2">
                <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Moneda : </label>
                <select id="monedas_id" name="monedas_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una moneda..."   data-allow-clear="false" title="Seleccione una moneda...">
                    <option value="">-SELECCIONAR-</option>
                    @foreach($monedas as $moneda)
                        <option value="{{ $moneda->id }}" @if($ordencompra->moneda_id==$moneda->id) selected @endif>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                    @endforeach
                </select>
                </div>
                <div class="w-full px-3 md:w-1/2">
                <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Número Cuenta : </label>
                <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="numero_cuenta_proveedores"  name="numero_cuenta_proveedores" type="text" placeholder="NUMERO CUENTA" value="{{ $ordencompra->numero_cuenta }}">
                </div>
            </div>
            <br>
            <hr>
            <br>
            <div class="w-full">
                <div class="inline-block w-full">
                    <div class="w-full">
                        <table id="table_id1" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                            <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 5%">N°</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 50%">Producto</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Cant.</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo Coti.</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo Real</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Importe</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 15%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id=listaCotizacionesProductos>
                                @php
                                    $i=1;
                                @endphp
                                @isset($ordenproductos)
                                    @foreach($ordenproductos as $cotprod)
                                        <tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto{{ $cotprod->id }}">
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" id="descripcion{{ $cotprod->id }}" value="{{ $cotprod->Productos->producto }}" onchange="actualizarOrdenCompraProducto({{ $cotprod->id  }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad{{ $cotprod->id }}" value="{{ $cotprod->cantidad }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costocotizacion{{ $cotprod->id }}" value="{{ $cotprod->costo_cotizacion }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costocompra{{ $cotprod->id }}" value="{{ $cotprod->costo_compra }}" onchange="calcularImporteOrdenCompraProducto({{ $cotprod->id  }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe{{ $cotprod->id }}" value="{{ $cotprod->importe_subtotal }}" onchange="actualizarImporteCotizacionProducto({{ $cotprod->id  }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">
                                                {{-- <button class="mr-4" onclick="actualizarOrdenCompraProducto({{ $cotprod->id }});"><i class="fi fi-rr-disk"></i></button> 
                                                <button class="ml-4" onclick="eliminarOrdenCompraProducto({{ $cotprod->id }});"><i class="fi fi-rr-trash"></i></button> --}}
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
            <div class="w-full mb-4">
                <x-button-form type="button" class="mr-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnActualizarOrdenCompra">{{ __('Guardar') }}</x-button-form>
                <x-button-form type="button" class="ml-2 mr-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnVistaPreviaOrdenCompra">{{ __('Vista Previa') }}</x-button-form>
                <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnEnviarOrdenCompra">{{ __('Enviar') }}</x-button-form>
            </div>
        </div>
    </div>
</x-app-layout>
