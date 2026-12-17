    //FORMULARIO
    function formularioPersona(id,nombres,apellidos,cargo,correo,celular,telefono,empresas_id) {
        return '<form role="form">'+
                    '<div class="grid grid-cols-1 gap-4">'+
                        '<input class="hidden" type="number" id="persona_id" name="persona_id" value="'+id+'" />'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="nombres" class="block text-sm font-medium text-gray-700">Nombre</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="nombres" name="nombres" value="'+nombres+'" />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="apellidos" class="block text-sm font-medium text-gray-700">Apellidos</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="apellidos" name="apellidos" value="'+apellidos+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="cargo" class="block text-sm font-medium text-gray-700">Cargo</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="cargo" name="cargo" value="'+cargo+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="correo" class="block text-sm font-medium text-gray-700">Correo</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="correo" name="correo" value="'+correo+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div class="grid grid-cols-2 mt-2">'+
                            '<div class="mr-1">'+
                                '<label for="celular" class="block text-sm font-medium text-gray-700">Celular</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" name="celular" id="celular" required placeholder="" value="'+celular+'" />'+
                            '</div>'+
                            '<div class="ml-1">'+
                                '<label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none " type="text" name="telefono" id="telefono" required placeholder="" value="'+telefono+'" />'+
                            '</div>'+
                        '</div>'+
                        '<input class="hidden" type="number" id="empresas_id" name="empresas_id" value="'+empresas_id+'" />'+                        
                    '</div>'+
                '</form>'; 
    }

    //GUARDAR
    function nuevaPersona(empresas_id) {
        var formPersona=formularioPersona('','','','','','','',empresas_id);
        modalNuevaPersona(formPersona);
    }

    function modalNuevaPersona(formPersona) {
        $.confirm({
            title: 'Nuevo',
            content: ''+formPersona,
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var nombres = $('#nombres').val();
                        var apellidos = $('#apellidos').val();
                        var cargo = $('#cargo').val();
                        var correo = $('#correo').val();
                        var celular = $('#celular').val();
                        var telefono = $('#telefono').val();
                        var empresas_id = $('#empresas_id').val();
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/storePersona",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'nombres': nombres,
                                'apellidos': apellidos,
                                'cargo': cargo,
                                'correo': correo,
                                'celular': celular,
                                'telefono': telefono,
                                'empresas_id': empresas_id,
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
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarPersona('+persona.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarPersona('+persona.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarPersona('+persona.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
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

    //MOSTRAR
    function mostrarPersona(id){
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formPersona = formularioPersona(response.persona.id, response.persona.razon_social, response.persona.ruc_dni, response.persona.direccion, response.persona.correo, response.persona.celular, response.persona.telefono);
                modalMostrarPersona(formPersona);
            }
        });
    }

    function modalMostrarPersona(formPersona) {
        $.confirm({
            title: 'Persona',
            content: ''+formPersona,
            columnClass: 'col-md-12',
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

    //LISTAR
    function listarPersona(empresas_id){
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/listPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'empresas_id': empresas_id,
            },
            //dataType: "dataType",
            success: function (response) {
                var tablePersona = tablaPersona(response.personas);
                modalListarPersona(tablePersona);
            }
        });
    }

    function modalListarPersona(tablePersona) {
        $.confirm({
            title: 'Contactos',
            content: ''+tablePersona,
            columnClass: 'col-md-12',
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
    function actualizarPersona(id) {
        ($.technologyRequest || $.ajax)({
            type: "post",
            url: "/showPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formPersona = formularioPersona(response.persona.id, response.persona.razon_social, response.persona.ruc_dni, response.persona.direccion, response.persona.correo, response.persona.celular, response.persona.telefono);
                modalActualizarPersona(formPersona); 
            }
        });       
    }

    function modalActualizarPersona(formPersona) {
        $.confirm({
            title: 'Actualizar',
            content: ''+formPersona,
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
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/updatePersona",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'razon_social': razon_social,
                                'ruc_dni': ruc_dni,
                                'direccion': direccion,
                                'correo': correo,
                                'celular': celular,
                                'telefono': telefono,
                                'tipos_empresas_id': '2',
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
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarPersona('+persona.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarPersona('+persona.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarPersona('+persona.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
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
    function eliminarPersona(id) {
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar al persona seleccionada?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        ($.technologyRequest || $.ajax)({
                            type: "post",
                            url: "/deletePersona",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id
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
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarPersona('+persona.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarPersona('+persona.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarPersona('+persona.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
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