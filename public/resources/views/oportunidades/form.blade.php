<form role="form">
    <div class="flex justify-between">
        <div class="w-1/2 mr-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="clientes_id" class="block mb-1 text-sm font-medium text-gray-700">Empresa</label>
                    <select onchange="contactosClientes();" id="clientes_id" name="clientes_id"  class="" style="width: 100%" data-placeholder="Seleccione una empresa..."   data-allow-clear="false" title="Seleccione una empresa...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }} - {{ $cliente->ruc_dni }} - {{ $cliente->razon_social }}" >{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="contactos_id" class="block mb-1 text-sm font-medium text-gray-700">Contacto</label>
                    <select id="contactos_id" name="contactos_id" class="" style="width: 100%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($contactos as $contacto)
                            <option value="{{ $contacto->id }} - {{ $contacto->nombres }} {{ $contacto->apellidos }}" >{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                        @endforeach
                    </select>
                </div>                 
            </div>
        </div>
        <div  class="w-1/2 ml-4">
            <div class="grid grid-cols-1">
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripcion</label>
                    <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="descripcion" name="descripcion"  />
                </div>                    
                <div class="col-span-6 mt-3 sm:col-span-4">
                    <label for="monedas_id" class="block mb-1 text-sm font-medium text-gray-700">Moneda</label>
                    <select id="monedas_id" name="monedas_id" class="" style="width: 50%" data-placeholder="Seleccione una persona..."   data-allow-clear="false" title="Seleccione una persona...">
                    </select>
                </div>                   
            </div>
        </div>
    </div>
    <div class="flex justify-end mt-4" id="oportunidadnueva">
        <x-button-form type="button" class="mr-2 text-gray-700 border-gray-700 hover:text-white hover:bg-gray-600 hover:shadow-outer focus:ring-gray-500" id="btnCancelarOportunidad">{{ __('Cancelar') }}</x-button-form>
        <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnGuardarOportunidad">{{ __('Guardar') }}</x-button-form>
    </div>
    <div class="hidden flex justify-end mt-4 hidden" id="oportunidadcreada">
        <x-button-form type="button" class="mr-2 text-gray-700 border-gray-700 hover:text-white hover:bg-gray-600 hover:shadow-outer focus:ring-gray-500" id="btnCancelarOportunidad">{{ __('Cancelar') }}</x-button-form>
        <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnGuardarOportunidad">{{ __('Guardar') }}</x-button-form>
    </div>
</form>