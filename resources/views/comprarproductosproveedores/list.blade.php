<div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="ordenescompras">
    <div class="items-center content-center flex-none px-4 py-3 bg-white border rounded-l-lg sm:flex sm:px-6">
        <div class="block mt-3 rounded-md sm:mt-1 sm:mr-6">
            <button class="" onclick="nuevaOrden();"><i class="fi fi-rr-plus"></i></button>
        </div>
        <div class="block w-full mt-3 rounded-md sm:mt-1 sm:ml-6">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                PRODUCTOS PENDIENTES POR COMPRAR
            </h2>
        </div>
        <div class="relative w-full mt-3 rounded-md shadow-sm sm:mt-1">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <span class="text-gray-500 sm:text-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
            </div>
            {{-- <input wire:model.lazy='search'  type="text" class="block w-full pl-10 pr-10 border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="{{ __('Search') }}..." id="buscadoroportunidad" name="buscadoroportunidad" >
            <div class="absolute inset-y-0 right-0 flex items-center mx-2 text-gray-300 hover:text-gray-500 hover:cursor-pointer">
                <svg class="w-6 h-6" wire:click="clear" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div> --}}
        </div>
    </div>
    <div class="inline-block w-full overflow-auto">
        <div class="w-full">
            <table id="tableOrdenVentaProductos" class="w-full mb-0 leading-normal rounded-l-lg shadow-sm table-fixed table-ergo">
                <thead class="rounded-l-lg thead-ergo" id="cabeceraOrdenVentaProductos" style="height: 50px">
                    <tr class="tr-ergo">
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white rounded-l-lg ergo-color-texto-cabecera" style="width: 10%">N°</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera" style="width: 30%">Producto</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Cantidad</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">Costo Cot.</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 30%">N° Cotización</th>
                        <th class="px-3 py-3 text-xs tracking-wider text-center bg-white ergo-color-texto-cabecera w-50" style="width: 10%">
                            <div class="flex items-center">
                                <div class="flex items-center h-5">
                                    <input id="chktodospago" name="chktodospago" type="checkbox" class="border-gray-300 rounded cursor-pointer ergo-input-width-15 ergo-input-height-15 focus:ring-turquesa-500 text-turquesa-600 listcheck hover:shadow-outer" data-todosneto="" style="height: 15px;width: 15px;">
                                </div>
                                {{-- <div class="ml-4 text-sm">
                                    <label for="chktodospago" class="text-xs font-medium text-blue-800">Opciones</label>
                                </div> --}}
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="tbody-ergo" id=listaOrdenVentaProductos>
                    @php
                        $i=0;
                    @endphp
                    @isset($orden_venta)
                    @foreach ($orden_venta as $o)
                    @php
                        $i++;
                    @endphp
                    <tr class="ergo-border-top-width tr-ergo" id="pago{{ $o->id }}" data-pid="{{ $o->id }}">
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $i }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->Productos->producto }}</p></td>
                        
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->cantidad }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->costo_cotizacion }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">{{ $o->OrdenVenta->Cotizaciones->id }}</p></td>
                        <td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  >
                            <div class="flex items-center">
                                <div class="flex items-center h-5 mr-4">
                                    <input id="lpago{{ $o->id }}" name="lpago{{ $o->id }}" type="checkbox" class="mx-auto border-gray-300 rounded ergo-input-width-15 ergo-input-height-15 focus:ring-turquesa-500 text-turquesa-600 listcheck" data-beneficiarioid="{{ $o->OrdenVenta->id }}"  data-pid="{{ $o->id }}"  style="height: 15px;width: 15px;">
                                </div>
                                {{-- <div class="ml-4 text-sm">
                                    <a class="mr-4" href="{{url('detalleOportunidad',array($o->id))}}"><i class="fi fi-rr-eye"></i></a> 
                                    <button class="ml-4" onclick="eliminarOportunidad({{ $o->id }});"><i class="fi fi-rr-trash"></i></button>
                                </div> --}}
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @endisset
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="hidden w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="nuevasordenescompras" style="height: 700px">
    <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleOrdenCompra">
        ORDEN DE COMPRA
    </h2>
    <br>
    <form role="form" method="POST" action="/storeOrdenCompra" id="storeOrdenCompra" name="storeOrdenCompra" class="storeOrdenVenta" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-wrap mb-6 -mx-3">
          <div class="w-full px-3 mb-6 md:w-1/2 md:mb-0">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-first-name">Proveedor : </label>
            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="proveedor" name="proveedor" type="text" placeholder="PROVEEDOR">
          </div>
          <div class="w-full px-3 mb-6 md:w-1/2 md:mb-0">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-first-name">Ruc : </label>
            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="ruc" name="ruc" type="text" placeholder="RUC">
          </div>
          <div class="w-full px-3 md:w-1/2">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Ejecutivo(a) : </label>
            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="ejecutivos_proveedores" name="ejecutivos_proveedores" type="text" placeholder="EJECUTIVO">
          </div>
          <div class="w-full px-3 md:w-1/2">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Moneda : </label>
            <select id="monedas_id" name="monedas_id" class="select-tailwind" style="width: 100%" data-placeholder="Seleccione una moneda..."   data-allow-clear="false" title="Seleccione una moneda...">
                <option value="">-SELECCIONAR-</option>
                @foreach($monedas as $moneda)
                    <option value="{{ $moneda->id }}" >{{ $moneda->id }}-{{ $moneda->moneda }}-{{ $moneda->simbolo }}</option>
                @endforeach
            </select>
          </div>
          <div class="w-full px-3 md:w-1/2">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-last-name">Número Cuenta : </label>
            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="numero_cuenta_proveedores"  name="numero_cuenta_proveedores" type="text" placeholder="NUMERO CUENTA">
          </div>
          <div class="w-full px-3 mb-6 md:w-1/2 md:mb-0">
            <label class="block mb-2 text-xs font-bold tracking-wide text-gray-700 uppercase" for="grid-first-name">Comentario : </label>
            <input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" id="comentario" name="comentario" type="text" placeholder="COMENTARIO">
          </div>
        </div>
        <div class="w-full my-4">
            <x-button-form type="button" class="ml-4 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" id="btnGuardarOrdenCompra">{{ __('Guardar') }}</x-button-form>
        </div>
    </form>
