    //FORMULARIO
    function formularioMarca(id,marca,descripcion) {
        return '<form role="form">'+
                    '<div class="grid grid-cols-1 gap-4">'+
                        '<input class="hidden" type="number" id="marca_id" name="marca_id" value="'+id+'" />'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="marca" class="block text-sm font-medium text-gray-700">Marca</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="marca" name="marca" value="'+marca+'" />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="descripcion_marca" class="block text-sm font-medium text-gray-700">Descripcion</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="descripcion_marca" name="descripcion_marca" value="'+descripcion+'"  />'+
                            '</div>'+
                        '</div>'+
                    '</div>'+
                '</form>'; 
    }

    //GUARDAR
    function nuevaMarca() {
        var formMarca=formularioMarca('','','');
        modalNuevaMarca(formMarca);
    }

    function modalNuevaMarca(formMarca) {
        $.confirm({
            title: 'Nuevo',
            content: ''+formMarca,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var marca = $('#marca').val();
                        var descripcion = $('#descripcion_marca').val();
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/storeMarca",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'marca': marca,
                                'descripcion': descripcion
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var marcas = response.marcas;
                                    var listaMarca = marcas.map(function (marca) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="marca-'+marca.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+marca.marca+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+marca.descripcion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarMarca('+marca.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarMarca('+marca.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarMarca('+marca.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaMarcas").html(listaMarca);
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
    function mostrarMarca(id){
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showMarca",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formMarca = formularioMarca(response.marca.id, response.marca.marca, response.marca.descripcion);
                modalMostrarMarca(formMarca);
            }
        });
    }

    function modalMostrarMarca(formMarca) {
        $.confirm({
            title: 'Marca',
            content: ''+formMarca,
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
    function actualizarMarca(id) {
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showMarca",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formMarca = formularioMarca(response.marca.id, response.marca.marca, response.marca.descripcion);
                modalActualizarMarca(formMarca); 
            }
        });       
    }

    function modalActualizarMarca(formMarca) {
        $.confirm({
            title: 'Actualizar',
            content: ''+formMarca,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Actualizar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var id = $('#marca_id').val();
                        var marca = $('#marca').val();
                        var descripcion = $('#descripcion_marca').val();
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/updateMarca",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'marca': marca,
                                'descripcion': descripcion
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var marcas = response.marcas;
                                    var listaMarca = marcas.map(function (marca) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="marca-'+marca.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+marca.marca+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+marca.descripcion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarMarca('+marca.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarMarca('+marca.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarMarca('+marca.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaMarcas").html(listaMarca);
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
    function eliminarMarca(id) {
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
                            url: "/deleteMarca",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var marcas = response.marcas;
                                    var listaMarca = marcas.map(function (marca) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="marca-'+marca.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+marca.marca+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+marca.descripcion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarMarca('+marca.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarMarca('+marca.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarMarca('+marca.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaMarcas").html(listaMarca);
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