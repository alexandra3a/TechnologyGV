<form role="form">
    @php
        $productoOptions = $productos->map(function ($producto) {
            return [
                'value' => $producto->id,
                'label' => $producto->id.' - '.$producto->numero_parte.' - '.$producto->producto,
            ];
        })->values()->all();
    @endphp

    <div class="space-y-6">
        <div class="ergo-panel-card" id="cargarproductos">
            <div class="grid items-end gap-6 lg:grid-cols-2">
                <div>
                    <input type="text" id="cotizaciones_id" class="hidden">
                    <h3 class="ergo-panel-title">Agregar producto</h3>
                    <livewire:components.searchable-select
                        label="Producto"
                        name="productos_id"
                        :options="$productoOptions"
                        placeholder="Selecciona un producto"
                        search-placeholder="Busca por parte o descripcion"
                    />
                </div>

                <div class="p-5 rounded-2xl" style="background: #f5f8fc; border: 1px solid #dbe5f0;">
                    <p class="text-xs font-semibold uppercase" style="color: #0C5FAB; letter-spacing: 0.18em;">Atajo rapido</p>
                    <p class="mt-2 text-sm text-slate-600">Busca por numero de parte o descripcion y el producto se agregara a la tabla inferior.</p>
                </div>
            </div>
        </div>

        <div class="hidden ergo-panel-card" id="editarcotizacionproductos">
            <input type="text" id="cotizacionesproductos_id" class="hidden">
            <div class="w-full">
                <h3 class="ergo-panel-title">Editar producto de la cotizacion</h3>

                <div class="grid gap-4 md:grid-cols-2">
                    <input type="text" id="cotizaciones_id" class="hidden">

                    <div class="md:col-span-2">
                        <label for="descripcion_producto" class="ergo-field-label">Descripcion</label>
                        <input class="ergo-field-input" type="text" id="descripcion_producto" name="descripcion_producto" />
                    </div>

                    <div class="md:col-span-2">
                        <label for="comentarios" class="ergo-field-label">Comentario</label>
                        <input class="ergo-field-input" type="text" id="comentarios" name="comentarios" />
                    </div>

                    <div>
                        <label for="cantidad" class="ergo-field-label">Cantidad</label>
                        <input class="ergo-field-input" type="number" step="0.00001" id="cantidad" name="cantidad">
                    </div>

                    <div>
                        <label for="costo" class="ergo-field-label">Costo $</label>
                        <input class="ergo-field-input" type="number" step="0.00001" id="costo" name="costo">
                    </div>

                    <div>
                        <label for="margen_ganancia" class="ergo-field-label">Margen %</label>
                        <input class="ergo-field-input" type="number" step="0.00001" id="margen_ganancia" name="margen_ganancia">
                    </div>

                    <div>
                        <label for="disponibilidad" class="ergo-field-label">Stock</label>
                        <input class="ergo-field-input" type="text" id="disponibilidad" name="disponibilidad">
                    </div>

                    <div class="md:col-span-2">
                        <x-button-form class="ergo-btn-primary">Guardar producto</x-button-form>
                    </div>
                </div>
            </div>
        </div>

        <div class="ergo-table-card">
            <div class="ergo-table-header">
                <div>
                    <h3 class="ergo-table-title">Detalle de productos</h3>
                    <p class="ergo-table-copy">Edita cantidades, costos y margenes directamente desde la grilla.</p>
                </div>
            </div>

            <div class="w-full px-3 pb-3">
                <table id="table_id1" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                    <thead class="thead-ergo" style="height: 50px">
                        <tr class="tr-ergo">
                            <th class="px-3 py-3 text-center rounded-l-lg" style="width: 5%">Nro</th>
                            <th class="px-3 py-3 text-center" style="width: 50%">Producto</th>
                            <th class="px-3 py-3 text-center" style="width: 10%">Cant.</th>
                            <th class="px-3 py-3 text-center" style="width: 10%">Costo</th>
                            <th class="px-3 py-3 text-center" style="width: 10%">Margen</th>
                            <th class="px-3 py-3 text-center" style="width: 10%">Precio</th>
                            <th class="px-3 py-3 text-center" style="width: 10%">Importe</th>
                            <th class="px-3 py-3 text-center" style="width: 15%">Opciones</th>
                        </tr>
                    </thead>
                    <tbody class="tbody-ergo" id="listaCotizacionesProductos">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <x-button-form type="button" class="ergo-btn-secondary" id="btnVistaPreviaCotizacion">{{ __('Vista Previa') }}</x-button-form>
        </div>
    </div>
</form>
