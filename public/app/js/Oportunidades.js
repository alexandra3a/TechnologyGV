    
    $(document).ready(function() {
        $(".select-tailwind").select2();
        if ($('#clientes_id').is('select')) {
            $('#clientes_id').select2();
        }
        if ($('#contactos_id').is('select')) {
            $('#contactos_id').select2();
        }
        if ($('#monedas_id').is('select')) {
            $('#monedas_id').select2();
        }
        if ($('#formas_pago_id').is('select')) {
            $('#formas_pago_id').select2();
        }
        if ($('#estados_id').is('select')) {
            $('#estados_id').select2();
        }
        //listarClientes();
        //xlistarClientes();
        //listarContactos(0);
        //listarMonedas();
        //contactosClientes();
        //xcontactosClientes();
    });

    $(document).on('change','#clientes_id',function(){
        contactosClientes();
    });
    
    $(document).on('change','#xclientes_id',function(){
        xcontactosClientes();
    });

    $(document).on('click','#btnGuardarOportunidad',function(){
        console.log('click en btn guardar oportunidad');
        $("#oportunidades").removeClass("hidden");
        $("#nuevasoportunidades").addClass("hidden");
        guardarOportunidad();
    });
    
    $(document).on('click','#btnCancelarOportunidad',function(){
        console.log('click en btn cancelar oportunidad');
        $("#oportunidades").removeClass("hidden");
        $("#nuevasoportunidades").addClass("hidden");
        limpiarCampos();
    });
    
    $(document).on('click','#btnActualizarOportunidad',function(){
        console.log('click en btn actualizar oportunidad');
        actualizarOportunidad();
    });
    
    //MOSTRAR
    function mostrarOportunidad(id) {
        window.open('/detalleOportunidad/'+id);
    }

    //GUARDAR
    function nuevaOportunidad() {
        $("#nuevasoportunidades").removeClass('hidden');
        $("#oportunidades").addClass('hidden');
    }

    function guardarOportunidad() { 
        var clientes_id=$('#clientes_id').val();
        var contactos_id=$('#contactos_id').val();
        var descripcion=$('#descripcion').val();
        var monedas_id=$('#monedas_id').val();
        $.ajax({
            type: "post",
            url: "/storeOportunidad",
            data: {
                '_token': $('input[name=_token]').val(),
                'clientes_id': clientes_id,
                'contactos_id': contactos_id,
                'descripcion': descripcion,
                'monedas_id': monedas_id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                    var i=0;
                    var oportunidades = response.oportunidades;
                    var listaOportunidad = oportunidades.map(function (oportunidad) {
                        i++;
                        return '<tr class="ergo-border-top-width"id="oportunidad-'+oportunidad.id+'">'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+oportunidad.razon_social+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.descripcion+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.created_at+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.estado+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                '</tr>';
                    });
                    $("#listaOportunidades").html(listaOportunidad);
                }else{
                    toastr.success(response.error);
                }
            }
        });
     }

    //LISTAR
    function listarClientes(){
        $.ajax({
            type: "post",
            url: "/listCliente",
            data: {
                '_token': $('input[name=_token]').val()
            },
            //dataType: "dataType",
            success: function (response) {
                var clientes = response.clientes;
                var listaClientes = clientes.map(function (cliente) {
                    return '<option value"'+cliente.id+'">'+cliente.id+'-'+cliente.ruc_dni+'-'+cliente.razon_social+'</option>';
                });
                $("#clientes_id").html('<option value"0">-SELECCIONAR-</option>'+listaClientes);
            }
        });
    }
    
    function contactosClientes() {  
        var valor= $("#clientes_id").val();
        //var valor = document.getElementById("clientes_id").value;
        listarContactos(valor);
        console.log('contactos de clientes '+valor);
    }

    function xcontactosClientes() {  
        var valor= $("#xclientes_id").val();
        //var valor = document.getElementById("clientes_id").value;
        xlistarContactos(valor);
        console.log('contactos de clientes '+valor);
    }

    function listarContactos(clientes_id){
        $.ajax({
            type: "post",
            url: "/listPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'empresas_id': clientes_id,
            },
            //dataType: "dataType",
            success: function (response) {
                var personas = response.personas;
                var listaContactos= personas.map(function (persona) {
                    return '<option value"'+persona.id+'">'+persona.id+'-'+persona.nombres+' '+persona.apellidos+'</option>';
                });
                $("#contactos_id").html('<option value"0">-SELECCIONAR-</option>'+listaContactos);
            }
        });
    }

    function xlistarContactos(clientes_id){
        $.ajax({
            type: "post",
            url: "/listPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'empresas_id': clientes_id,
            },
            //dataType: "dataType",
            success: function (response) {
                var personas = response.personas;
                var listaContactos= personas.map(function (persona) {
                    return '<option value"'+persona.id+'">'+persona.id+'-'+persona.nombres+' '+persona.apellidos+'</option>';
                });
                $("#xcontactos_id").html('<option value"0">-SELECCIONAR-</option>'+listaContactos);
            }
        });
    }

    function listarMonedas(){
        $.ajax({
            type: "post",
            url: "/listMoneda",
            data: {
                '_token': $('input[name=_token]').val(),
            },
            //dataType: "dataType",
            success: function (response) {
                var monedas = response.monedas;
                var listaMonedas = monedas.map(function (moneda) {
                    return '<option value"'+moneda.id+'">'+moneda.id+'-'+moneda.moneda+'-'+moneda.simbolo+'</option>';
                });
                $("#monedas_id").html('<option value"0">-SELECCIONAR-</option>'+listaMonedas);
            }
        });
    }

    //EDITAR
    function actualizarOportunidad() {
        var id=$("#oportunidad_id").val();
        var clientes_id=$("#xclientes_id").val();
        var contactos_id=$("#xcontactos_id").val();
        var descripcion=$("#xdescripcion").val();
        var monedas_id=$("#xmonedas_id").val();
        $.ajax({
            type: "post",
            url: "/updateOportunidad",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
                'clientes_id': clientes_id,
                'contactos_id': contactos_id,
                'descripcion': descripcion,
                'monedas_id': monedas_id,
            },
            //dataType: "dataType",
            success: function (response) {
                
                if (response.state==1) {
                    toastr.success(response.message);
                }else{
                    toastr.success(response.error);
                }
            }
        });       
    }

    function modalActualizarOportunidad(formOportunidad) {
        $.confirm({
            title: 'Actualizar',
            content: ''+formOportunidad,
            columnClass: 'col-md-12',
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Actualizar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var id = $('#persona_id').val();
                        var razon_social = $('#razon_social').val();
                        var ruc_dni = $('#ruc_dni').val();
                        var direccion = $('#direccion').val();
                        var correo = $('#correo').val();
                        var celular = $('#celular').val();
                        var telefono = $('#telefono').val();
                        $.ajax({
                            type: "post",
                            url: "/updatePerson",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'razon_social': razon_social,
                                'ruc_dni': ruc_dni,
                                'direccion': direccion,
                                'correo': correo,
                                'celular': celular,
                                'telefono': telefono,
                                'tipos_clientes_id': '2',
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var personas = response.personas;
                                    var listaPersona = personas.map(function (persona) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="persona-'+persona.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+persona.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.ruc_dni+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.direccion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.telefono+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarOportunidad('+persona.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarOportunidad('+persona.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarOportunidad('+persona.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaPersonas").html(listaPersona);
                                }else{
                                    toastr.success(response.error);
                                }
                            }
                        });
                    }
                },
                cancel: function () {
                    //close
                },
            }
        });
    }

    //ELIMINAR
    function eliminarOportunidad(id) {
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar la oportunidad seleccionada?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            type: "post",
                            url: "/deleteOportunidad",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var oportunidades = response.oportunidades;
                                    var listaOportunidad = oportunidades.map(function (oportunidad) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="oportunidad-'+oportunidad.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+oportunidad.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.descripcion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.created_at+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.estado+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button>  <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaOportunidades").html(listaOportunidad);
                                }else{
                                    toastr.success(response.error);
                                }
                            }
                        });
                    }
                },
                cancel: function () {
                    //close
                },
            }
        });
    }

    //SEARCH
    function buscarOportunidad() {
        var termino = $("#buscadoroportunidad").val();
        $.ajax({
            type: "post",
            url: "/searchOportunidad",
            data: {
                '_token': $('input[name=_token]').val(),
                'termino': termino,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                    var i=0;
                    var oportunidades = response.oportunidades;
                    var listaOportunidad = oportunidades.map(function (oportunidad) {
                        i++;
                        return '<tr class="ergo-border-top-width"id="oportunidad-'+oportunidad.id+'">'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.numero+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+oportunidad.razon_social+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.descripcion+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.created_at+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.estado+'</p></td>'+
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                '</tr>';
                    });
                    $("#listaOportunidades").html(listaOportunidad);
                }
            }
        });
    }
