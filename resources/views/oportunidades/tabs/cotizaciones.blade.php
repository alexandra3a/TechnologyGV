
    <div class="hidden w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="nuevascotizaciones">
        @include('cotizaciones.form')
    </div>
    <div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="cotizaciones">
        <div class="flex justify-end my-2">
            <x-button-form type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnNuevaCotizacion">{{ __('Crear Cotizacion') }}</x-button-form>
        </div>
        <div class="inline-block w-full overflow-scroll" style="max-height: 450px">
            <div class="w-full">
                <table id="table_id0" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                    <thead class="rounded-l-lg thead-ergo" style="height: 50px">
                        <tr class="tr-ergo">
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Descripción</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Tiempo de validez</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Fecha y hora de creacion</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Estado</th>
                            <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Opciones</th>
                        </tr>
                    </thead>
                    <tbody class="tbody-ergo" id="listaCotizaciones">
                        @php
                            $i=0;
                        @endphp
                        @foreach ($cotizaciones as $c)
                        @php
                            $i++;
                        @endphp
                        <tr class="ergo-border-top-width tr-ergo" id="cotizacion-{{ $c->id }}">
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->descripcion }}</p></td>
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->tiempos_validez_id }}</p></td>
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->created_at }}</p></td>
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $c->estados_id }}</p></td>
                            <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  >
                                <p class="text-center text-gray-900 whitespace-no-wrap">
                                    <button class="mr-4" onclick="mostrarCotizacion({{ $c->id  }});"><i class="fi fi-rr-eye"></i></button> 
                                    <button class="ml-4" onclick="eliminarCotizacion({{ $c->id }});"><i class="fi fi-rr-trash"></i></button>
                                </p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