</div>
<script>
    $('#cabeceraOrdenVentaProductos').on('change','.listcheck', function() {
        asel = $(this).prop('checked');
        $('#listaOrdenVentaProductos input[type=checkbox]').prop('checked',asel);
        if (asel) {
            $('#listaOrdenVentaProductos input[type=checkbox]').each(function () { 
                $('#pago'+$(this).data('pid')).css('background-color','#fafad2');
            });
            $('#btnprocederpagar').show();
            $('#btnpagosmasivos').show();
        }else{
            $('#listaOrdenVentaProductos input[type=checkbox]').each(function () { 
                $('#pago'+$(this).data('pid')).css('background-color','');
            });
            $('#btnprocederpagar').hide();
            $('#btnpagosmasivos').hide();
        }
        arrpagosg = [];
        $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
            arrpagosg.push($(this).data('pid'));
            return elem; 
        });
        arrpagos = arrpagosg.join(',');
        if (arrpagosg.length==0 ) {
            $('#aexcelpagos').prop('href','#');
            $('#aexcelpagos').hide();
        }else{
            $('#aexcelpagos').prop('href','liquidaciones/reporteExcelPagos/4?arrids='+arrpagos);
            $('#aexcelpagos').show();
        }
        /* pagosmasivostotal(); */
    });
    
    $('#tableOrdenVentaProductos').on('change','.listcheck', function() {
        ochk = $(this).prop('checked');
    
        if (ochk) {
            $('#pago'+$(this).data('pid')).css('background-color','#fafad2');
        } else {
            $('#pago'+$(this).data('pid')).css('background-color','');
        }
    
        arrpagosg = [];
        $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
            arrpagosg.push($(this).data('pid'));
            return elem; 
        });
        arrpagos = arrpagosg.join(',');
        if (arrpagosg.length==0) {
            // $('#aexcelpagos').prop('href','#');
            // $('#aexcelpagos').hide();
            $('#btnprocederpagar').hide();
            $('#btnpagosmasivos').hide();
        }else{
            // $('#aexcelpagos').prop('href','liquidaciones/reporteExcelPagos/4?arrids='+arrpagos);
            // $('#aexcelpagos').show();
            $('#btnprocederpagar').show();
            $('#btnpagosmasivos').show();
        }
        /* pagosmasivostotal(); */
    });
    
    function pagar() {
        fechapago = $('#selFechapago').val();
        todosneto = $('#todosneto').data('todosneto');
        totalneto = $('#todosneto').text();
        arrcontratospid=[];
        arrinversionistas=[];
        $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
            /* arrinversionistas.push($(this).data('beneficiarioid')); */
            arrcontratospid.push($(this).data('pid'));
            return elem;
        });
    
        if (fechapago && todosneto>0) {
            $.confirm({
                title: 'Pago de haberes',
                content: '¿Proceder con el pago de USD '+totalneto+' correspondiente a los inversionistas seleccionados?',
                type: 'orange',
                typeAnimated: true,
                buttons: {
                    Proceder: {
                        text: 'proceder',
                        btnClass: 'btn-dark',
                        action: function(){
                            $.ajax({
                                type: "post",
                                url: "/reconocimientodeuda/pagosmasivos/pagar",
                                data: {'_token':$('input[name="_token"]').val(), 'fechapago':fechapago, 'arrinversionistas':arrinversionistas, 'arrcontratospid':arrcontratospid, 'fun':''},
                                beforeSend  : function(){
                                    $(".spinner-load").show();
                                },
                                success: function (e) {
                                    if (e.message != '') {
                                        toastr.success(e.message);
                                    }
                                    if (e.view != '') {
                                        // $('#tbodypreliquidacion').html(e.view);
                                    }
                                    if (e.error != '') {
                                        toastr.error(e.error);
                                    }
                                    if (e.fun != '') {
                                        eval(e.fun);
                                    }
                                    for (const key in e.lista) {
                                        $('#divpagado'+e.lista[key]).html('<svg data-slot="icon" class="w-5 h-5 ml-2 rounded-full cursor-pointer hover:shadow-outer" style="color: cornflowerblue" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path></svg>');
                                        // console.log(e.lista[key]);
                                    }
                                    $('#todosneto').html(0.00);
                                    $('#todosneto').data('todosneto',0);
                                    $(".spinner-load").hide();
                                    $.alert({
                                        title: 'Resultado del Pago',
                                        content: e.resultado,
                                        type: 'blue',
                                        typeAnimated: true
                                    });
                                }
                            });
                        }
                    },
                    Cancelar: function () {
                       
                    }
                }
            });
        }
    }  
</script>