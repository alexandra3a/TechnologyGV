<div class="grid gap-5 md:grid-cols-2">
    @if(isset($ordencompra))
        <input type="hidden" id="purchase-supplier-id" value="{{ $ordencompra->proveedores_id }}">
        <input type="hidden" id="purchase-currency-id" value="{{ $ordencompra->moneda_id }}">
        <div><label class="ergo-field-label">Proveedor</label><p class="ergo-field-input">{{ $ordencompra->proveedor }}</p><p class="ergo-page-copy">RUC: {{ $ordencompra->ruc }}</p></div>
        <div><label class="ergo-field-label">Moneda</label><p class="ergo-field-input">{{ $ordencompra->Monedas->moneda ?? 'Sin moneda' }}</p></div>
        <div><label class="ergo-field-label" for="purchase-status">Estado de la orden</label><select id="purchase-status" name="estados_id" class="ergo-field-input" required>
            @foreach($estados as $estado)<option value="{{ $estado->id }}" @selected($ordencompra->estados_id == $estado->id)>{{ $estado->estado }}</option>@endforeach
        </select></div>
    @else
        <div><label class="ergo-field-label" for="purchase-supplier">Proveedor</label><select class="select-tailwind ergo-field-input" id="purchase-supplier" name="proveedores_id" required style="width:100%"><option value="">Seleccione un proveedor</option>
            @foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}" data-ruc="{{ $proveedor->ruc_dni }}">{{ $proveedor->razon_social }} — {{ $proveedor->ruc_dni }}</option>@endforeach
        </select><p class="ergo-page-copy" id="purchase-supplier-ruc"></p></div>
        <div><label class="ergo-field-label" for="purchase-currency">Moneda</label><select class="ergo-field-input" id="purchase-currency" name="moneda_id" required><option value="">Seleccione una moneda</option>
            @foreach($monedas as $moneda)<option value="{{ $moneda->id }}">{{ $moneda->moneda }} ({{ $moneda->simbolo }})</option>@endforeach
        </select></div>
    @endif
    <div><label class="ergo-field-label" for="purchase-contact">Contacto del proveedor</label><input id="purchase-contact" name="ejecutivo" list="purchase-contact-options" autocomplete="off" maxlength="250" class="ergo-field-input" value="{{ $ordencompra->ejecutivo ?? '' }}" placeholder="Selecciona o escribe el nombre del contacto"><datalist id="purchase-contact-options"></datalist><p class="ergo-page-copy">Puedes elegir un contacto registrado o escribir otro nombre.</p></div>
    @unless(isset($ordencompra))
        <div><label class="ergo-field-label" for="purchase-bank-account">Cuenta del proveedor en la moneda de compra</label><select id="purchase-bank-account" name="cuenta_bancaria_id" class="ergo-field-input"><option value="">Selecciona proveedor y moneda</option></select><p id="purchase-bank-status" class="ergo-page-copy" role="status"></p></div>
    @endunless
    <div><label class="ergo-field-label" for="purchase-account">Número de cuenta</label><input id="purchase-account" name="numero_cuenta" maxlength="50" class="ergo-field-input" value="{{ $ordencompra->numero_cuenta ?? '' }}" @readonly(!isset($ordencompra))></div>
    <div><label class="ergo-field-label" for="purchase-bank">Banco</label><input id="purchase-bank" name="banco" maxlength="100" class="ergo-field-input" value="{{ $ordencompra->banco ?? '' }}" @readonly(!isset($ordencompra))></div>
    <div><label class="ergo-field-label" for="purchase-cci">CCI</label><input id="purchase-cci" name="cci" inputmode="numeric" pattern="[0-9]{20}" maxlength="20" class="ergo-field-input" value="{{ $ordencompra->cci ?? '' }}" @readonly(!isset($ordencompra))></div>
    <div class="md:col-span-2"><label class="ergo-field-label" for="purchase-comment">Observaciones y seguimiento</label><textarea id="purchase-comment" name="comentario" maxlength="5000" class="ergo-field-input" rows="3">{{ $ordencompra->comentario ?? '' }}</textarea></div>
</div>
