<div class="grid gap-5 md:grid-cols-2">
    @if(isset($ordencompra))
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
    <div><label class="ergo-field-label" for="purchase-contact">Contacto del proveedor</label><input id="purchase-contact" name="ejecutivo" maxlength="250" class="ergo-field-input" value="{{ $ordencompra->ejecutivo ?? '' }}"></div>
    <div><label class="ergo-field-label" for="purchase-account">Cuenta bancaria</label><input id="purchase-account" name="numero_cuenta" maxlength="50" class="ergo-field-input" value="{{ $ordencompra->numero_cuenta ?? '' }}"></div>
    <div class="md:col-span-2"><label class="ergo-field-label" for="purchase-comment">Observaciones y seguimiento</label><textarea id="purchase-comment" name="comentario" maxlength="5000" class="ergo-field-input" rows="3">{{ $ordencompra->comentario ?? '' }}</textarea></div>
</div>
