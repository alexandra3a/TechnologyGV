<form role="form">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="ergo-panel-card">
            <h3 class="ergo-panel-title">Datos del cliente</h3>

            <div class="space-y-5">
                <div>
                    <label for="xclientes_id" class="ergo-field-label">Empresa</label>
                    <select onchange="xcontactosClientes();" id="xclientes_id" name="xclientes_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una empresa..." data-allow-clear="false" title="Seleccione una empresa...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }} - {{ $cliente->ruc_dni }} - {{ $cliente->razon_social }}" @isset($oportunidad->clientes_id) @if($oportunidad->clientes_id==$cliente->id) selected @endif @endisset>{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="xcontactos_id" class="ergo-field-label">Contacto</label>
                    <select id="xcontactos_id" name="xcontactos_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una persona..." data-allow-clear="false" title="Seleccione una persona...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($contactos as $contacto)
                            <option value="{{ $contacto->id }} - {{ $contacto->nombres }} {{ $contacto->apellidos }}" @isset($oportunidad->contactos_id) @if($oportunidad->contactos_id==$contacto->id) selected @endif @endisset>{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="ergo-panel-card">
            <h3 class="ergo-panel-title">Condiciones comerciales</h3>

            <div class="space-y-5">
                <div>
                    <label for="xdescripcion" class="ergo-field-label">Descripcion</label>
                    <input class="ergo-field-input" type="text" id="xdescripcion" name="xdescripcion" value="{{ $oportunidad->descripcion }}" />
                </div>

                <div>
                    <label for="xmonedas_id" class="ergo-field-label">Moneda</label>
                    <select id="xmonedas_id" name="xmonedas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una moneda..." data-allow-clear="false" title="Seleccione una moneda...">
                        <option value="">-SELECCIONAR-</option>
                        @foreach($monedas as $moneda)
                            <option value="{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}" @isset($oportunidad->monedas_id) @if($oportunidad->monedas_id==$moneda->id) selected @endif @endisset>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 mt-6">
        <x-button-form type="button" class="ergo-btn-primary" id="btnActualizarOportunidad">{{ __('Actualizar') }}</x-button-form>
    </div>
</form>
