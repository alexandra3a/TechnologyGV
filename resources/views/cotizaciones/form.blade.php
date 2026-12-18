<form role="form">
    @php
        $clienteOptions = $clientes->map(function ($cliente) {
            return [
                'value' => $cliente->id,
                'label' => $cliente->id.' - '.$cliente->ruc_dni.' - '.$cliente->razon_social,
            ];
        })->values()->all();
    @endphp

    <div class="ergo-page-shell">
        <div class="ergo-page-content">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <p class="ergo-kicker">Cotizaciones</p>
                    <h2 class="ergo-page-title" id="titleMarca">Nueva cotización</h2>
                    <p class="ergo-page-copy">
                        Registra la informacion comercial en un formato mas limpio y rápido. La busqueda de empresa ya queda integrada para reducir pasos.
                    </p>
                </div>
                <div class="ergo-summary-card">
                    <span class="ergo-summary-label">Estado inicial</span>
                    <div class="ergo-summary-value">Lista para cotizar</div>
                    <p class="ergo-summary-copy">Completa cliente, condiciones comerciales y luego agrega productos desde el selector con búsqueda.</p>
                </div>
            </div>

            <input type="text" id="cotizacionesproductos_id" class="hidden">

            <div class="grid gap-6 mt-8 lg:grid-cols-2">
                <div class="ergo-panel-card">
                    <h3 class="ergo-panel-title">Datos del cliente</h3>

                    <div class="space-y-5">
                        <div>
                            <label for="clientes_id_search" class="ergo-field-label">Empresa</label>
                            <div class="flex items-center gap-2">
                            <div class="flex-1 min-w-0">
                                <livewire:components.searchable-select
                                    :key="'cotizacion-cliente-selector'"
                                    label=""
                                    name="clientes_id"
                                    :options="$clienteOptions"
                                    placeholder="Selecciona una empresa"
                                    search-placeholder="Busca por RUC o razon social"
                                />
                            </div>
                            <button type="button" class="ergo-icon-btn js-open-register-modal" data-register-type="cliente" title="Registrar cliente" aria-label="Registrar cliente">
                                <i class="fi fi-rr-plus"></i>
                            </button>
                            </div>
                        </div>

                        <div>
                            <label for="contactos_id" class="ergo-field-label">Contacto</label>
                            <div class="flex items-center gap-2">
                            <div class="flex-1 min-w-0">
                            <select id="contactos_id" name="contactos_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una persona..." data-allow-clear="false" title="Seleccione una persona...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($contactos as $contacto)
                                    <option value="{{ $contacto->id }}">{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                @endforeach
                            </select>
                            </div>
                            <button type="button" class="ergo-icon-btn js-open-register-modal" data-register-type="contacto" title="Registrar contacto" aria-label="Registrar contacto">
                                <i class="fi fi-rr-plus"></i>
                            </button>
                            </div>
                        </div>

                        <div>
                            <label for="formas_pago_id" class="ergo-field-label">Forma de pago</label>
                            <select id="formas_pago_id" name="formas_pago_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una forma de pago..." data-allow-clear="false" title="Seleccione una forma de pago...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($formaspago as $formapago)
                                    <option value="{{ $formapago->id }}">{{ $formapago->id }} - {{ $formapago->forma_pago }} ({{ $formapago->abreviatura }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="ergo-panel-card">
                    <h3 class="ergo-panel-title">Condiciones comerciales</h3>

                    <div class="space-y-5">
                        <div>
                            <label for="descripcion" class="ergo-field-label">Descripcion</label>
                            <input class="ergo-field-input" type="text" id="descripcion" name="descripcion" @isset($oportunidad->descripcion) value="{{ $oportunidad->descripcion }}" @endisset />
                        </div>

                        <div>
                            <label for="monedas_id" class="ergo-field-label">Moneda</label>
                            <select id="monedas_id" name="monedas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una moneda..." data-allow-clear="false" title="Seleccione una moneda...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($monedas as $moneda)
                                    <option value="{{ $moneda->id }}">{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="ejecutiva_ventas_id" class="ergo-field-label">Ejecutiva de ventas</label>
                            <select id="ejecutiva_ventas_id" name="ejecutiva_ventas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una ejecutiva de ventas..." data-allow-clear="false" title="Seleccione una ejecutiva de ventas...">
                                <option value="">-SELECCIONAR-</option>
                                @foreach($ejecutivas as $ejecutiva)
                                    <option value="{{ $ejecutiva->id }}">{{ $ejecutiva->id }}-{{ $ejecutiva->name }}-{{ $ejecutiva->id }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 mt-8">
                <x-button-form type="button" class="ergo-btn-primary" id="btnGuardarCotizacion">{{ __('Guardar') }}</x-button-form>
                <x-button-form type="button" class="ergo-btn-secondary" id="btnVolverListadoCotizacion">Volver al listado</x-button-form>
            </div>
        </div>
    </div>
</form>
