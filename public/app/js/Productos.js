function productoAttr(value) {
    if (value === null || value === undefined) {
        return '';
    }

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function renderProductosRows(productos) {
    return (productos || []).map(function (producto, index) {
        return '<tr class="ergo-border-top-width tr-ergo" id="producto-' + producto.id + '">' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + (index + 1) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + productoAttr(producto.producto) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-left text-gray-900">' + productoAttr(producto.descripcion) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">' + productoAttr(producto.numero_parte) + '</p></td>' +
                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">' +
                        '<div class="ergo-action-group">' +
                            '<button class="ergo-icon-btn" onclick="mostrarProducto(' + producto.id + ');" title="Ver producto" type="button"><i class="fi fi-rr-eye"></i></button>' +
                            '<button class="ergo-icon-btn" onclick="actualizarProducto(' + producto.id + ');" title="Editar producto" type="button"><i class="fi fi-rr-pencil"></i></button>' +
                            '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarProducto(' + producto.id + ');" title="Eliminar producto" type="button"><i class="fi fi-rr-trash"></i></button>' +
                        '</div>' +
                    '</td>' +
                '</tr>';
    }).join('');
}

function renderProductoForm(id, numeroParte, producto, descripcion, readOnly) {
    var readonlyAttr = readOnly ? ' readonly' : '';
    var readonlyClass = readOnly ? ' ergo-disabled' : '';

    return '' +
        '<form role="form">' +
            '<div class="grid grid-cols-1 gap-4">' +
                '<input class="hidden" type="number" id="producto_id" name="producto_id" value="' + productoAttr(id) + '" />' +
                '<div>' +
                    '<label for="numero_parte" class="block mb-1 text-sm font-medium text-gray-700">Numero de Parte</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="numero_parte" name="numero_parte" value="' + productoAttr(numeroParte) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="producto" class="block mb-1 text-sm font-medium text-gray-700">Producto</label>' +
                    '<input class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" type="text" id="producto" name="producto" value="' + productoAttr(producto) + '"' + readonlyAttr + ' />' +
                '</div>' +
                '<div>' +
                    '<label for="descripcion_producto" class="block mb-1 text-sm font-medium text-gray-700">Descripcion</label>' +
                    '<textarea class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none' + readonlyClass + '" id="descripcion_producto" name="descripcion_producto" rows="4"' + readonlyAttr + '>' + productoAttr(descripcion) + '</textarea>' +
                '</div>' +
            '</div>' +
        '</form>';
}

function updateProductosTable(productos) {
    $('#listaProductos').html(renderProductosRows(productos || []));
}

function productoModalBase(options) {
    $.confirm({
        title: options.title,
        content: options.content,
        closeIcon: true,
        closeIconClass: 'fa fa-close',
        type: options.type || 'blue',
        typeAnimated: true,
        boxWidth: options.boxWidth || '640px',
        useBootstrap: false,
        buttons: options.buttons
    });
}

function productoPayload() {
    return {
        _token: $('input[name=_token]').val(),
        numero_parte: $('#numero_parte').val(),
        producto: $('#producto').val(),
        descripcion: $('#descripcion_producto').val()
    };
}

function productoRequest(url, data, successMessage) {
    $.ajax({
        type: 'post',
        url: url,
        data: data,
        success: function (response) {
            if (response.state === 1) {
                toastr.success(successMessage || response.message);
                updateProductosTable(response.productos || []);
            } else {
                toastr.error(response.error || 'No se pudo completar la operacion.');
            }
        },
        error: function () {
            toastr.error('No se pudo completar la operacion.');
        }
    });
}

function nuevoProducto() {
    productoModalBase({
        title: 'Nuevo producto',
        content: renderProductoForm('', '', '', '', false),
        buttons: {
            guardar: {
                text: 'Guardar',
                btnClass: 'btn-blue',
                action: function () {
                    var data = productoPayload();
                    data.unidades_medidas_id = 1;
                    data.marcas_id = 1;

                    if (!data.producto) {
                        toastr.error('Ingrese el nombre del producto.');
                        return false;
                    }

                    productoRequest('/storeProducto', data, 'Producto registrado correctamente.');
                }
            },
            cancel: { text: 'Cerrar' }
        }
    });
}

function mostrarProducto(id) {
    $.ajax({
        type: 'post',
        url: '/showProducto',
        data: {
            _token: $('input[name=_token]').val(),
            id: id
        },
        success: function (response) {
            var producto = response.producto || {};
            productoModalBase({
                title: 'Detalle del producto',
                content: renderProductoForm(producto.id, producto.numero_parte, producto.producto, producto.descripcion, true),
                buttons: {
                    cancel: { text: 'Cerrar' }
                }
            });
        }
    });
}

function actualizarProducto(id) {
    $.ajax({
        type: 'post',
        url: '/showProducto',
        data: {
            _token: $('input[name=_token]').val(),
            id: id
        },
        success: function (response) {
            var producto = response.producto || {};
            productoModalBase({
                title: 'Actualizar producto',
                content: renderProductoForm(producto.id, producto.numero_parte, producto.producto, producto.descripcion, false),
                buttons: {
                    actualizar: {
                        text: 'Actualizar',
                        btnClass: 'btn-blue',
                        action: function () {
                            var data = productoPayload();
                            data.id = $('#producto_id').val();

                            if (!data.producto) {
                                toastr.error('Ingrese el nombre del producto.');
                                return false;
                            }

                            productoRequest('/updateProducto', data, 'Producto actualizado correctamente.');
                        }
                    },
                    cancel: { text: 'Cerrar' }
                }
            });
        }
    });
}

function eliminarProducto(id) {
    $.confirm({
        title: 'Eliminar producto',
        content: 'è¢ƒEsta seguro de eliminar el producto seleccionado?',
        closeIcon: true,
        closeIconClass: 'fa fa-close',
        type: 'red',
        typeAnimated: true,
        buttons: {
            aceptar: {
                text: 'Aceptar',
                btnClass: 'btn-red',
                action: function () {
                    productoRequest('/deleteProducto', {
                        _token: $('input[name=_token]').val(),
                        id: id
                    }, 'Producto eliminado correctamente.');
                }
            },
            cancel: { text: 'Cerrar' }
        }
    });
}

function buscarProducto() {
    $.ajax({
        type: 'post',
        url: '/searchProducto',
        data: {
            _token: $('input[name=_token]').val(),
            producto: $('#buscadorproductos').val()
        },
        success: function (response) {
            if (response.state === 1) {
                updateProductosTable(response.productos || []);
                return;
            }

            toastr.error(response.error || 'No se pudo realizar la busqueda.');
        },
        error: function () {
            toastr.error('No se pudo realizar la busqueda.');
        }
    });
}

$(document).on('keydown', '#buscadorproductos', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        buscarProducto();
    }
});

$(document).on('click', '#limpiarbuscadorproductos', function () {
    $('#buscadorproductos').val('');
    buscarProducto();
});