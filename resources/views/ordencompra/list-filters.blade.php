<div class="js-order-filters grid gap-4 mt-6 md:grid-cols-4" data-module="{{ $modulo }}">
    <div><label class="ergo-field-label" for="filtroestado{{ $modulo }}">Estado</label><select class="ergo-field-input" id="filtroestado{{ $modulo }}"><option value="">Todos los estados</option>
        @foreach($estados as $estado)<option value="{{ $estado->id }}" @selected(request('estado') == $estado->id)>{{ $estado->estado }}</option>@endforeach
    </select></div>
    @if($modulo === 'OrdenCompra')
    <div><label class="ergo-field-label" for="filtroproveedor_id{{ $modulo }}">Proveedor</label><select class="ergo-field-input" id="filtroproveedor_id{{ $modulo }}"><option value="">Todos los proveedores</option>
        @foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}" @selected(request('proveedor_id') == $proveedor->id)>{{ $proveedor->razon_social }}</option>@endforeach
    </select></div>
    @endif
    <div><label class="ergo-field-label" for="filtrodesde{{ $modulo }}">Desde</label><input type="date" id="filtrodesde{{ $modulo }}" class="ergo-field-input" value="{{ request('desde') }}"></div>
    <div><label class="ergo-field-label" for="filtrohasta{{ $modulo }}">Hasta</label><input type="date" id="filtrohasta{{ $modulo }}" class="ergo-field-input" value="{{ request('hasta') }}"></div>
</div>
