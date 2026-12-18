@php
    $clienteOptions = $clientes->map(function ($cliente) {
        return [
            'value' => $cliente->id,
            'label' => $cliente->id.' - '.$cliente->ruc_dni.' - '.$cliente->razon_social,
        ];
    })->values()->all();

@endphp


    <script>window.COTIZACION_PROVEEDORES = @json($proveedoresCotizacion);</script>
    <div class="w-full p-4 lg:p-10">
        <div class="ergo-page-shell">
            <div class="ergo-page-content">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <p class="ergo-kicker">Cotizaciones</p>
                        <h2 class="ergo-page-title" id="titleMarca">
                            @if($isQuotationCopy ?? false) Nueva cotización @else Cotización Nro @isset($oportunidad->id) {{ $oportunidad->id }} @endisset @endif
                        </h2>
                        <p class="ergo-page-copy">
                            Administra cliente, condiciones y productos desde una vista mas clara, con foco en lectura rápida y edición directa.
                        </p>
                    </div>

                    <div class="ergo-summary-card">
                        <span class="ergo-summary-label">Resumen</span>
                        <div class="ergo-summary-value">Operación activa</div>
                        <p class="ergo-summary-copy">Agrega productos con el buscador, ajusta precios desde la grilla y luego guarda o envia la cotización.</p>
                        <div class="ergo-toolbar-actions mt-4">
                            <a href="{{ route('cotizaciones') }}" class="ergo-btn-secondary">Volver al listado</a>
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 mt-8 lg:grid-cols-2">
                    <div class="ergo-panel-card">
                        <input class="hidden" type="text" id="cotizaciones_id" name="cotizaciones_id" value="{{ $cotizacion->id }}">
                        <input type="hidden" id="preview_oportunidad_id" value="{{ $oportunidad->id }}">
                        <input type="hidden" id="preview_cotizacion_id" value="{{ $cotizacion->id }}">
                        <h3 class="ergo-panel-title">Datos del cliente</h3>

                        <div class="space-y-5">
                            <div>
                                <label for="clientes_id_search" class="ergo-field-label">Empresa</label>
                                <div class="flex items-center gap-2">
                                    <div class="flex-1">
                                        <livewire:components.searchable-select
                                            label=""
                                            name="clientes_id"
                                            :options="$clienteOptions"
                                            :selected="$oportunidad->clientes_id"
                                            placeholder="Selecciona una empresa"
                                            search-placeholder="Busca por RUC o razon social"
                                        />
                                    </div>
                                    <button type="button" class="ergo-icon-btn js-open-register-modal" data-register-type="cliente" data-title="Registrar cliente" data-url="{{ route('clientes') }}" title="Registrar cliente">
                                        <i class="fi fi-rr-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="contactos_id" class="ergo-field-label">Contacto</label>
                                <div class="flex items-center gap-2">
                                    <div class="flex-1">
                                    <select id="contactos_id" name="contactos_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una persona..." data-allow-clear="false" title="Seleccione una persona...">
                                        <option value="">-SELECCIONAR-</option>
                                        @foreach($contactos as $contacto)
                                            <option value="{{ $contacto->id }}" @isset($oportunidad->contactos_id) @if($oportunidad->contactos_id == $contacto->id) selected @endif @endisset>{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                    <button type="button" class="ergo-icon-btn js-open-register-modal" data-register-type="contacto" data-title="Registrar contacto" data-url="{{ route('personas') }}" title="Registrar contacto">
                                        <i class="fi fi-rr-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="formas_pago_id" class="ergo-field-label">Forma de pago</label>
                                <select id="formas_pago_id" name="formas_pago_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una forma de pago..." data-allow-clear="false" title="Seleccione una forma de pago...">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($formaspago as $formapago)
                                        <option value="{{ $formapago->id }}" @isset($oportunidad->formas_pago_id) @if($oportunidad->formas_pago_id == $formapago->id) selected @endif @endisset>{{ $formapago->id }} - {{ $formapago->forma_pago }} ({{ $formapago->abreviatura }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="productos_id_search" class="ergo-field-label">Producto</label>
                                <div class="flex items-center gap-2">
                                    <div class="flex-1">
                                        <livewire:components.product-select
                                            label=""
                                            name="productos_id"
                                            placeholder="Selecciona un producto para agregar"
                                            search-placeholder="Busca por parte o descripcion"
                                        />
                                    </div>
                                    <button type="button" class="ergo-icon-btn js-open-register-modal" data-register-type="producto" data-title="Registrar producto" data-url="{{ route('productos') }}" title="Registrar producto">
                                        <i class="fi fi-rr-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ergo-panel-card">
                        <h3 class="ergo-panel-title">Condiciones comerciales</h3>

                        <div class="space-y-5">
                            <div>
                                <label for="descripcion" class="ergo-field-label">Descripción</label>
                                <input class="ergo-field-input" type="text" id="descripcion" name="descripcion" @isset($oportunidad->descripcion) value="{{ $oportunidad->descripcion }}" @endisset />
                            </div>

                            <div>
                                <label for="monedas_id" class="ergo-field-label">Moneda</label>
                                <select id="monedas_id" name="monedas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una moneda..." data-allow-clear="false" title="Seleccione una moneda...">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($monedas as $moneda)
                                        <option value="{{ $moneda->id }}" @isset($oportunidad->monedas_id) @if($oportunidad->monedas_id == $moneda->id) selected @endif @endisset>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="estados_id" class="ergo-field-label">Estado</label>
                                <select id="estados_id" name="estados_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione un estado..." data-allow-clear="false" title="Seleccione un estado...">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" @isset($oportunidad->estados_id) @if($oportunidad->estados_id == $estado->id) selected @endif @endisset>{{ $estado->id }}-{{ $estado->estado }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="ejecutiva_ventas_id" class="ergo-field-label">Ejecutiva de ventas</label>
                                <select id="ejecutiva_ventas_id" name="ejecutiva_ventas_id" class="select-tailwind ergo-field-select" style="width: 100%" data-placeholder="Seleccione una ejecutiva de ventas..." data-allow-clear="false" title="Seleccione una ejecutiva de ventas...">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($ejecutivas as $ejecutiva)
                                        <option value="{{ $ejecutiva->id }}" @isset($oportunidad->ejecutiva_ventas_id) @if($oportunidad->ejecutiva_ventas_id == $ejecutiva->id) selected @endif @endisset>{{ $ejecutiva->id }}-{{ $ejecutiva->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 ergo-table-card">
                    <div class="ergo-table-header">
                        <div>
                            <h3 class="ergo-table-title">Detalle de productos</h3>
                            <p class="ergo-table-copy">Actualiza descripcion, stock, precio y margen directamente desde la tabla.</p>
                        </div>
                    </div>

                    <div class="w-full px-3 pb-3">
                        <table id="table_id1" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                            <thead class="thead-ergo" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-center rounded-l-lg" style="width: 5%">Nro</th>
                                    <th class="px-3 py-3 text-center" style="width: 50%">Producto</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Stock</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Cant.</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Costo</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Margen</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Precio</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Importe</th>
                                    <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaCotizacionesProductos">
                                @php
                                    $i = 1;
                                @endphp
                                @isset($cotizacionproductos)
                                    @foreach($cotizacionproductos as $cotprod)
                                        <tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto{{ $cotprod->id }}" data-product-id="{{ $cotprod->productos_id }}" data-comment="{{ $cotprod->comentario }}">
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-field-input ergo-disabled" id="descripcion{{ $cotprod->id }}" value="{{ $cotprod->descripcion_producto }}" onchange="actualizarCotizacionProducto({{ $cotprod->id }})"/></p>
                                                <label class="ergo-field-label" for="proveedorcotizado{{ $cotprod->id }}">Proveedor cotizado</label>
                                                <select id="proveedorcotizado{{ $cotprod->id }}" class="ergo-field-input" onchange="actualizarCotizacionProducto({{ $cotprod->id }})">
                                                    <option value="">Sin proveedor registrado</option>
                                                    @foreach($proveedoresCotizacion as $proveedor)<option value="{{ $proveedor->id }}" @selected($cotprod->proveedores_id == $proveedor->id)>{{ $proveedor->razon_social }}</option>@endforeach
                                                </select>
                                            </td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-field-input" id="stock{{ $cotprod->id }}" value="{{ $cotprod->stock }}" onchange="actualizarCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="cantidad{{ $cotprod->id }}" value="{{ $cotprod->cantidad }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="costo{{ $cotprod->id }}" value="{{ $cotprod->costo }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="margen{{ $cotprod->id }}" value="{{ $cotprod->margen_ganancia }}" onchange="calcularPrecioCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.01" class="w-full ergo-field-input" id="precio{{ $cotprod->id }}" value="{{ $cotprod->precio }}" onchange="calcularMargenCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.01" class="w-full ergo-field-input" id="importe{{ $cotprod->id }}" value="{{ $cotprod->importe_subtotal }}" onchange="calcularImporteCotizacionProducto({{ $cotprod->id }})"/></p></td>
                                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">
                                                <div class="ergo-action-group">
                                                    <button class="ergo-icon-btn" onclick="actualizarCotizacionProducto({{ $cotprod->id }});" title="Guardar cambios" type="button"><i class="fi fi-rr-disk"></i></button>
                                                    <button class="ergo-icon-btn" onclick="comentarCotizacionProducto({{ $cotprod->id }});" title="Agregar comentario" type="button"><i class="fi fi-rr-comment-alt"></i></button>
                                                    <button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto({{ $cotprod->id }});" title="Eliminar producto" type="button"><i class="fi fi-rr-trash"></i></button>
                                                </div>
                                            </td>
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

                <div class="flex flex-wrap gap-3 mt-8">
                    <x-button-form type="button" class="ergo-btn-primary" id="btnActualizarCotizacion">{{ __('Guardar') }}</x-button-form>
                    @if($isQuotationCopy ?? false)
                    <x-button-form type="button" class="ergo-btn-secondary" id="btnCancelarCopiaCotizacion">{{ __('Cancelar') }}</x-button-form>
                    @else
                    <x-button-form type="button" class="ergo-btn-secondary" id="btnVistaPreviaCotizacion">{{ __('Vista Previa') }}</x-button-form>
                    <x-button-form type="button" class="ergo-btn-ghost" id="btnEnviarCotizacion">{{ __('Enviar') }}</x-button-form>
                    <x-button-form type="button" class="ergo-btn-ghost" id="btnOrdenVenta">{{ __('Orden Venta') }}</x-button-form>
                    @endif
                </div>
            </div>
        </div>
    </div>

