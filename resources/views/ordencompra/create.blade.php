<x-app-layout>
    <div class="w-full p-4 lg:p-10 ergo-orders"><div class="ergo-page-shell"><div class="ergo-page-content">
        <div class="ergo-toolbar"><div><p class="ergo-kicker">Compras a proveedores</p><h2 class="ergo-page-title">Nueva orden de compra</h2><p class="ergo-page-copy">Selecciona el proveedor y define las cantidades y costos de los productos elegidos.</p></div><a class="ergo-btn-secondary" href="{{ route('productoscomprarproveedores') }}">Volver al listado</a></div>
        <form id="purchaseOrderForm" action="{{ route('storeordencompra') }}" method="POST" class="mt-6" data-mode="create">
            <script type="application/json" id="purchase-initial-selection">{!! json_encode($seleccionInicial, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
            @csrf
            <div id="purchase-errors" class="ergo-panel-card mb-4 hidden" role="alert" tabindex="-1"></div>
            <div class="ergo-panel-card">@include('ordencompra.form-fields')</div>
            @if($seleccionInicial->isEmpty())
            <div class="ergo-table-card mt-6"><div class="ergo-table-header"><div><h3 class="ergo-table-title">Productos pendientes de compra</h3><p class="ergo-table-copy">Puedes comprar una parte del saldo. Las cantidades restantes seguirán disponibles para otra orden.</p></div><div class="ergo-search mt-4"><input class="ergo-search-input" id="purchase-pending-search" placeholder="Producto, número de parte u orden de venta" aria-label="Buscar productos pendientes"></div></div>
                <div class="ergo-table-scroll" id="purchase-pending-table">@include('ordencompra.pending-products')</div>
                <div id="purchase-pending-pagination" class="px-4 py-4">{{ $pendientes->links('pagination::tailwind') }}</div>
            </div>
            @endif
            <div class="ergo-table-card mt-6"><div class="ergo-table-header"><h3 class="ergo-table-title">Productos de esta orden</h3><p class="ergo-table-copy">Ingresa los costos en la moneda de compra elegida. La moneda cotizada es una referencia; no se realiza conversión automática.</p></div>
                <div class="ergo-table-scroll"><table class="w-full table-ergo ergo-table-modern"><thead class="thead-ergo"><tr><th class="ergo-table-cell">Producto</th><th class="ergo-table-cell">Cantidad</th><th class="ergo-table-cell">Costo unitario</th><th class="ergo-table-cell">Subtotal</th><th class="ergo-table-cell">Acción</th></tr></thead><tbody id="purchase-selected" class="tbody-ergo"><tr class="js-empty"><td colspan="5" class="ergo-empty-state">Agrega al menos un producto pendiente.</td></tr></tbody></table></div>
            </div>
            @include('ordencompra.totals')
            <div class="ergo-toolbar-actions mt-6"><a href="{{ route('productoscomprarproveedores') }}" class="ergo-btn-secondary">Cancelar</a><x-button-form type="submit" class="ergo-btn-primary" id="btnGuardarOrdenCompra">Guardar orden</x-button-form></div>
        </form>
    </div></div></div>
</x-app-layout>
