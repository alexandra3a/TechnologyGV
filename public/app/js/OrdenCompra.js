
function nuevaOrden() {
    arrpagosg = [];
    $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
        arrpagosg.push($(this).data('pid'));
        return elem; 
    });
    $.ajax({
        type: "post",
        url: "/getOrdenProductos",
        data: {
            '_token': $('input[name=_token]').val(),
            'ordenventaproductos_id': arrpagosg,
        },
        //dataType: "dataType",
        success: function (response) {
            if (response.state==1) {
                toastr.success(response.message);
                console.log(arrpagosg);
                $('#listaordenproductos').html(response.view);
                $("#nuevasordenescompras").removeClass('hidden');
                $("#ordenescompras").addClass('hidden');
            }else{
                toastr.success(response.error);
                $("#nuevasordenescompras").addClass('hidden');
                $("#ordenescompras").removeClass('hidden');
            }
        }
    });
}


$(document).on('click','#btnGuardarOrdenCompra',function(){
    console.log('click en btn nueva cotizacion');
    guardarOrdenCompra();
    $("#nuevasordenescompras").addClass('hidden');
    $("#ordenescompras").removeClass('hidden');
});

function guardarOrdenCompra(){
    var proveedores = $("#proveedor").val();
    var ruc = $("#ruc").val();
    var ejecutivos_proveedores = $("#ejecutivos_proveedores").val();
    var numero_cuenta_proveedores = $("#numero_cuenta_proveedores").val();
    var comentario = $("#comentario").val();
    var monedas_id = $("#monedas_id").val();
    arrpagosg = [];
    $('#listaOrdenVentaProductos :checked').map(function (index, elem) {
        arrpagosg.push($(this).data('pid'));
        return elem; 
    });
    $.ajax({
        type: "post",
        url: "/storeOrdenCompra",
        data: {
            '_token': $('input[name=_token]').val(),
            'proveedores': proveedores,
            'ruc': ruc,
            'ejecutivos_proveedores': ejecutivos_proveedores,
            'numero_cuenta_proveedores': numero_cuenta_proveedores,
            'comentario': comentario,
            'monedas_id': monedas_id,
            'ordenventaproductos_id':arrpagosg,
        },
        //dataType: "dataType",
        success: function (response) {
            if (response.state==1) {
                toastr.success(response.message);
                location.href = "/OrdenVenta";
            }else{
                toastr.success(response.error);
            }
        }
    });
}

function calcularImporteOrdenCompraProducto(id){
    var cantidad = parseInt($('#cantidad'+id).val());
    var costo = parseFloat($('#costocompra'+id).val());
    var importe_sub = 0.00;
    var igv=18;
    var importe_igv = 0.00;
    var importe_total = 0.00;

    if(cantidad != 0 && costo != 0 ){
        importe_sub = round((costo*cantidad),2);
        importe_igv = round((importe_sub*igv/100));
        importe_total = round((importe_sub+importe_igv));
    }
    //$("#precio"+id).val(precio);
    $("#importe"+id).val(importe_sub);
    //actualizarImporteCotizacionProducto(id);
    setTimeout(actualizarImporteCotizacionProducto, 1000, id);
}

function actualizarImporteCotizacionProducto(id){
    var cantidad = $('#cantidad'+id).val();
    var costo = $('#costocompra'+id).val();
    var orden_compra_id = $('#orden_compra_id').val();
    if(cantidad != 0 && costo != 0 ){
        $.ajax({
            type: "post",
            url: "/updateOrdenCompraProducto",
            data: {
                '_token': $('input[name=_token]').val(),
                'orden_compra_producto_id': id,
                'orden_compra_id': orden_compra_id,
                'cantidad': cantidad,
                'costo': costo,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    //toastr.success(response.message);
                    var i=0;
                    var cotizacionesproductos = response.cotizacionesproductos;
                    var cantidad=0;
                    var costo=0;
                    var margen=0;
                    var precio=0;
                    var importe=0;
                    var stock="";
                    var listaCotizacionProducto = cotizacionesproductos.map(function (cotizacionproducto) {
                        i++;
                        if(cotizacionproducto.cantidad!=null || cotizacionproducto.cantidad!=''){
                            cantidad=cotizacionproducto.cantidad;
                        }
                        
                        if(cotizacionproducto.costo!=null || cotizacionproducto.costo!=''){
                            costo=cotizacionproducto.costo;
                        }
                        
                        if(cotizacionproducto.margen_ganancia!=null || cotizacionproducto.margen_ganancia!=''){
                            margen=cotizacionproducto.margen_ganancia;
                        }
                        
                        if(cotizacionproducto.precio!=null || cotizacionproducto.precio!=''){
                            precio=cotizacionproducto.precio;
                        }
                        
                        if(cotizacionproducto.importe_subtotal!=null || cotizacionproducto.importe_subtotal!=''){
                            importe=cotizacionproducto.importe_subtotal;
                        }
                        
                        if(cotizacionproducto.stock!=null || cotizacionproducto.stock!=''){
                            stock=cotizacionproducto.stock;
                        }

                        return '<tr class="ergo-border-top-width tr-ergo" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" value="'+cotizacionproducto.descripcion_producto+'"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="actualizarImporteCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+
                                    '<button class="mr-4" onclick="actualizarImporteCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-disk"></i></button>'+
                                    '<button class="mr-4 ml-4" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-comment-alt"></i></button>'+
                                    '<button class="ml-4" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-trash"></i></button>'+
                                '</p></td>'+
                            '</tr>';
                    });
                    $("#listaCotizacionesProductos").html(listaCotizacionProducto);
                }else{
                    toastr.success(response.error);
                }
            }
        });
    }
}

//VISTA PREVIA
$(document).on('click','#btnVistaPreviaOrdenCompra',function(){
    console.log('click en btn vista previa compra');
    vistaPreviaOrdenCompra();
});

function vistaPreviaOrdenCompra(){
    var orden_compra_id=$('#orden_compra_id').val();
    window.open('/vistaPreviaOrdenCompra/'+orden_compra_id);
}
$(document).on('click','#btnVistaPreviaOrdenVenta',function(){
    console.log('click en btn vista previa orden venta');
    vistaPreviaOrdenVenta();
});

function vistaPreviaOrdenVenta(){
    var orden_venta_id=$('#orden_venta_id').val();
    window.open('/vistaPreviaOrdenVenta/'+orden_venta_id);
}
     
//ACTUALIZAR
$(document).on('click','#btnActualizarOrdenVenta',function(){
    console.log('click en btn actualizar Orden de Venta');
    var id = $(this).attr("data-type");
   var orden_venta_id=$('#orden_venta_id').val();
    var estados_id=$('#estados_id').val();
    $.ajax({
        type: "post",
        url: "/updateOrdenVenta",
        data: {
            '_token': $('input[name=_token]').val(),
            'orden_venta_id': orden_venta_id,
            'estados_id': estados_id,
        },
        //dataType: "dataType",
        success: function (response) {
            
        }
    });
});

//SEARCH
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
                var i=0;
                var ordenventa = response.tabla;
                $("#listaOrdenVenta").html(ordenventa);
            }
        }
    });
}
