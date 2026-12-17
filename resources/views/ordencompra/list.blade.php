<div class="ergo-page-shell ergo-orders"><div class="ergo-page-content">
    <div class="ergo-toolbar">
        <div class="ergo-toolbar-copy"><p class="ergo-kicker">Compras a proveedores</p><h2 class="ergo-page-title">Órdenes de compra</h2><p class="ergo-page-copy">Consulta las compras, sus importes y el avance de cada orden.</p></div>
        <a href="{{ route('ordencompra.create') }}" class="ergo-btn-primary"><i class="fi fi-rr-plus mr-2"></i>Nueva orden</a>
    </div>
    <div class="ergo-toolbar-actions mt-6"><div class="ergo-search">
        <button type="button" class="ergo-search-icon" onclick="buscarOrdenCompra()" aria-label="Buscar"><i class="fi fi-rr-search"></i></button>
        <input wire:model.debounce.300ms="search" class="ergo-search-input" id="buscadorordencompra" placeholder="Proveedor, RUC o número de orden" value="{{ request('search') }}">
        <button type="button" class="ergo-search-clear" data-listing-clear="OrdenCompra" aria-label="Limpiar búsqueda"><i class="fi fi-rr-cross-small"></i></button>
    </div></div>
    @include('ordencompra.list-filters', ['modulo' => 'OrdenCompra'])
    <div class="ergo-table-card mt-6"><div class="ergo-table-scroll" id="tablaOrdenCompra">@include('ordencompra.table-listing')</div><div id="paginacionOrdenCompra" class="px-4 py-4">{{ $orden_compra->links('pagination::tailwind') }}</div></div>
</div></div>
