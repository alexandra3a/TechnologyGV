    //FORMULARIO
    function formularioUnidadMedida(id,unidad_medida,descripcion) {
        return '<form role="form">'+
                    '<div class="grid grid-cols-1 gap-4">'+
                        '<input class="hidden" type="number" id="unidadmedida_id" name="unidadmedida_id" value="'+id+'" />'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="unidad_medida" class="block text-sm font-medium text-gray-700">Unidad de Medida</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="unidad_medida" name="unidad_medida" value="'+unidad_medida+'" />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="abreviatura" class="block text-sm font-medium text-gray-700">Abreviatura</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="abreviatura" name="abreviatura" value="'+descripcion+'"  />'+
                            '</div>'+
                        '</div>'+
                    '</div>'+
                '</form>'; 
    }

    //GUARDAR
    function nuevaUnidadMedida() {
        var formUnidadMedida=formularioUnidadMedida('','','');
        modalNuevaUnidadMedida(formUnidadMedida);
    }

    function modalNuevaUnidadMedida(formUnidadMedida) {
        $.confirm({
            title: 'Nuevo',
            content: ''+formUnidadMedida,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var unidad_medida = $('#unidad_medida').val();
                        var abreviatura = $('#abreviatura').val();
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/storeUnidadMedida",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'unidad_medida': unidad_medida,
                                'abreviatura': abreviatura
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var unidadesmedidas = response.unidadesmedidas;
                                    var listaMarca = unidadesmedidas.map(function (unidadmedida) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="marca-'+unidadmedida.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+unidadmedida.unidad_medida+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+unidadmedida.abreviatura+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaUnidadesMedidas").html(listaMarca);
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

    //MOSTRAR
    function mostrarUnidadMedida(id){
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showUnidadMedida",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formUnidadMedida = formularioUnidadMedida(response.unidadmedida.id, response.unidadmedida.unidad_medida, response.unidamedida.abreviatura);
                modalMostrarUnidadMedida(formUnidadMedida);
            }
        });
    }

    function modalMostrarUnidadMedida(formunidadMedida) {
        $.confirm({
            title: 'Unidad de Medida',
            content: ''+formUnidadMedida,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                cancel: function () {
                    //close
                },
            }
        });
    }

    //EDITAR
    function actualizarUnidadMedida(id) {
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showUnidadMedida",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formUnidadMedida = formularioUnidadMedida(response.unidadmedida.id, response.unidadmedida.unidad_medida, response.unidadmedida.abreviatura);
                modalActualizarUnidadMedida(formUnidadMedida); 
            }
        });       
    }

    function modalActualizarUnidadMedida(formUnidadMedida) {
        $.confirm({
            title: 'Actualizar',
            content: ''+formUnidadMedida,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Actualizar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var id = $('#unidadmedida_id').val();
                        var unidad_medida = $('#unidad_medida').val();
                        var abreviatura = $('#abreviatura').val();
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/updateUnidadMedida",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'unidad_medida': unidad_medida,
                                'abreviatura': abreviatura
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var unidadesmedidas = response.unidadesmedidas;
                                    var listaMarca = unidadesmedidas.map(function (unidadmedida) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="marca-'+unidadmedida.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+unidadmedida.unidad_medida+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+unidadmedida.abreviatura+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaUnidadesMedidas").html(listaMarca);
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
    function eliminarUnidadMedida(id) {
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar la marca seleccionada?',
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/deleteUnidadMedida",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var unidadesmedidas = response.unidadesmedidas;
                                    var listaMarca = unidadesmedidas.map(function (unidadmedida) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="unidadmedida-'+unidadmedida.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+unidadmedida.unidad_medida+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+unidadmedida.abreviatura+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarUnidadMedida('+unidadmedida.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaUnidadesMedidas").html(listaMarca);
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