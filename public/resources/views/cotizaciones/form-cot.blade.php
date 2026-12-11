<form role="form">
    <div class="flex justify-between" id="cargarproductos">
        <input type="text" id="cotizaciones_id" class="hidden">
        <div class="w-1/2 ml-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <select onchange="agregarCotizacionProducto();" id="productos_id" name="productos_id"  class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una empresa..."   data-allow-clear="false" title="Seleccione una empresa...">
                        <option value="0">-SELECCIONAR-</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}" >{{ $producto->id }}-{{ $producto->numero_parte }}-{{ $producto->producto }}</option>
                        @endforeach
                    </select>
                </div>                
            </div>
        </div>
        <div class="w-1/2 ml-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                     
                </div>                
            </div>
        </div>
    </div>
    <div class="justify-between hidden" id="editarcotizacionproductos">
        <input type="text" id="cotizacionesproductos_id" class="hidden">
        <div class="w-full ml-4">
            <div class="grid grid-cols-6 gap-4">
                <input type="text" id="cotizaciones_id" class="hidden">
                <div class="col-span-6 mt-3 sm:col-span-6">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripcion</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="descripcion_producto" name="descripcion_producto"  />
                </div> 
                <div class="col-span-6 mt-3 sm:col-span-6">
                    <label for="comentarios" class="block text-sm font-medium text-gray-700">Comentario</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="comentarios" name="comentarios"  />
                </div> 
                <div class="col-span-6 mt-3 sm:col-span-3">
                    <label for="cantidad" class="block text-sm font-medium text-gray-700">Cant.</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="number" id="cantidad" name="cantidad">
                </div>
                <div class="col-span-6 mt-3 sm:col-span-3">
                    <label for="costo" class="block text-sm font-medium text-gray-700">Costo $</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="number" id="costo" name="costo">
                </div>
                <div class="col-span-6 mt-3 sm:col-span-3">
                    <label for="margen_ganancia" class="block text-sm font-medium text-gray-700">Margen %</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="number" id="margen_ganancia" name="margen_ganancia">
                </div>
                <div class="col-span-6 mt-3 sm:col-span-3">
                    <label for="disponibilidad" class="block text-sm font-medium text-gray-700">Stock</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="disponibilidad" name="disponibilidad">
                </div>
                <div class="col-span-6 mt-3">
                    <x-button-form ></x-button-form>
                </div>
            </div>            
        </div>
    </div>
    <div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4">
        <div class="inline-block w-full">
            <div class="w-full">
                <table id="table_id1" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                    <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                        <tr class="tr-ergo">
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 5%">N°</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 50%">Producto</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Cant.</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Costo</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Margen</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Precio</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Importe</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 15%">Opciones</th>
                        </tr>
                    </thead>
                    <tbody class="tbody-ergo" id=listaCotizacionesProductos>
                    </tbody> 
                </table>
            </div>
        </div>
    </div>
    <div class="w-full mb-4">
        <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnVistaPreviaCotizacion">{{ __('Vista Previa') }}</x-button-form>
    </div>
</form>