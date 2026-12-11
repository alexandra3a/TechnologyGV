function clienteAttr(value) {
    if (value === null || value === undefined) {
        return '';
    }

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function renderClientesRows(clientes) {
    return (clientes || []).map(function (cliente, index) {
        return '<tr class="ergo-border-top-width tr-ergo" id="cliente-' + cliente.id + '">' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + (index + 1) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + clienteAttr(cliente.razon_social) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + clienteAttr(cliente.ruc_dni) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + clienteAttr(cliente.direccion) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + clienteAttr(cliente.telefono) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">' +
                        '<div class="ergo-action-group">' +
                            '<button class="ergo-icon-btn" onclick="mostrarCliente(' + cliente.id + ');" title="Ver cliente" type="button"><i class="fi fi-rr-eye"></i></button>' +
                            '<button class="ergo-icon-btn" onclick="actualizarCliente(' + cliente.id + ');" title="Editar cliente" type="button"><i class="fi fi-rr-pencil"></i></button>' +
                            '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCliente(' + cliente.id + ');" title="Eliminar cliente" type="button"><i class="fi fi-rr-trash"></i></button>' +
                            '<button class="ergo-icon-btn" onclick="mostrarContactos(' + cliente.id + ')" title="Ver contactos" type="button"><i class="fi fi-rr-users"></i></button>' +
                            '<button class="ergo-icon-btn" onclick="nuevaPersona(' + cliente.id + ')" title="Nuevo contacto" type="button"><i class="fi fi-rr-user-add"></i></button>' +
                        '</div>' +
                    '</td>' +
                '</tr>';
    }).join('');
}

function renderClienteForm(id, razonSocial, rucDni, direccion, correo, celular, telefono, readOnly) {
    var readonlyAttr = readOnly ? ' readonly' : '';
    var readonlyClass = readOnly ? ' ergo-disabled' : '';

    return '' +
        '<form role="form">' +
            '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">' +
                '<input class="hidden" type="number" id="cliente_id" name="cliente_id" value="' + clienteAttr(id) + '" />' +
                '<div class="md:col-span-2">' +
                    '<label for="razon_social_cliente" class="block mb-1 text-sm font-medium text-gray-700">Razon Social</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="razon_social_cliente" name="razon_social_cliente" value="' + clienteAttr(razonSocial) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="ruc_dni_cliente" class="block mb-1 text-sm font-medium text-gray-700">RUC</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="ruc_dni_cliente" name="ruc_dni_cliente" value="' + clienteAttr(rucDni) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="telefono_cliente" class="block mb-1 text-sm font-medium text-gray-700">Telefono</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="telefono_cliente" name="telefono_cliente" value="' + clienteAttr(telefono) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div class="md:col-span-2">' +
                    '<label for="direccion_cliente" class="block mb-1 text-sm font-medium text-gray-700">Direccion</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="direccion_cliente" name="direccion_cliente" value="' + clienteAttr(direccion) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="correo_cliente" class="block mb-1 text-sm font-medium text-gray-700">Correo</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="correo_cliente" name="correo_cliente" value="' + clienteAttr(correo) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="celular_cliente" class="block mb-1 text-sm font-medium text-gray-700">Celular</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="celular_cliente" name="celular_cliente" value="' + clienteAttr(celular) + '"' + readonlyAttr + ' />' +
                '</div>' +
            '</div>' +
        '</form>';
}

function updateClientesTable(clientes) {
    $('#listaClientes').html(renderClientesRows(clientes || []));
}

function clienteModalBase(options) {
    $.confirm({
        title: options.title,
        content: options.content,
        columnClass: options.columnClass || 'col-md-8',
        closeIcon: true,
        closeIconClass: 'fa fa-close',
        type: options.type || 'blue',
        typeAnimated: true,
        buttons: options.buttons
    });
}

function clientePayload() {
    return {
        _token: $('input[name=_token]').val(),
        razon_social: $('#razon_social_cliente').val(),
        ruc_dni: $('#ruc_dni_cliente').val(),
        direccion: $('#direccion_cliente').val(),
        correo: $('#correo_cliente').val(),
        celular: $('#celular_cliente').val(),
        telefono: $('#telefono_cliente').val(),
        tipos_empresas_id: 2
    };
}

function clienteRequest(url, data, successMessage) {
    $.ajax({
        type: 'post',
        url: url,
        data: data,
        success: function (response) {
            if (response.state === 1) {
                toastr.success(successMessage || response.message);
                updateClientesTable(response.clientes || []);
            } else {
                toastr.error(response.error || 'No se pudo completar la operacion.');
            }
        },
        error: function () {
            toastr.error('No se pudo completar la operacion.');
        }
    });
}

function nuevoCliente() {
    clienteModalBase({
        title: 'Nuevo cliente',
        content: renderClienteForm('', '', '', '', '', '', '', false),
        buttons: {
            guardar: {
                text: 'Guardar',
                btnClass: 'btn-blue',
                action: function () {
                    var data = clientePayload();

                    if (!data.razon_social) {
                        toastr.error('Ingrese la razon social del cliente.');
                        return false;
                    }

                    clienteRequest('/storeCliente', data, 'Cliente registrado correctamente.');
                }
            },
            cancel: { text: 'Cerrar' }
        }
    });
}

function mostrarCliente(id) {
    $.ajax({
        type: 'post',
        url: '/showCliente',
        data: {
            _token: $('input[name=_token]').val(),
            id: id
        },
        success: function (response) {
            var cliente = response.cliente || {};
            clienteModalBase({
                title: 'Detalle del cliente',
                content: renderClienteForm(cliente.id, cliente.razon_social, cliente.ruc_dni, cliente.direccion, cliente.correo, cliente.celular, cliente.telefono, true),
                buttons: {
                    cancel: { text: 'Cerrar' }
                }
            });
        }
    });
}

function mostrarContactos(clientes_id) {
    $.ajax({
        type: 'post',
        url: '/listPersona',
        data: {
            _token: $('input[name=_token]').val(),
            empresas_id: clientes_id
        },
        success: function (response) {
            var personas = response.personas || [];
            var rows = personas.length ? personas.map(function (persona) {
                return '<tr>' +
                            '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + clienteAttr((persona.nombres || '') + ' ' + (persona.apellidos || '')) + '</p></td>' +
                            '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + clienteAttr(persona.correo) + '</p></td>' +
                            '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + clienteAttr(persona.celular) + '</p></td>' +
                            '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + clienteAttr(persona.telefono) + '</p></td>' +
                            '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">' +
                                '<div class="ergo-action-group justify-center">' +
                                    '<button class="ergo-icon-btn" onclick="editarContactoCliente(' + persona.id + ', ' + clientes_id + ')" title="Editar contacto" type="button"><i class="fi fi-rr-pencil"></i></button>' +
                                '</div>' +
                            '</td>' +
                        '</tr>';
            }).join('') : '<tr><td colspan="5" class="px-3 py-6 text-sm text-center text-slate-500">No existen contactos registrados.</td></tr>';

            clienteModalBase({
                title: 'Contactos del cliente',
                content: '' +
                    '<div class="flex justify-end mb-4">' +
                        '<button type="button" class="ergo-btn-primary whitespace-nowrap" onclick="nuevaPersona(' + clientes_id + ')">' +
                            '<i class="fi fi-rr-plus mr-2"></i>Nuevo contacto' +
                        '</button>' +
                    '</div>' +
                    '<div class="overflow-x-auto"><table class="w-full mb-0 leading-normal table-fixed table-ergo ergo-table-modern"><thead class="thead-ergo"><tr class="tr-ergo"><th class="px-3 py-3 text-center rounded-l-lg" style="width:33%">Nombre y apellidos</th><th class="px-3 py-3 text-center" style="width:24%">Correo</th><th class="px-3 py-3 text-center" style="width:14%">Celular</th><th class="px-3 py-3 text-center" style="width:14%">Telefono</th><th class="px-3 py-3 text-center" style="width:15%">Opciones</th></tr></thead><tbody class="tbody-ergo">' + rows + '</tbody></table></div>',
                columnClass: 'col-md-10',
                buttons: {
                    cancel: { text: 'Cerrar' }
                }
            });
        }
    });
}

function editarContactoCliente(personaId, clienteId) {
    $.ajax({
        type: 'post',
        url: '/showPersona',
        data: {
            _token: $('input[name=_token]').val(),
            id: personaId
        },
        success: function (response) {
            var persona = response.persona || {};

            $.confirm({
                title: 'Actualizar contacto',
                content: '' +
                    '<form role="form">' +
                        '<div class="grid grid-cols-1 gap-4">' +
                            '<input type="hidden" id="contacto_cliente_id" value="' + clienteAttr(persona.id) + '">' +
                            '<input type="hidden" id="contacto_cliente_empresa_id" value="' + clienteAttr(clienteId) + '">' +
                            '<div>' +
                                '<label class="block mb-1 text-sm font-medium text-gray-700">Nombres</label>' +
                                '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_nombres" value="' + clienteAttr(persona.nombres) + '">' +
                            '</div>' +
                            '<div>' +
                                '<label class="block mb-1 text-sm font-medium text-gray-700">Apellidos</label>' +
                                '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_apellidos" value="' + clienteAttr(persona.apellidos) + '">' +
                            '</div>' +
                            '<div>' +
                                '<label class="block mb-1 text-sm font-medium text-gray-700">Cargo</label>' +
                                '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_cargo" value="' + clienteAttr(persona.cargo) + '">' +
                            '</div>' +
                            '<div>' +
                                '<label class="block mb-1 text-sm font-medium text-gray-700">Correo</label>' +
                                '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_correo" value="' + clienteAttr(persona.correo) + '">' +
                            '</div>' +
                            '<div class="grid grid-cols-2 gap-4">' +
                                '<div>' +
                                    '<label class="block mb-1 text-sm font-medium text-gray-700">Celular</label>' +
                                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_celular" value="' + clienteAttr(persona.celular) + '">' +
                                '</div>' +
                                '<div>' +
                                    '<label class="block mb-1 text-sm font-medium text-gray-700">Telefono</label>' +
                                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" type="text" id="contacto_cliente_telefono" value="' + clienteAttr(persona.telefono) + '">' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</form>',
                columnClass: 'col-md-8',
                closeIcon: true,
                closeIconClass: 'fa fa-close',
                type: 'blue',
                typeAnimated: true,
                buttons: {
                    actualizar: {
                        text: 'Actualizar',
                        btnClass: 'btn-blue',
                        action: function () {
                            $.ajax({
                                type: 'post',
                                url: '/updatePersona',
                                data: {
                                    _token: $('input[name=_token]').val(),
                                    id: $('#contacto_cliente_id').val(),
                                    nombres: $('#contacto_cliente_nombres').val(),
                                    apellidos: $('#contacto_cliente_apellidos').val(),
                                    cargo: $('#contacto_cliente_cargo').val(),
                                    correo: $('#contacto_cliente_correo').val(),
                                    celular: $('#contacto_cliente_celular').val(),
                                    telefono: $('#contacto_cliente_telefono').val(),
                                    empresas_id: $('#contacto_cliente_empresa_id').val()
                                },
                                success: function (updateResponse) {
                                    if (updateResponse.state === 1) {
                                        toastr.success(updateResponse.message || 'Contacto actualizado correctamente.');
                                        mostrarContactos(clienteId);
                                        return;
                                    }

                                    toastr.error(updateResponse.error || 'No se pudo actualizar el contacto.');
                                },
                                error: function () {
                                    toastr.error('No se pudo actualizar el contacto.');
                                }
                            });
                        }
                    },
                    cancel: { text: 'Cerrar' }
                }
            });
        },
        error: function () {
            toastr.error('No se pudo cargar el contacto.');
        }
    });
}

function actualizarCliente(id) {
    $.ajax({
        type: 'post',
        url: '/showCliente',
        data: {
            _token: $('input[name=_token]').val(),
            id: id
        },
        success: function (response) {
            var cliente = response.cliente || {};
            clienteModalBase({
                title: 'Actualizar cliente',
                content: renderClienteForm(cliente.id, cliente.razon_social, cliente.ruc_dni, cliente.direccion, cliente.correo, cliente.celular, cliente.telefono, false),
                buttons: {
                    actualizar: {
                        text: 'Actualizar',
                        btnClass: 'btn-blue',
                        action: function () {
                            var data = clientePayload();
                            data.id = $('#cliente_id').val();

                            if (!data.razon_social) {
                                toastr.error('Ingrese la razon social del cliente.');
                                return false;
                            }

                            clienteRequest('/updateCliente', data, 'Cliente actualizado correctamente.');
                        }
                    },
                    cancel: { text: 'Cerrar' }
                }
            });
        }
    });
}

function eliminarCliente(id) {
    $.confirm({
        title: 'Eliminar cliente',
        content: '¿Esta seguro de eliminar el cliente seleccionado?',
        type: 'red',
        typeAnimated: true,
        buttons: {
            aceptar: {
                text: 'Aceptar',
                btnClass: 'btn-red',
                action: function () {
                    clienteRequest('/deleteCliente', {
                        _token: $('input[name=_token]').val(),
                        id: id
                    }, 'Cliente eliminado correctamente.');
                }
            },
            cancel: { text: 'Cerrar' }
        }
    });
}

function buscarCliente() {
    var termino = $("#buscadorcliente").val();
    console.log('test');
    $.ajax({
        type: 'post',
        url: '/searchCliente',
        data: {
            _token: $('input[name=_token]').val(),
            termino: termino,
        },
        success: function (response) {
            // if (response.state === 1) {
            //     updateClientesTable(response.clientes || []);
            //     return;
            // }
            
            if (response.state==1) {
                $("#tablaClientes").html(response.tabla);
                $("#paginacionClientes").html(response.paginacion);
            }
            // toastr.error(response.error || 'No se pudo realizar la busqueda.');
        },
        // error: function () {
        //     toastr.error('No se pudo realizar la busqueda.');
        // }
    });
}

$(document).on('keydown', '#buscadorcliente', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        buscarCliente();
    }
});

$(document).on('click', '#limpiarbuscadorcliente', function () {
    $('#buscadorcliente').val('');
    buscarCliente();
});