<x-app-layout>
    <div class="w-full p-12">
        <div class="w-full p-2 m-2">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                ORDEN VENTA N° @isset($orden_venta->id) {{$orden_venta->id}} - ORDEN COMPRA N° {{$orden_venta->numero_orden_compra}} @endisset
            </h2>
            <div class="flex justify-between">
                <div class="w-1/2 mr-4">
                    <div class="grid grid-cols-1">
                        <input class="hidden" type="text" id="orden_venta_id" name="orden_venta_id" value="{{$id}}">
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="clientes_id" class="block mb-1 text-sm font-medium text-gray-700">Empresa</label>
                            <select onchange="contactosClientes();" id="clientes_id" name="clientes_id"  class="" style="width: 100%" data-placeholder="Seleccione una empresa..."   data-allow-clear="false" title="Seleccione una empresa...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" @isset($oportunidad->clientes_id) @if($oportunidad->clientes_id==$cliente->id) selected @endif @endisset>{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="contactos_id" class="block mb-1 text-sm font-medium text-gray-700">Contacto</label>
                            <select id="contactos_id" name="contactos_id" class="" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($contactos as $contacto)
                                    <option value="{{ $contacto->id }}" @isset($oportunidad->contactos_id) @if($oportunidad->contactos_id==$contacto->id) selected @endif @endisset>{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                @endforeach
                            </select>
                        </div> 
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="formas_pago_id" class="block mb-1 text-sm font-medium text-gray-700">Forma de Pago</label>
                            <select id="formas_pago_id" name="formas_pago_id" class="" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una forma de pago...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($formaspago as $formapago)
                                    <option value="{{ $formapago->id }}" @isset($oportunidad->formas_pago_id) @if($oportunidad->formas_pago_id==$formapago->id) selected @endif @endisset>{{ $formapago->id }} - {{ $formapago->forma_pago }} ({{ $formapago->abreviatura }})</option>
                                @endforeach
                            </select>
                        </div>       
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="contactos_id" class="block mb-1 text-sm font-medium text-gray-700">Producto</label>
                            <select onchange="agregarCotizacionProducto();" id="productos_id" name="productos_id"  class="select-tailwind" style="width: 100%" data-placeholder="Seleccione un producto para agregar a la cotización..."   data-allow-clear="false" title="Seleccione una empresa...">
                                <option value="0">-SELECCIONAR-</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}" >{{ $producto->id }}-{{ $producto->numero_parte }}-{{ $producto->producto }}</option>
                                @endforeach
                            </select>
                        </div>                 
                    </div>
                </div>
                <div  class="w-1/2 ml-4">
                    <div class="grid grid-cols-1">
                        <div class="col-span-6 mt-3 mb-1 sm:col-span-4">
                            <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripcion</label>
                            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="descripcion" name="descripcion"  @isset($oportunidad->descripcion) value="{{ $oportunidad->descripcion }}" @endisset/>
                        </div>                    
                        <div class="col-span-6 mt-3 mb-1 sm:col-span-4">
                            <label for="monedas_id" class="block mb-1 text-sm font-medium text-gray-700">Moneda</label>
                            <select id="monedas_id" name="monedas_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una moneda..."   data-allow-clear="false" title="Seleccione una moneda...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($monedas as $moneda)
                                    <option value="{{ $moneda->id }}" @isset($oportunidad->monedas_id) @if($oportunidad->monedas_id==$moneda->id) selected @endif @endisset>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-6 mt-3 mb-1 sm:col-span-4">
                            <label for="estados_id" class="block mb-1 text-sm font-medium text-gray-700">Estado</label>
                            <select id="estados_id" name="estados_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione un estado..."   data-allow-clear="false" title="Seleccione un estado...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado->id }}" @isset($oportunidad->estados_id) @if($orden_venta->estados_id==$estado->id) selected @endif @endisset>{{ $estado->id }}-{{ $estado->estado }}</option>
                                @endforeach
                            </select>
                        </div>                
                        <div class="col-span-6 mt-2 mb-1 sm:col-span-4">
                            <label for="ejecutiva_ventas_id" class="block mb-1 text-sm font-medium text-gray-700">Ejecutiva de Ventas</label>
                            <select id="ejecutiva_ventas_id" name="ejecutiva_ventas_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una ejecutiva de ventas..."   data-allow-clear="false" title="Seleccione una ejecutiva de ventas...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($ejecutivas as $ejecutiva)
                                    <option value="{{ $ejecutiva->id }}" @isset($oportunidad->ejecutiva_ventas_id) @if($oportunidad->ejecutiva_ventas_id == $ejecutiva->id) selected @endif @endisset>{{ $ejecutiva->id }}-{{ $ejecutiva->name }}</option>
                                @endforeach
                            </select>
                        </div>                  
                    </div>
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
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Stock</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Cant.</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Margen</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Precio</th>
                                    <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Importe</th>
                                    {{--<th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 15%">Opciones</th>--}}
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id=listaCotizacionesProductos>
                                @php
                                    $i=1;
                                @endphp
                                @isset($cotizacionproductos)
                                    @foreach($cotizacionproductos as $cotprod)
                                        <tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto{{ $cotprod->id }}">
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" id="descripcion{{ $cotprod->id }}" value="{{ $cotprod->descripcion_producto }}"</p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock{{ $cotprod->id }}" value="{{ $cotprod->stock }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad{{ $cotprod->id }}" value="{{ $cotprod->cantidad }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo{{ $cotprod->id }}" value="{{ $cotprod->costo }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen{{ $cotprod->id }}" value="{{ $cotprod->margen_ganancia }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio{{ $cotprod->id }}" value="{{ $cotprod->precio }}" /></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe{{ $cotprod->id }}" value="{{ $cotprod->importe_subtotal }}" /></p></td>
                                            {{--<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">
                                                <button class="mr-4" onclick="actualizarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-disk"></i></button> 
                                                <button class="ml-4 mr-4" onclick="comentarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-comment-alt"></i></button>
                                                <button class="ml-4" onclick="eliminarCotizacionProducto({{ $cotprod->id }});"><i class="fi fi-rr-trash"></i></button>
                                            </p></td>--}}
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
                <x-button-form type="button" class="mr-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnActualizarOrdenVenta">{{ __('Guardar') }}</x-button-form>
                <x-button-form type="button" class="ml-2 mr-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnVistaPreviaOrdenVenta">{{ __('Vista Previa') }}</x-button-form>
                @if(!empty($orden_venta->archivo_orden_compra))
                    <a class="inline-flex items-center px-4 py-2 text-sm font-semibold tracking-widest text-gray-800 transition bg-white border-2 rounded-md focus:outline-none focus:ring disabled:opacity-25 ml-2 mr-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" href="{{url('/public/'.$orden_venta->archivo_orden_compra)}}" target="_blank">Orden Compra</a>
                @endif
                {{--<x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnEnviarCotizacion">{{ __('Enviar') }}</x-button-form>--}}
                {{--<x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnOrdenVenta">{{ __('Orden Venta') }}</x-button-form>--}}
            </div>
        </div>
    </div>
</x-app-layout>
