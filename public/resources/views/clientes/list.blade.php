<div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4">
    <div class="items-center content-center flex-none px-4 py-3 bg-white border rounded-l-lg sm:flex sm:px-6">
        <div class="block mt-3 rounded-md sm:mt-1 sm:mr-6">
            <button class="" onclick="nuevoCliente();"><i class="fi fi-rr-plus"></i></button>
        </div>
        <div class="block w-full mt-3 rounded-md sm:mt-1 sm:ml-6">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleUnidadMedida">
                CLIENTES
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
    <div class="inline-block w-full">
        <div class="w-full">
            <table id="table_id0" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                    <tr class="tr-ergo">
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 25%">Razón Social</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 15%">Ruc</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 20%">Dirección</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">Teléfono</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 20%">Opciones</th>
                    </tr>
                </thead>
                <tbody class="tbody-ergo" id="listaClientes">
                    @php
                        $i=0;
                    @endphp
                    @foreach ($clientes as $c)
                    @php
                        $i++;
                    @endphp
                    <tr class="ergo-border-top-width tr-ergo" id="cliente-{{ $c->id }}">
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->razon_social }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->ruc_dni }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->direccion }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->telefono }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  >
                            <p class="text-center text-gray-900 whitespace-no-wrap">
                                <button class="mr-4" onclick="mostrarCliente({{ $c->id }});"><i class="fi fi-rr-eye"></i></button> 
                                <button class="ml-4 mr-4" onclick="actualizarCliente({{ $c->id }});"><i class="fi fi-rr-pencil"></i></button> 
                                <button class="ml-4 mr-4" onclick="eliminarCliente({{ $c->id }});"><i class="fi fi-rr-trash"></i></button>
                                <button class="ml-4 mr-4" onclick="mostrarContactos({{ $c->id }})"><i class="fi fi-rr-users"></i></button>
                                <button class="ml-4" onclick="nuevaPersona({{ $c->id }})"><i class="fi fi-rr-user-add"></i></button>
                            </p>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
