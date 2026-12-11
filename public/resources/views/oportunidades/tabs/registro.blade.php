<form role="form">
    <div class="flex justify-between">
        <div class="w-1/2 mr-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="xclientes_id" class="block mb-1 text-sm font-medium text-gray-700">Empresa</label>
                    <select onchange="xcontactosClientes();" id="xclientes_id" name="xclientes_id"  class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una empresa..."   data-allow-clear="false" title="Seleccione una empresa...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }} - {{ $cliente->ruc_dni }} - {{ $cliente->razon_social }}" @isset($oportunidad->clientes_id) @if($oportunidad->clientes_id==$cliente->id) selected @endif @endisset>{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="xcontactos_id" class="block mb-1 text-sm font-medium text-gray-700">Contacto</label>
                    <select id="xcontactos_id" name="xcontactos_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($contactos as $contacto)
                            <option value="{{ $contacto->id }} - {{ $contacto->nombres }} {{ $contacto->apellidos }}" @isset($oportunidad->contactos_id) @if($oportunidad->contactos_id==$contacto->id) selected @endif @endisset>{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                        @endforeach
                    </select>
                </div>                 
            </div>
        </div>
        <div  class="w-1/2 ml-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="xdescripcion" class="block text-sm font-medium text-gray-700">Descripcion</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="xdescripcion" name="xdescripcion" value="{{ $oportunidad->descripcion }}" />
                </div>                    
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="xmonedas_id" class="block mb-1 text-sm font-medium text-gray-700">Moneda</label>
                    <select id="xmonedas_id" name="xmonedas_id" class="select-tailwind" style="width: 50%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($monedas as $moneda)
                            <option value="{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}" @isset($oportunidad->monedas_id) @if($oportunidad->monedas_id==$moneda->id) selected @endif @endisset>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                        @endforeach
                    </select>
                </div>                   
            </div>
        </div>
    </div>
    <div class="flex justify-end mt-4">
        <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnActualizarOportunidad">{{ __('Actualizar') }}</x-button-form>
    </div>
</form>