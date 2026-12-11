<div class="w-full py-2 mx-auto lg:px-4 lg:pl-4 lg:ml-4" id="ordenescompras">
    <div class="items-center content-center flex-none px-4 py-3 bg-white border rounded-l-lg sm:flex sm:px-6">
        <div class="block mt-3 rounded-md sm:mt-1 sm:mr-6">
            <button class="" onclick="nuevaOrden();"><i class="fi fi-rr-plus"></i></button>
        </div>
        <div class="block w-full mt-3 rounded-md sm:mt-1 sm:ml-6">
            <h2 class="text-xl font-semibold leading-tight ergo-text-plomo" id="titleMarca">
                ÓRDENES DE COMPRA
            </h2>
        </div>
        <div class="relative w-full mt-3 rounded-md shadow-sm sm:mt-1">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <span class="text-gray-500 sm:text-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
            </div>
            <input wire:model.lazy='search'  type="text" class="block w-full pl-10 pr-10 border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="{{ __('Search') }}..." id="buscadorordencompra" name="buscadorordencompra" >
            <div class="absolute inset-y-0 right-0 flex items-center mx-2 text-gray-300 hover:text-gray-500 hover:cursor-pointer">
                <svg class="w-6 h-6" data-listing-clear="OrdenCompra" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>
    <div class="inline-block w-full overflow-auto">
        <div class="w-full">
            <div id="tablaOrdenCompra">@include('ordencompra.table-listing')</div><div id="paginacionOrdenCompra" class="px-4 py-4">{{ $orden_compra->links() }}</div>
        </div>
    </div>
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