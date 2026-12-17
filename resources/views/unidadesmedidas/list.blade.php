<div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4">
    <div class="items-center content-center flex-none px-4 py-3 bg-white border rounded-l-lg sm:flex sm:px-6">
        <div class="block mt-3 rounded-md sm:mt-1 sm:mr-6">
            <button class="" onclick="nuevaUnidadMedida();"><i class="fi fi-rr-plus"></i></button>
        </div>
        <div class="block w-full mt-3 rounded-md sm:mt-1 sm:ml-6">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleUnidadMedida">
                UNIDADES DE MEDIDAS
            </h2>
        </div>
        <div class="relative w-full mt-3 rounded-md shadow-sm sm:mt-1">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <span class="text-gray-500 sm:text-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
            </div>
            <input wire:model.debounce.300ms="search" id="buscadorunidadesmedidas"  type="text" class="block w-full pl-10 pr-10 border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="{{ __('Search') }}...">
            <div class="absolute inset-y-0 right-0 flex items-center mx-2 text-gray-300 hover:text-gray-500 hover:cursor-pointer">
                <svg class="w-6 h-6" data-listing-clear="UnidadesMedidas" role="button" tabindex="0" aria-label="Limpiar búsqueda" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>
    <div class="inline-block w-full">
        <div class="w-full">
            <div id="tablaUnidadesMedidas">@include('unidadesmedidas.table-listing')</div>
<div id="paginacionUnidadesMedidas" class="px-4 py-4">{{ $unidadesmedidas->links('pagination::tailwind') }}</div>
        </div>
    </div>
</div>
