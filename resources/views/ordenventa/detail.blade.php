<x-app-layout>
    <div class="w-full p-4 lg:p-10 ergo-orders">
        <div class="ergo-page-shell">
            <div class="ergo-page-content">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <p class="ergo-kicker">Órdenes de venta</p>
                        <h2 class="ergo-page-title" id="titleMarca">Orden de venta N° {{ $orden_venta->id }}</h2>
                        <p class="ergo-page-copy">Orden de compra del cliente N° {{ $orden_venta->numero_orden_compra ?: 'Sin número registrado' }}</p>
                    </div>
                    <div class="ergo-summary-card">
                        <span class="ergo-summary-label">Estado de la orden</span>
                        <div class="ergo-summary-value">{{ $orden_venta->Estados->estado ?? 'Sin estado' }}</div>
                        <div class="ergo-toolbar-actions mt-4">
                            <a href="{{ route('ordenventa') }}" class="ergo-btn-secondary">Volver al listado</a>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="orden_venta_id" name="orden_venta_id" value="{{ $orden_venta->id }}">

                <div class="grid gap-6 mt-8 lg:grid-cols-2">
                    <div class="ergo-panel-card">
                        <h3 class="ergo-panel-title">Datos del cliente</h3>
                        <div class="space-y-5">
                            <div>
                                <label for="clientes_id" class="ergo-field-label">Empresa</label>
                                <select onchange="contactosClientes();" id="clientes_id" name="clientes_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione una empresa..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" @selected($oportunidad->clientes_id == $cliente->id)>{{ $cliente->id }}-{{ $cliente->ruc_dni }}-{{ $cliente->razon_social }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="contactos_id" class="ergo-field-label">Contacto</label>
                                <select id="contactos_id" name="contactos_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione un contacto..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($contactos as $contacto)
                                        <option value="{{ $contacto->id }}" @selected($oportunidad->contactos_id == $contacto->id)>{{ $contacto->id }}-{{ $contacto->nombres }} {{ $contacto->apellidos }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="formas_pago_id" class="ergo-field-label">Forma de pago</label>
                                <select id="formas_pago_id" name="formas_pago_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione una forma de pago..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($formaspago as $formapago)
                                        <option value="{{ $formapago->id }}" @selected($oportunidad->formas_pago_id == $formapago->id)>{{ $formapago->id }} - {{ $formapago->forma_pago }} ({{ $formapago->abreviatura }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="productos_id" class="ergo-field-label">Producto</label>
                                <select onchange="agregarCotizacionProducto();" id="productos_id" name="productos_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione un producto..." data-allow-clear="false">
                                    <option value="0">-SELECCIONAR-</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}">{{ $producto->id }}-{{ $producto->numero_parte }}-{{ $producto->producto }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="ergo-panel-card">
                        <h3 class="ergo-panel-title">Condiciones comerciales</h3>
                        <div class="space-y-5">
                            <div>
                                <label for="descripcion" class="ergo-field-label">Descripción</label>
                                <input type="text" class="ergo-field-input" id="descripcion" name="descripcion" value="{{ $oportunidad->descripcion }}">
                            </div>
                            <div>
                                <label for="monedas_id" class="ergo-field-label">Moneda</label>
                                <select id="monedas_id" name="monedas_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione una moneda..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($monedas as $moneda)
                                        <option value="{{ $moneda->id }}" @selected($oportunidad->monedas_id == $moneda->id)>{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="estados_id" class="ergo-field-label">Estado</label>
                                <select id="estados_id" name="estados_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione un estado..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" @selected($orden_venta->estados_id == $estado->id)>{{ $estado->id }}-{{ $estado->estado }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="ejecutiva_ventas_id" class="ergo-field-label">Ejecutiva de ventas</label>
                                <select id="ejecutiva_ventas_id" name="ejecutiva_ventas_id" class="select-tailwind ergo-field-select" style="width:100%" data-placeholder="Seleccione una ejecutiva de ventas..." data-allow-clear="false">
                                    <option value="">-SELECCIONAR-</option>
                                    @foreach($ejecutivas as $ejecutiva)
                                        <option value="{{ $ejecutiva->id }}" @selected($oportunidad->ejecutiva_ventas_id == $ejecutiva->id)>{{ $ejecutiva->id }}-{{ $ejecutiva->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 ergo-table-card">
                    <div class="ergo-table-header"><div><h3 class="ergo-table-title">Detalle de productos</h3></div></div>
                    <div class="ergo-table-scroll">
                        <table id="table_id1" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern ergo-sale-products">
                            <thead class="thead-ergo">
                                <tr class="tr-ergo">
                                    <th class="ergo-table-cell" style="width:4%" scope="col">Nro</th>
                                    <th class="ergo-table-cell" style="width:36%" scope="col">Producto</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Stock</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Cant.</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Costo</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Margen</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Precio</th>
                                    <th class="ergo-table-cell" style="width:10%" scope="col">Importe</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaCotizacionesProductos">
                                @forelse($cotizacionproductos as $cotprod)
                                    <tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto{{ $cotprod->id }}">
                                        <td class="ergo-table-cell text-center">{{ $loop->iteration }}</td>
                                        <td class="ergo-table-cell"><input type="text" class="ergo-field-input ergo-disabled" id="descripcion{{ $cotprod->id }}" value="{{ $cotprod->descripcion_producto }}" readonly aria-label="Descripción del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="text" class="ergo-field-input" id="stock{{ $cotprod->id }}" value="{{ $cotprod->stock }}" aria-label="Stock del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input" id="cantidad{{ $cotprod->id }}" value="{{ $cotprod->cantidad }}" aria-label="Cantidad del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input" id="costo{{ $cotprod->id }}" value="{{ $cotprod->costo }}" aria-label="Costo del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input" id="margen{{ $cotprod->id }}" value="{{ $cotprod->margen_ganancia }}" aria-label="Margen del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input" id="precio{{ $cotprod->id }}" value="{{ $cotprod->precio }}" aria-label="Precio del producto {{ $loop->iteration }}"></td>
                                        <td class="ergo-table-cell"><input type="number" class="ergo-field-input" id="importe{{ $cotprod->id }}" value="{{ $cotprod->importe_subtotal }}" aria-label="Importe del producto {{ $loop->iteration }}"></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="ergo-empty-state">Esta orden no tiene productos registrados.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="ergo-toolbar-actions ergo-order-actions mt-6">
                    <x-button-form type="button" class="ergo-btn-primary" id="btnActualizarOrdenVenta">Guardar</x-button-form>
                    <x-button-form type="button" class="ergo-btn-secondary" id="btnVistaPreviaOrdenVenta">Vista previa</x-button-form>
                    @if(!empty($orden_venta->archivo_orden_compra))
                        <a class="ergo-btn-secondary" href="{{ url('/public/'.$orden_venta->archivo_orden_compra) }}" target="_blank" rel="noopener">Orden de compra del cliente</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
