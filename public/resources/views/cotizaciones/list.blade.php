
    <div class="hidden w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="nuevacotizacion" style="height: 550px">
        @include('cotizaciones.form')
    </div>
    <div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="cotizaciones">
        <div class="items-center content-center flex-none px-4 py-3 bg-white border rounded-l-lg sm:flex sm:px-6">
            <div class="block mt-3 rounded-md sm:mt-1 sm:mr-6">
                <button class="" id="btnNuevaCotizacion"><i class="fi fi-rr-plus"></i></button>
            </div>
            <div class="block w-full mt-3 rounded-md sm:mt-1 sm:ml-6">
                <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                    COTIZACIONES
                </h2>
            </div>
            <div class="relative w-full mt-3 rounded-md shadow-sm sm:mt-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
                <input wire:model.lazy='search'  type="text" class="block w-full pl-10 pr-10 border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="{{ __('Search') }}...">
                <div class="absolute inset-y-0 right-0 flex items-center mx-2 text-gray-300 hover:text-gray-500 hover:cursor-pointer">
                    <svg class="w-6 h-6" wire:click="clear" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
        <div class="inline-block w-full overflow-auto">
            <div class="w-full">
                <table id="table_id0" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                        <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                            <tr class="tr-ergo">
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 30%">Empresa</th>
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Descripción</th>
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Fecha y hora de solicitud</th>
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Estado</th>
                                <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Opciones</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-ergo" id="listaCotizaciones">
                            @php
                                $i=0;
                            @endphp
                            @foreach ($oportunidades as $o)
                            @php
                                $i++;
                            @endphp
                            <tr class="ergo-border-top-width tr-ergo" id="oportunidad-{{ $o->id }}">
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->razon_social }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->descripcion }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->created_at }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->estado }}</p></td>
                                <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">
                                    <button class="mr-4" onclick="abrirCotizacion({{ $o->id  }});"><i class="fi fi-rr-eye"></i></button> 
                                    {{-- <buttonclass="ml-4mr-4"onclick="actualizarOportunidad($o->id );"><i class="fi fi-rr-pencil"></i></button>--}} 
                                    <button class="ml-4" onclick="eliminarOportunidad({{ $o->id }});"><i class="fi fi-rr-trash"></i></button> 
                                    <button class="ml-4" onclick="copiarOportunidad({{ $o->id }});"><i class="fi fi-rr-duplicate"></i></button>
                                </p></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
