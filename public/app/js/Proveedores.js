    //FORMULARIO
    function formularioProveedor(id,razon_social,ruc_dni,direccion,correo,celular,telefono) {
        return '<form role="form">'+
                    '<div class="grid grid-cols-1 gap-4">'+
                        '<input class="hidden" type="number" id="proveedor_id" name="proveedor_id" value="'+id+'" />'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="razon_social_proveedor" class="block text-sm font-medium text-gray-700">Razón Social</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="razon_social_proveedor" name="razon_social_proveedor" value="'+razon_social+'" />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="ruc_dni_proveedor" class="block text-sm font-medium text-gray-700">Ruc</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="ruc_dni_proveedor" name="ruc_dni_proveedor" value="'+ruc_dni+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="direccion_proveedor" class="block text-sm font-medium text-gray-700">Dirección</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="direccion_proveedor" name="direccion_proveedor" value="'+direccion+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="correo_proveedor" class="block text-sm font-medium text-gray-700">Correo</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="correo_proveedor" name="correo_proveedor" value="'+correo+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div class="grid grid-cols-2 gap-4">'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="celular_proveedor" class="block text-sm font-medium text-gray-700">Celular</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="celular_proveedor" name="celular_proveedor" value="'+celular+'"  />'+
                            '</div>'+
                        '</div>'+
                        '<div>'+
                            '<div class="col-span-6 mt-3 sm:col-span-4">'+
                                '<label for="telefono_proveedor" class="block text-sm font-medium text-gray-700">Teléfono</label>'+
                                '<input class="w-full mt-1 transition ease-in-out border border-gray-300 border-solid rounded-l-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none" type="text" id="telefono_proveedor" name="telefono_proveedor" value="'+telefono+'"  />'+
                            '</div>'+
                        '</div>'+
                        '</div>'+
                    '</div>'+
                '</form>'; 
    }

    //GUARDAR
    function nuevoProveedor() {
        var formProveedor=formularioProveedor('','','','','','','');
        modalNuevoProveedor(formProveedor);
    }

    function modalNuevoProveedor(formProveedor) {
        $.confirm({
            title: 'Nuevo',
            content: ''+formProveedor,
            columnClass: 'col-md-12',
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var razon_social = $('#razon_social_proveedor').val();
                        var ruc_dni = $('#ruc_dni_proveedor').val();
                        var direccion = $('#direccion_proveedor').val();
                        var correo = $('#correo_proveedor').val();
                        var celular = $('#celular_proveedor').val();
                        var telefono = $('#telefono_proveedor').val();
                        $.ajax({
                            type: "post",
                            url: "/storeProveedor",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'razon_social': razon_social,
                                'ruc_dni': ruc_dni,
                                'direccion': direccion,
                                'correo': correo,
                                'celular': celular,
                                'telefono': telefono,
                                'tipos_empresas_id': '1',
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var proveedores = response.proveedores;
                                    var listaProveedor = proveedores.map(function (proveedor) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="proveedor-'+proveedor.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+proveedor.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.ruc_dni+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.direccion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.telefono+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarProveedor('+proveedor.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarProveedor('+proveedor.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarProveedor('+proveedor.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaProveedores").html(listaProveedor);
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
    function mostrarProveedor(id){
        $.ajax({
            type: "post",
            url: "/showProveedor",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formProveedor = formularioProveedor(response.proveedor.id, response.proveedor.razon_social, response.proveedor.ruc_dni, response.proveedor.direccion, response.proveedor.correo, response.proveedor.celular, response.proveedor.telefono);
                modalMostrarProveedor(formProveedor);
            }
        });
    }

    function modalMostrarProveedor(formProveedor) {
        $.confirm({
            title: 'Proveedor',
            content: ''+formProveedor,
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
    function actualizarProveedor(id) {
        $.ajax({
            type: "post",
            url: "/showProveedor",
            data: {
                '_token': $('input[name=_token]').val(),
                'id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                var formProveedor = formularioProveedor(response.proveedor.id, response.proveedor.razon_social, response.proveedor.ruc_dni, response.proveedor.direccion, response.proveedor.correo, response.proveedor.celular, response.proveedor.telefono);
                modalActualizarProveedor(formProveedor); 
            }
        });       
    }

    function modalActualizarProveedor(formProveedor) {
        $.confirm({
            title: 'Actualizar',
            content: ''+formProveedor,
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
                        var id = $('#proveedor_id').val();
                        var razon_social = $('#razon_social_proveedor').val();
                        var ruc_dni = $('#ruc_dni_proveedor').val();
                        var direccion = $('#direccion_proveedor').val();
                        var correo = $('#correo_proveedor').val();
                        var celular = $('#celular_proveedor').val();
                        var telefono = $('#telefono_proveedor').val();
                        $.ajax({
                            type: "post",
                            url: "/updateProveedor",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'razon_social': razon_social,
                                'ruc_dni': ruc_dni,
                                'direccion': direccion,
                                'correo': correo,
                                'celular': celular,
                                'telefono': telefono,
                                'tipos_empresas_id': '1',
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var proveedores = response.proveedores;
                                    var listaProveedor = proveedores.map(function (proveedor) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="proveedor-'+proveedor.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+proveedor.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.ruc_dni+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.direccion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.telefono+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarProveedor('+proveedor.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarProveedor('+proveedor.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarProveedor('+proveedor.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaProveedores").html(listaProveedor);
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
    function eliminarProveedor(id) {
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar al proveedor seleccionada?',
            columnClass: 'col-md-12',
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            type: "post",
                            url: "/deleteProveedor",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
                                    var i=0;
                                    var proveedores = response.proveedores;
                                    var listaProveedor = proveedores.map(function (proveedor) {
                                        i++;
                                        return '<tr class="ergo-border-top-width"id="proveedor-'+proveedor.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+proveedor.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.ruc_dni+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.direccion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+proveedor.telefono+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="mostrarProveedor('+proveedor.id+');"><i class="fi fi-rr-eye"></i></button> <button class="ml-4 mr-4" onclick="actualizarProveedor('+proveedor.id+');"><i class="fi fi-rr-pencil"></i></button> <button class="ml-4" onclick="eliminarProveedor('+proveedor.id+');"><i class="fi fi-rr-trash"></i></button></p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaProveedores").html(listaProveedor);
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

    function buscarProveedor() {
        var termino = ($('#buscadorproveedor').val() || '').toLowerCase().trim();

        $('#listaProveedores tr').each(function () {
            var texto = $(this).text().toLowerCase();
            $(this).toggle(texto.indexOf(termino) !== -1);
        });
    }

    $(document).on('keydown', '#buscadorproveedor', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            buscarProveedor();
        }
    });

    $(document).on('input', '#buscadorproveedor', function () {
        buscarProveedor();
    });

    $(document).on('click', '#limpiarbuscadorproveedor', function () {
        $('#buscadorproveedor').val('');
        buscarProveedor();
    });