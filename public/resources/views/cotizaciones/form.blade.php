<form role="form">
    <div class="flex justify-between" >
        <input type="text" id="cotizacionesproductos_id" class="hidden">
        <div class="w-full ml-4">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                NUEVA COTIZACION
            </h2>
            <div class="flex justify-between">
                <div class="w-1/2 mr-4">
                    <div class="grid grid-cols-1">
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="clientes_id" class="block mb-1 text-sm font-medium text-gray-700">Empresa</label>
                            <select onchange="contactosClientes();" id="clientes_id" name="clientes_id"  class="" style="width: 100%" data-placeholder="Seleccione una empresa..."   data-allow-clear="false" title="Seleccione una empresa...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="contactos_id" class="block mb-1 text-sm font-medium text-gray-700">Contacto</label>
                            <select id="contactos_id" name="contactos_id" class="" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($contactos as $contacto)
                                    <option value="{{ $contacto->id }}">{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                @endforeach
                            </select>
                        </div> 
                        <div class="col-span-6 mt-3 sm:col-span-4">
                            <label for="formas_pago_id" class="block mb-1 text-sm font-medium text-gray-700">Forma de Pago</label>
                            <select id="formas_pago_id" name="formas_pago_id" class="" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una forma de pago...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($formaspago as $formapago)
                                    <option value="{{ $formapago->id }}">{{ $formapago->id }} - {{ $formapago->forma_pago }} ({{ $formapago->abreviatura }})</option>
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
                                    <option value="{{ $moneda->id }}" >{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>           
        </div>
    </div>
    <div class="w-full my-4">
        <x-button-form type="button" class="ml-4 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnGuardarCotizacion">{{ __('Guardar') }}</x-button-form>
    </div>
</form>