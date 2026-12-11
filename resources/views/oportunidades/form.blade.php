<form role="form">
    <div class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <p class="ergo-kicker">Oportunidades</p>
                    <h2 class="ergo-page-title" id="titleMarca">Nueva oportunidad</h2>
                    <p class="ergo-page-copy">Registra la empresa, contacto y condiciones iniciales desde una interfaz mas limpia y consistente.</p>
                </div>

                <div class="ergo-summary-card">
                    <span class="ergo-summary-label">Base comercial</span>
                    <div class="ergo-summary-value">Prospecto activo</div>
                    <p class="ergo-summary-copy">Completa los datos principales para dejar lista la oportunidad y continuar luego con archivos o cotizaciones.</p>
                </div>
            </div>

            <div class="grid gap-6 mt-8 lg:grid-cols-2">
                <div class="ergo-panel-card">
                    <h3 class="ergo-panel-title">Datos del cliente</h3>

                    <div class="space-y-5">
                        <div>
                            <label for="clientes_id" class="ergo-field-label">Empresa</label>
                            <select onchange="contactosClientes();" id="clientes_id" name="clientes_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una empresa..." data-allow-clear="false" title="Seleccione una empresa...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }} - {{ $cliente->ruc_dni }} - {{ $cliente->razon_social }}">{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="contactos_id" class="ergo-field-label">Contacto</label>
                            <select id="contactos_id" name="contactos_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una persona..." data-allow-clear="false" title="Seleccione una persona...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($contactos as $contacto)
                                    <option value="{{ $contacto->id }} - {{ $contacto->nombres }} {{ $contacto->apellidos }}">{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="ergo-panel-card">
                    <h3 class="ergo-panel-title">Condiciones iniciales</h3>

                    <div class="space-y-5">
                        <div>
                            <label for="descripcion" class="ergo-field-label">Descripcion</label>
                            <input class="ergo-field-input" type="text" id="descripcion" name="descripcion" />
                        </div>

                        <div>
                            <label for="monedas_id" class="ergo-field-label">Moneda</label>
                            <select id="monedas_id" name="monedas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una moneda..." data-allow-clear="false" title="Seleccione una moneda...">
                                <option value="">-SELECCIONAR-</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 mt-8" id="oportunidadnueva">
                <x-button-form type="button" class="ergo-btn-ghost" id="btnCancelarOportunidad">{{ __('Cancelar') }}</x-button-form>
                <x-button-form type="button" class="ergo-btn-primary" id="btnGuardarOportunidad">{{ __('Guardar') }}</x-button-form>
            </div>

            <div class="hidden flex-wrap gap-3 mt-8" id="oportunidadcreada">
                <x-button-form type="button" class="ergo-btn-ghost" id="btnCancelarOportunidad">{{ __('Cancelar') }}</x-button-form>
                <x-button-form type="button" class="ergo-btn-primary" id="btnGuardarOportunidad">{{ __('Guardar') }}</x-button-form>
            </div>
        </div>
    </div>
</form>
