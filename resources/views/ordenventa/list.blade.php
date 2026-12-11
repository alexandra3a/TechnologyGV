<div class="ergo-list-shell">
    <div class="w-full" id="ordenescompras">
        <div class="ergo-page-shell">
            <div class="ergo-page-content">
                <div class="ergo-toolbar">
                    <div class="ergo-toolbar-copy">
                        <p class="ergo-kicker">Orden venta</p>
                        <h2 class="ergo-page-title" id="titleMarca">Panel de ordenes de venta</h2>
                        <p class="ergo-page-copy">Consulta ordenes generadas, valida el cliente asociado y abre el detalle desde un listado mas claro.</p>
                    </div>

                    <div class="ergo-toolbar-actions">
                        <div class="ergo-search">
                            <span class="ergo-search-icon">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input wire:model.lazy="search" type="text" class="ergo-search-input" placeholder="{{ __('Buscar orden de venta') }}..." id="buscadorordenventa" name="buscadorordenventa" onblur="buscarOrdenVenta(this)">
                            <span class="ergo-search-clear">
                                <svg class="w-5 h-5" wire:click="clear" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 ergo-table-card">
                    <div class="ergo-table-header">
                        <div>
                            <h3 class="ergo-table-title">Listado de ordenes</h3>
                            <p class="ergo-table-copy">Resumen de numero de orden, cliente, direccion de entrega y estado actual.</p>
                        </div>
                    </div>

                    <div class="ergo-table-scroll">
                        <table id="tableOrdenVenta" class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern">
                            <thead class="thead-ergo" id="cabeceraOrdenVenta" style="height: 50px">
                                <tr class="tr-ergo">
                                    <th class="px-3 py-3 text-center rounded-l-lg" style="width: 8%">Nro</th>
                                    <th class="px-3 py-3 text-center" style="width: 12%">Orden venta</th>
                                    <th class="px-3 py-3 text-center" style="width: 16%">Orden compra</th>
                                    <th class="px-3 py-3 text-center" style="width: 24%">Cliente</th>
                                    <th class="px-3 py-3 text-center" style="width: 22%">Direccion entrega</th>
                                    <th class="px-3 py-3 text-center" style="width: 10%">Estado</th>
                                    <th class="px-3 py-3 text-center" style="width: 8%">Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="tbody-ergo" id="listaOrdenVenta">
                                @include('ordenventa.table-orden-venta')
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#cabeceraOrdenVenta').on('change','.listcheck', function() {
        asel = $(this).prop('checked');
        $('#listaOrdenVenta input[type=checkbox]').prop('checked',asel);
        if (asel) {
            $('#listaOrdenVenta input[type=checkbox]').each(function () {
                $('#pago'+$(this).data('pid')).css('background-color','#fafad2');
            });
            $('#btnprocederpagar').show();
            $('#btnpagosmasivos').show();
        } else {
            $('#listaOrdenVenta input[type=checkbox]').each(function () {
                $('#pago'+$(this).data('pid')).css('background-color','');
            });
            $('#btnprocederpagar').hide();
            $('#btnpagosmasivos').hide();
        }
        arrpagosg = [];
        $('#listaOrdenVenta :checked').map(function (index, elem) {
            arrpagosg.push($(this).data('pid'));
            return elem;
        });
        arrpagos = arrpagosg.join(',');
        if (arrpagosg.length==0 ) {
            $('#aexcelpagos').prop('href','#');
            $('#aexcelpagos').hide();
        } else {
            $('#aexcelpagos').prop('href','liquidaciones/reporteExcelPagos/4?arrids='+arrpagos);
            $('#aexcelpagos').show();
        }
    });

    $('#tableOrdenVenta').on('change','.listcheck', function() {
        ochk = $(this).prop('checked');

        if (ochk) {
            $('#pago'+$(this).data('pid')).css('background-color','#fafad2');
        } else {
            $('#pago'+$(this).data('pid')).css('background-color','');
        }

        arrpagosg = [];
        $('#listaOrdenVenta :checked').map(function (index, elem) {
            arrpagosg.push($(this).data('pid'));
            return elem;
        });
        arrpagos = arrpagosg.join(',');
        if (arrpagosg.length==0) {
            $('#btnprocederpagar').hide();
            $('#btnpagosmasivos').hide();
        } else {
            $('#btnprocederpagar').show();
            $('#btnpagosmasivos').show();
        }
    });

    function pagar() {
        fechapago = $('#selFechapago').val();
        todosneto = $('#todosneto').data('todosneto');
        totalneto = $('#todosneto').text();
        arrcontratospid=[];
        arrinversionistas=[];
        $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
            arrcontratospid.push($(this).data('pid'));
            return elem;
        });

        if (fechapago && todosneto>0) {
            $.confirm({
                title: 'Pago de haberes',
                content: 'Â¿Proceder con el pago de USD '+totalneto+' correspondiente a los inversionistas seleccionados?',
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
                                    }
                                    if (e.error != '') {
                                        toastr.error(e.error);
                                    }
                                    if (e.fun != '') {
                                        eval(e.fun);
                                    }
                                    for (const key in e.lista) {
                                        $('#divpagado'+e.lista[key]).html('<svg data-slot="icon" class="w-5 h-5 ml-2 rounded-full cursor-pointer hover:shadow-outer" style="color: cornflowerblue" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path></svg>');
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

    function buscarOrdenVenta() {
        var termino = $("#buscadorordenventa").val();
        $.ajax({
            type: "post",
            url: "/searchOrdenVenta",
            data: {
                '_token': $('input[name=_token]').val(),
                'termino': termino,
            },
            success: function (response) {
                console.log(response);
                if (response.state==1) {
                    toastr.success(response.message);
                    var ordenventa = response.tabla;
                    $("#listaOrdenVenta").html(ordenventa);
                }
            }
        });
    }
</script>
