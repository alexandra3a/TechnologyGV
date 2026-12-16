<form role="form" method="POST" action="/storeOrdenVenta" id="storeOrdenVenta" name="storeOrdenVenta" class="storeOrdenVenta" enctype="multipart/form-data">
    @csrf
    <input class="hidden" id="cotizaciones_id" name="cotizaciones_id" type="number" @isset($cotizacion_id) value="{{ $cotizacion_id }}" @endisset />

    <div class="ergo-panel-card">
        <h3 class="ergo-panel-title">Registrar orden de venta</h3>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="ergo-field-label" for="numero_orden_compra">Numero OC</label>
                <input class="ergo-field-input" id="numero_orden_compra" name="numero_orden_compra" type="text" maxlength="100" required placeholder="XXXX-XXX-XX-X" />
                <p class="mt-2 text-xs text-slate-500">Ingresa el numero de orden de compra del cliente.</p>
            </div>

            <div>
                <label class="ergo-field-label" for="archivo_orden_compra">Archivo OC</label>
                <input class="ergo-field-input" id="archivo_orden_compra" name="archivo_orden_compra" type="file" required accept=".pdf,.jpg,.jpeg,.png" />
                <p class="mt-2 text-xs text-slate-500">OC del cliente en PDF o imagen, hasta 10 MB. Al registrarla se aprueba la cotización y sus productos pasan a compras pendientes.</p>
            </div>

            <div class="md:col-span-2">
                <label class="ergo-field-label" for="direccion_entrega">Direccion de entrega</label>
                <input class="ergo-field-input" id="direccion_entrega" name="direccion_entrega" type="text" placeholder="AV., JR., CALLE..." />
            </div>
        </div>
    </div>
</form>
