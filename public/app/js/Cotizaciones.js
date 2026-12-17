    
    $(document).ready(function() {
        // El catálogo de productos puede ser grande: este selector consulta al
        // servidor y no crea miles de <option> en el navegador.
        $(".select-tailwind").not('#productos_id').select2();
        $('#productos_id').filter('select').select2({
            minimumInputLength: 2,
            ajax: {
                url: '/searchProducto',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { producto: params.term || '', _token: getCsrfToken() };
                },
                processResults: function (response) {
                    return {
                        results: (response.productos || []).map(function (producto) {
                            return {
                                id: producto.id,
                                text: producto.id + ' - ' + (producto.numero_parte || '') + ' - ' + (producto.producto || '')
                            };
                        })
                    };
                }
            },
            language: {
                inputTooShort: function () { return 'Escribe al menos 2 caracteres'; },
                noResults: function () { return 'No se encontraron productos'; },
                searching: function () { return 'Buscando...'; }
            }
        });
        
        $('#paginacionCotizaciones a').each(function() {
            var href = $(this).attr('href');
            if (href) {
                href = href.replace('/Cotizaciones?', '/searchCotizacion?');
                $(this).attr('href', href);
            }
        });
    });

    $(document).on('click', '.js-open-register-modal', function () {
        var $trigger = $(this);
        var registerType = $trigger.data('register-type') || resolveQuickRegisterType($trigger);
        var title = $trigger.data('title') || 'Registrar';
        var url = $trigger.data('url');

        if (registerType === 'cliente') {
            abrirModalRegistroCliente();
            return;
        }

        if (registerType === 'contacto') {
            abrirModalRegistroContacto();
            return;
        }

        if (registerType === 'producto') {
            abrirModalRegistroProducto();
            return;
        }

        abrirModalRegistroRapido(title, url);
    });

    function resolveQuickRegisterType($trigger) {
        var url = String($trigger.data('url') || '').toLowerCase();
        var title = String($trigger.data('title') || '').toLowerCase();

        if (url.indexOf('clientes') !== -1 || title.indexOf('cliente') !== -1) {
            return 'cliente';
        }

        if (url.indexOf('personas') !== -1 || title.indexOf('contacto') !== -1 || title.indexOf('persona') !== -1) {
            return 'contacto';
        }

        if (url.indexOf('productos') !== -1 || title.indexOf('producto') !== -1) {
            return 'producto';
        }

        return '';
    }

    function abrirModalRegistroRapido(title, url) {
        if (!url) {
            toastr.error('No se pudo abrir el formulario de registro.');
            return;
        }

        $.confirm({
            title: title,
            content: '' +
                '<div style="width:100%;height:74vh;overflow:hidden;border-radius:12px;">' +
                '<iframe src="' + url + '" style="width:100%;height:100%;border:0;" loading="lazy"></iframe>' +
                '</div>',
            type: 'blue',
            typeAnimated: true,
            boxWidth: '92%',
            useBootstrap: false,
            columnClass: 'col-md-12',
            buttons: {
                refresh: {
                    text: 'Refrescar datos',
                    btnClass: 'btn-blue',
                    action: function () {
                        window.location.reload();
                    }
                },
                close: {
                    text: 'Cerrar',
                    action: function () {}
                }
            }
        });
    }

    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content') || $('input[name=_token]').val() || '';
    }

    function setConfirmLoadingMessage(modal, message) {
        if (!modal || !modal.$content) {
            return;
        }

        var $message = modal.$content.find('.js-confirm-loading-message');

        if (!$message.length) {
            modal.$content.append('<div class="js-confirm-loading-message text-center text-sm text-slate-500" style="margin-top:12px;">' + safeAttrValue(message || '') + '</div>');
            return;
        }

        $message.text(message || '');
    }

    function getSelectedEmpresaId() {
        return ($('#clientes_id').val() || '').toString().trim();
    }

    function getSelectedEmpresaLabel() {
        return $('#clientes_id_search span:first').text().trim();
    }

    function pickCreatedRecord(records, matcher) {
        var matches = (records || []).filter(matcher || function () { return true; });
        var candidates = matches.length ? matches : (records || []);

        if (!candidates.length) {
            return null;
        }

        return candidates.reduce(function (latest, current) {
            return Number(current.id || 0) > Number((latest || {}).id || 0) ? current : latest;
        }, null);
    }

    function setSearchableSelectValue(name, value, label) {
        var $hidden = $('#' + name);
        var $button = $('#' + name + '_search');
        var $text = $button.find('span:first');

        if (!$hidden.length || !$button.length) {
            return;
        }

        $hidden.val(value).trigger('change');
        $text.text(label || '');
        $text.removeClass('text-slate-400').addClass('text-slate-800');

        prependSearchableOption(name, value, label);
    }

    function prependSearchableOption(name, value, label) {
        var $root = $('#' + name).closest('[x-data]');
        var $list = $root.find('.max-h-64').first();
        var safeValue = safeAttrValue(value);

        if (!$list.length || !value || $list.find('[data-option-value="' + safeValue + '"]').length) {
            return;
        }

        $list.prepend(
            '<button type="button" class="js-searchable-select-option block w-full px-4 py-3 text-sm text-left transition border-b border-slate-100 hover:bg-slate-50 text-slate-700" ' +
            'data-target-name="' + safeAttrValue(name) + '" ' +
            'data-option-value="' + safeValue + '" ' +
            'data-option-label="' + safeAttrValue(label) + '">' +
            safeAttrValue(label) +
            '</button>'
        );
    }

    $(document).on('click', '.js-searchable-select-option', function () {
        var $option = $(this);
        var name = $option.data('target-name');
        var value = $option.data('option-value');
        var label = $option.data('option-label');

        setSearchableSelectValue(name, value, label);
        $option.closest('[x-data]').trigger('click.outside');
    });

    function appendOrSelectContactoOption(persona) {
        if (!persona || !persona.id) {
            return;
        }

        var optionValue = String(persona.id);
        var optionLabel = optionValue + '-' + (persona.nombres || '') + ' ' + (persona.apellidos || '');
        var $select = $('#contactos_id');

        if (!$select.find('option[value="' + safeAttrValue(optionValue) + '"]').length) {
            $select.append('<option value="' + safeAttrValue(optionValue) + '">' + safeAttrValue(optionLabel.trim()) + '</option>');
        }

        $select.val(optionValue).trigger('change');
    }

    function buildQuickRegisterField(label, id, value, type) {
        return '' +
            '<div class="mb-3">' +
                '<label for="' + id + '" class="block mb-1 text-sm font-medium text-gray-700">' + label + '</label>' +
                '<input type="' + (type || 'text') + '" id="' + id + '" class="w-full px-3 py-2 transition border border-gray-300 rounded-lg shadow-sm focus:border-blue-600 focus:outline-none" value="' + safeAttrValue(value || '') + '">' +
            '</div>';
    }

    function buildQuickClientForm() {
        return '' +
            '<form class="quick-register-form">' +
                buildQuickRegisterField('Razon Social', 'qr_cliente_razon_social', '') +
                buildQuickRegisterField('RUC', 'qr_cliente_ruc_dni', '') +
                buildQuickRegisterField('Direccion', 'qr_cliente_direccion', '') +
                buildQuickRegisterField('Correo', 'qr_cliente_correo', '', 'email') +
                buildQuickRegisterField('Celular', 'qr_cliente_celular', '') +
                buildQuickRegisterField('Telefono', 'qr_cliente_telefono', '') +
            '</form>';
    }

    function buildQuickContactoForm() {
        return '' +
            '<form class="quick-register-form">' +
                '<div class="mb-3 text-sm text-slate-500">Cliente seleccionado: <strong>' + safeAttrValue(getSelectedEmpresaLabel() || 'Sin seleccionar') + '</strong></div>' +
                buildQuickRegisterField('Nombres', 'qr_contacto_nombres', '') +
                buildQuickRegisterField('Apellidos', 'qr_contacto_apellidos', '') +
                buildQuickRegisterField('Cargo', 'qr_contacto_cargo', '') +
                buildQuickRegisterField('Correo', 'qr_contacto_correo', '', 'email') +
                buildQuickRegisterField('Celular', 'qr_contacto_celular', '') +
                buildQuickRegisterField('Telefono', 'qr_contacto_telefono', '') +
            '</form>';
    }

    function buildQuickProductoForm() {
        return '' +
            '<form class="quick-register-form">' +
                buildQuickRegisterField('Numero de Parte', 'qr_producto_numero_parte', '') +
                buildQuickRegisterField('Producto', 'qr_producto_nombre', '') +
                buildQuickRegisterField('Descripcion', 'qr_producto_descripcion', '') +
            '</form>';
    }

    function abrirModalRegistroCliente() {
        $.confirm({
            title: 'Registrar cliente',
            content: buildQuickClientForm(),
            type: 'blue',
            typeAnimated: true,
            boxWidth: '640px',
            useBootstrap: false,
            buttons: {
                guardar: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        registrarClienteRapido(this);
                        return false;
                    }
                },
                cancel: {
                    text: 'Cerrar',
                    action: function () {}
                }
            }
        });
    }

    function registrarClienteRapido(modal) {
        var payload = {
            _token: getCsrfToken(),
            razon_social: $('#qr_cliente_razon_social').val(),
            ruc_dni: $('#qr_cliente_ruc_dni').val(),
            direccion: $('#qr_cliente_direccion').val(),
            correo: $('#qr_cliente_correo').val(),
            celular: $('#qr_cliente_celular').val(),
            telefono: $('#qr_cliente_telefono').val(),
            tipos_empresas_id: 2
        };

        if (!payload.razon_social) {
            toastr.error('Ingrese la razon social del cliente.');
            return;
        }

        $.ajax({
            type: 'post',
            url: '/storeCliente',
            data: payload,
            beforeSend: function () {
                modal.showLoading(true);
                setConfirmLoadingMessage(modal, 'Guardando...');
            },
            success: function (response) {
                if (response.state !== 1) {
                    toastr.error(response.error || 'No se pudo registrar el cliente.');
                    return;
                }

                var cliente = pickCreatedRecord(response.clientes, function (item) {
                    return String(item.razon_social || '') === String(payload.razon_social || '') &&
                        String(item.ruc_dni || '') === String(payload.ruc_dni || '');
                });

                if (!cliente) {
                    toastr.error('El cliente se registro, pero no se pudo seleccionar en el detalle.');
                    return;
                }

                setSearchableSelectValue('clientes_id', cliente.id, cliente.id + ' - ' + (cliente.ruc_dni || '') + ' - ' + (cliente.razon_social || ''));
                listarContactosPorCliente(cliente.id);
                setConfirmLoadingMessage(modal, 'Guardado...');
                toastr.success(response.message || 'Cliente registrado correctamente.');
                setTimeout(function () {
                    modal.close();
                }, 500);
            },
            error: function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo registrar el cliente.');
            },
            complete: function () {
                modal.hideLoading(true);
            }
        });
    }

    function abrirModalRegistroContacto() {
        if (!getSelectedEmpresaId()) {
            toastr.error('Primero seleccione un cliente para registrar su contacto.');
            return;
        }

        $.confirm({
            title: 'Registrar contacto',
            content: buildQuickContactoForm(),
            type: 'blue',
            typeAnimated: true,
            boxWidth: '640px',
            useBootstrap: false,
            buttons: {
                guardar: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        registrarContactoRapido(this);
                        return false;
                    }
                },
                cancel: {
                    text: 'Cerrar',
                    action: function () {}
                }
            }
        });
    }

    function registrarContactoRapido(modal) {
        var empresaId = getSelectedEmpresaId();
        var payload = {
            _token: getCsrfToken(),
            nombres: $('#qr_contacto_nombres').val(),
            apellidos: $('#qr_contacto_apellidos').val(),
            cargo: $('#qr_contacto_cargo').val(),
            correo: $('#qr_contacto_correo').val(),
            celular: $('#qr_contacto_celular').val(),
            telefono: $('#qr_contacto_telefono').val(),
            empresas_id: empresaId
        };

        if (!empresaId) {
            toastr.error('Primero seleccione un cliente.');
            return;
        }

        if (!payload.nombres) {
            toastr.error('Ingrese el nombre del contacto.');
            return;
        }

        $.ajax({
            type: 'post',
            url: '/storePersona',
            data: payload,
            beforeSend: function () {
                modal.showLoading(true);
                setConfirmLoadingMessage(modal, 'Guardando...');
            },
            success: function (response) {
                if (response.state !== 1) {
                    toastr.error(response.error || 'No se pudo registrar el contacto.');
                    return;
                }

                var persona = pickCreatedRecord(response.personas, function (item) {
                    return String(item.nombres || '') === String(payload.nombres || '') &&
                        String(item.apellidos || '') === String(payload.apellidos || '') &&
                        String(item.correo || '') === String(payload.correo || '');
                });

                if (!persona) {
                    toastr.error('El contacto se registro, pero no se pudo seleccionar en el detalle.');
                    return;
                }

                appendOrSelectContactoOption(persona);
                setConfirmLoadingMessage(modal, 'Guardado...');
                toastr.success(response.message || 'Contacto registrado correctamente.');
                setTimeout(function () {
                    modal.close();
                }, 500);
            },
            error: function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo registrar el contacto.');
            },
            complete: function () {
                modal.hideLoading(true);
            }
        });
    }

    function abrirModalRegistroProducto() {
        $.confirm({
            title: 'Registrar producto',
            content: buildQuickProductoForm(),
            type: 'blue',
            typeAnimated: true,
            boxWidth: '640px',
            useBootstrap: false,
            buttons: {
                guardar: {
                    text: 'Guardar',
                    btnClass: 'btn-blue',
                    action: function () {
                        registrarProductoRapido(this);
                        return false;
                    }
                },
                cancel: {
                    text: 'Cerrar',
                    action: function () {}
                }
            }
        });
    }

    function registrarProductoRapido(modal) {
        var payload = {
            _token: getCsrfToken(),
            numero_parte: $('#qr_producto_numero_parte').val(),
            producto: $('#qr_producto_nombre').val(),
            descripcion: $('#qr_producto_descripcion').val(),
            unidades_medidas_id: 1,
            marcas_id: 1
        };

        if (!payload.producto) {
            toastr.error('Ingrese el nombre del producto.');
            return;
        }

        $.ajax({
            type: 'post',
            url: '/storeProducto',
            data: payload,
            beforeSend: function () {
                modal.showLoading(true);
                setConfirmLoadingMessage(modal, 'Guardando...');
            },
            success: function (response) {
                if (response.state !== 1) {
                    toastr.error(response.error || 'No se pudo registrar el producto.');
                    return;
                }

                var producto = pickCreatedRecord(response.productos, function (item) {
                    return String(item.producto || '') === String(payload.producto || '') &&
                        String(item.numero_parte || '') === String(payload.numero_parte || '');
                });

                if (!producto) {
                    toastr.error('El producto se registro, pero no se pudo seleccionar en el detalle.');
                    return;
                }

                var productoLabel = producto.id + ' - ' + (producto.numero_parte || '') + ' - ' + (producto.producto || '');
                var $productoSelect = $('#productos_id');
                if ($productoSelect.length) {
                    if ($productoSelect.find('option[value="' + producto.id + '"]').length === 0) {
                        $productoSelect.append(new Option(productoLabel, producto.id, false, false));
                    }
                    $productoSelect.val(String(producto.id));
                }
                setConfirmLoadingMessage(modal, 'Guardado...');
                toastr.success(response.message || 'Producto registrado correctamente.');
                setTimeout(function () {
                    modal.close();
                    agregarCotizacionProducto();
                }, 500);
            },
            error: function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.error) || 'No se pudo registrar el producto.');
            },
            complete: function () {
                modal.hideLoading(true);
            }
        });
    }

    window.addEventListener('searchable-select-updated', function(event) {
        var detail = event.detail || {};
        var target = document.getElementById(detail.name);

        if (!target) {
            return;
        }

        target.value = detail.value || '';

        // En el selector custom (Livewire), el valor de producto llega por evento;
        // llamamos directamente y evitamos disparar doble insercion.
        if (detail.name === 'productos_id' && detail.value) {
            agregarCotizacionProducto();
            return;
        }

        $(target).trigger('change');

        if (detail.name === 'clientes_id') {
            listarContactosPorCliente(detail.value || '');
        }
    });

    function listarContactosPorCliente(clientes_id) {
        // Limpia opciones mientras se recarga.
        $("#contactos_id").html('<option value="">-SELECCIONAR-</option>').val('').trigger('change');

        if (!clientes_id) {
            return;
        }

        $.ajax({
            type: "post",
            url: "/listPersona",
            data: {
                '_token': $('input[name=_token]').val(),
                'empresas_id': clientes_id,
            },
            success: function (response) {
                var personas = response.personas || [];
                var listaContactos = personas.map(function (persona) {
                    return '<option value="'+persona.id+'">'+persona.id+'-'+persona.nombres+' '+persona.apellidos+'</option>';
                });
                $("#contactos_id").html('<option value="">-SELECCIONAR-</option>'+listaContactos.join(''));
                $("#contactos_id").val('').trigger('change');
            },
            error: function () {
                toastr.error('No se pudo cargar los contactos del cliente seleccionado.');
            }
        });
    }

    function safeAttrValue(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function renderCotizacionProductosRows(cotizacionesproductos) {
        return (cotizacionesproductos || []).map(function (cotizacionproducto, index) {
            return renderCotizacionProductoRow(cotizacionproducto, index + 1);
        }).join('');
    }

    function selectorProveedorCotizado(line) {
        if (!window.COTIZACION_PROVEEDORES) return '';
        return '<label class="ergo-field-label" for="proveedorcotizado' + line.id + '">Proveedor cotizado</label>' +
            '<select class="ergo-field-input" id="proveedorcotizado' + line.id + '" onchange="actualizarCotizacionProducto(' + line.id + ')">' +
            '<option value="">Sin proveedor registrado</option>' + window.COTIZACION_PROVEEDORES.map(function (supplier) {
                return '<option value="' + supplier.id + '"' + (String(line.proveedores_id) === String(supplier.id) ? ' selected' : '') + '>' + safeAttrValue(supplier.razon_social) + '</option>';
            }).join('') + '</select>';
    }

    function renderCotizacionProductoRow(cotizacionproducto, index) {
            var cantidad = (cotizacionproducto.cantidad !== null && cotizacionproducto.cantidad !== undefined) ? cotizacionproducto.cantidad : '';
            var costo = (cotizacionproducto.costo !== null && cotizacionproducto.costo !== undefined) ? cotizacionproducto.costo : '';
            var margen = (cotizacionproducto.margen_ganancia !== null && cotizacionproducto.margen_ganancia !== undefined) ? cotizacionproducto.margen_ganancia : '';
            var precio = (cotizacionproducto.precio !== null && cotizacionproducto.precio !== undefined) ? cotizacionproducto.precio : '';
            var importe = (cotizacionproducto.importe_subtotal !== null && cotizacionproducto.importe_subtotal !== undefined) ? cotizacionproducto.importe_subtotal : '';
            var stock = (cotizacionproducto.stock !== null && cotizacionproducto.stock !== undefined) ? cotizacionproducto.stock : '';
            var descripcion = safeAttrValue(cotizacionproducto.descripcion_producto || '');
            var i = index;

            return '<tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-field-input ergo-disabled" id="descripcion'+cotizacionproducto.id+'" value="'+descripcion+'" onchange="actualizarCotizacionProducto('+cotizacionproducto.id+')"/></p>' + selectorProveedorCotizado(cotizacionproducto) + '</td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-field-input" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="programarActualizacionCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.00001" class="w-full ergo-field-input" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1"><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" step="0.01" class="w-full ergo-field-input" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1">'+
                            '<div class="ergo-action-group">'+
                                '<button class="ergo-icon-btn" onclick="actualizarCotizacionProducto('+cotizacionproducto.id+');" title="Guardar cambios"><i class="fi fi-rr-disk"></i></button>'+
                                '<button class="ergo-icon-btn" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');" title="Agregar comentario"><i class="fi fi-rr-comment-alt"></i></button>'+
                                '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');" title="Eliminar producto"><i class="fi fi-rr-trash"></i></button>'+
                            '</div>'+
                        '</td>'+
                    '</tr>';
    }

    function roundTo(num, decimals) {
        var factor = Math.pow(10, decimals || 0);
        return Math.round((Number(num) + Number.EPSILON) * factor) / factor;
    }

    //FUNCIONES DE COTIZACION
    function abrirCotizacion(id) {
        window.open('/detalleCotizacion/'+id);
    }
    
    //COPIAR
    function copiarCotizacion(id) { 
        var cotizaciones_id=id;
        var oportunidades_id=id;
        $.ajax({
            type: "post",
            url: "/copyCotizacion",
            data: {
                '_token': $('input[name=_token]').val(),
                'cotizaciones_id': cotizaciones_id,
                'oportunidades_id': oportunidades_id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                    //$('#productos_id').val('-SELECCIONAR-').attr("selected:selected");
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
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="abrirCotizacion('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button>  <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button><button class="ml-4" onclick="copiarCotizacion('+oportunidad.id +');"><i class="fi fi-rr-duplicate"></i></button></p></td>'+
                                '</tr>';
                    });
                    $("#listaCotizaciones").html(listaOportunidad);
                    abrirCotizacion(response.cotizacion.id);
                }else{
                    toastr.success(response.error);
                }
            }
        });
    }

    //CREAR
    $(document).on('click','#btnNuevaCotizacion',function(){
        console.log('click en btn nueva cotizacion');
        nuevaCotizacion();
    });
    function nuevaCotizacion(){
        $("#cotizaciones").addClass("hidden");
        $("#nuevacotizacion").removeClass("hidden");
    }

    $(document).on('click','#btnGuardarCotizacion',function(){
        console.log('click en btn nueva cotizacion');
        guardarCotizacion();
    });

    $(document).on('click', '#btnVolverListadoCotizacion', function() {
        volverListadoCotizacion();
    });

    function guardarCotizacion(){
        var clientes_id = $("#clientes_id").val();
        var descripcion = $("#descripcion").val();
        var contactos_id = $("#contactos_id").val();
        var monedas_id = $("#monedas_id").val();
        var formas_pago_id = $("#formas_pago_id").val();
        var ejecutiva_ventas_id = $("#ejecutiva_ventas_id").val();
        console.log(monedas_id);
        $.ajax({
            type: "post",
            url: "/storeCotizacion",
            data: {
                '_token': $('input[name=_token]').val(),
                'descripcion': descripcion,
                'clientes_id': clientes_id,
                'contactos_id': contactos_id,
                'monedas_id': monedas_id,
                'formas_pago_id': formas_pago_id,
                'ejecutiva_ventas_id': ejecutiva_ventas_id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);

                    // Vuelve al listado y lo recarga desde el backend con el partial actual.
                    $("#cotizaciones").removeClass("hidden");
                    $("#nuevacotizacion").addClass("hidden");
                    limpiarFormularioNuevaCotizacion();
                    $("#buscadorcotizaciones").val('');
                    buscarCotizacion();
                }else{
                    toastr.error(response.error || 'No se pudo registrar la cotizacion.');
                }
            },
            error: function (xhr) {
                var message = 'No se pudo registrar la cotizacion.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                toastr.error(message);
            }
        });
    }
    
    $(document).on('click','#btnCancelarCotizacion',function(){
        volverListadoCotizacion();
    });

    function volverListadoCotizacion() {
        $("#cotizaciones").removeClass("hidden");
        $("#nuevacotizacion").addClass("hidden");
        limpiarFormularioNuevaCotizacion();
    }

    function limpiarFormularioNuevaCotizacion() {
        $("#descripcion").val('');
        $("#cotizacionesproductos_id").val('');

        $("#contactos_id").val('').trigger('change');
        $("#formas_pago_id").val('').trigger('change');
        $("#monedas_id").val('').trigger('change');
        $("#ejecutiva_ventas_id").val('').trigger('change');

        $("#clientes_id").val('');
        $("#clientes_id_search span:first").text('Selecciona una empresa');
        $("#clientes_id_search span:first").removeClass('text-slate-800').addClass('text-slate-400');
    }
    
    //ACTUALIZAR
    $(document).on('click','#btnActualizarCotizacion',function(){
        console.log('click en btn actualizar cotizacion');
        actualizarCotizacion();
    });

    function actualizarCotizacion() { 
        var cotizaciones_id = $("#cotizaciones_id").val();
        var oportunidades_id = $('#preview_oportunidad_id').length ? $('#preview_oportunidad_id').val() : cotizaciones_id;
        var clientes_id = $("#clientes_id").val();
        var descripcion = $("#descripcion").val();
        var contactos_id = $("#contactos_id").val();
        var monedas_id = $("#monedas_id").val();
        var estados_id = $("#estados_id").val();
        var formas_pago_id = $("#formas_pago_id").val();
        var ejecutiva_ventas_id = $("#ejecutiva_ventas_id").val();
        console.log(monedas_id);
        $.ajax({
            type: "post",
            url: "/updateCotizacion",
            data: {
                '_token': $('input[name=_token]').val(),
                'cotizaciones_id': cotizaciones_id,
                'oportunidades_id': oportunidades_id,
                'descripcion': descripcion,
                'clientes_id': clientes_id,
                'contactos_id': contactos_id,
                'estados_id': estados_id,
                'monedas_id': monedas_id,
                'formas_pago_id': formas_pago_id,
                'ejecutiva_ventas_id': ejecutiva_ventas_id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                    //$('#productos_id').val('-SELECCIONAR-').attr("selected:selected");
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
                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="abrirCotizacion('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button>  <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button><button class="ml-4" onclick="copiarCotizacion('+oportunidad.id +');"><i class="fi fi-rr-duplicate"></i></button></p></td>'+
                                '</tr>';
                    });
                    $("#listaCotizaciones").html(listaOportunidad);
                }else{
                    toastr.success(response.error);
                }
            }
        });
    }
    
    //ELIMINAR
    function eliminarCotizacion(id) {
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar la cotizacionseleccionada seleccionada?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            type: "post",
                            url: "/deleteCotizacion",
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
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.numero+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-left text-gray-900 whitespace-no-wrap">'+oportunidad.razon_social+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.descripcion+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.created_at+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+oportunidad.estado+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><button class="mr-4" onclick="abrirCotizacion('+oportunidad.id+');"><i class="fi fi-rr-eye"></i></button>  <button class="ml-4" onclick="eliminarOportunidad('+oportunidad.id+');"><i class="fi fi-rr-trash"></i></button><button class="ml-4" onclick="copiarCotizacion('+oportunidad.id +');"><i class="fi fi-rr-duplicate"></i></button></p></td>'+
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
    function limpiarBuscadorCotizacion(){
        $("#buscadorcotizaciones").val('');
        buscarCotizacion();
    }

    //VISTA PREVIA
    $(document).on('click','#btnVistaPreviaCotizacion',function(){
        console.log('click en btn vista previa cotizacion');
        vistaPreviaCotizacion();
    });

    function vistaPreviaCotizacion(){
        var cotizaciones_id = $('#preview_cotizacion_id').length ? $('#preview_cotizacion_id').val() : $('#cotizaciones_id').val();
        var oportunidad_id = $('#preview_oportunidad_id').length ? $('#preview_oportunidad_id').val() : cotizaciones_id;
        if (!cotizaciones_id || !oportunidad_id) {
            toastr.error('Guarde la cotización antes de abrir la vista previa.');
            return;
        }
        window.open('/vistaPreviaCotizacion/'+oportunidad_id+'/'+cotizaciones_id);
    }

    //ENVIAR POR CORREO
    $(document).on('click','#btnEnviarCotizacion',function(){
        console.log('click en btn enviar cotizacion');
        enviarCotizacion();
    });

    function enviarCotizacion() {
        var cotizaciones_id=$('#cotizaciones_id').val();
        var oportunidad_id = $('#preview_oportunidad_id').length ? $('#preview_oportunidad_id').val() : cotizaciones_id;
        $.confirm({
            title: 'Enviar Cotización',
            content: '¿Esta seguro de cotización actual a cliente?',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-blue',
                    action: function () {
                        $.ajax({
                            type: "post",
                            url: "/sendCotizacion",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'cotizaciones_id': cotizaciones_id,
                                'oportunidad_id': oportunidad_id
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
                },
                cancel: function () {
                    //close
                },
            }
        }); 
    }

    //ORDEN DE VENTA
    $(document).on('click','#btnOrdenVenta',function(){
        console.log('click en btn orden de venta');
        ordenVenta();
    });
    
    function ordenVenta() {
        $.ajax({
            type: "post",
            url: "/formOrdenVenta",
            data: {
                '_token': $('input[name=_token]').val(),
                'cotizacion_id': $("#cotizaciones_id").val(),
            } ,
            beforeSend: function(){
                $(".spinner-load").css("display", "flex");
            },
            success: function(data){
                $(".spinner-load").css("display", "none");
                console.log(data.ordenventa);
                if(data.ordenventa==null){
                    $.confirm({
                        title: 'Información',
                        content: '<div id="div_formulario_orden_venta"></div>',
                        closeIcon: true,
                        closeIconClass: 'fa fa-close',
                        type: 'blue',
                        typeAnimated: true,
                        buttons: {        
                            formSubmit: {
                                text: 'Aceptar',
                                btnClass: 'btn-blue',
                                action: function () {
                                    var cotizacion = this.$content.find('#cotizaciones_id').val();
                                    var numero = this.$content.find('#numero_orden_compra').val();
                                    var archivo = this.$content.find('#archivo_orden_compra').val();
                                    var direccion = this.$content.find('#direccion_entrega').val();
                                    if(!cotizacion || !numero || !archivo || !direccion){
                                        $.alert('Llenar campos obligatorios.');
                                        return false;
                                    }
                                    var formData = new FormData(document.getElementById("storeOrdenVenta"));
                                    var orderModal = this;
                                    if (orderModal.savingOrder) return false;
                                    orderModal.savingOrder = true;
                                    orderModal.$$formSubmit.prop('disabled', true);
                                    $.ajax({
                                        type: "post",
                                        url: "/storeOrdenVenta",
                                        dataType: "json",
                                        headers: { 'Accept': 'application/json' },
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        success: function (response) {
                                            if (response.state==1) {
                                                toastr.success(response.message);
                                                $.alert('La orden de venta fue creada con la OC: ' + numero);
                                                $('#estados_id').val(response.estado_aprobado_id);
                                                orderModal.close();
                                            }else{
                                                toastr.success(response.error);
                                            }
                                        },
                                        error: function (xhr, status) {
                                            var errors = xhr.responseJSON && xhr.responseJSON.errors;
                                            var message;
                                            if (xhr.status === 401 || xhr.status === 419) {
                                                message = 'Tu sesión venció. Recarga la página, inicia sesión nuevamente y vuelve a seleccionar el archivo de la OC.';
                                            } else if (xhr.status === 413) {
                                                message = 'El servidor rechazó el tamaño del archivo. Selecciona una OC de hasta 10 MB; si persiste, solicita revisar el límite de subida del servidor.';
                                            } else if (xhr.status === 422 && errors) {
                                                message = Object.values(errors).flat().join(' ');
                                            } else if (status === 'parsererror' && xhr.status === 200) {
                                                message = 'El servidor devolvió una página en lugar de la confirmación. Recarga la página y comprueba que tu sesión siga activa.';
                                            } else if (xhr.status === 0) {
                                                message = 'No hubo respuesta del servidor. Comprueba tu conexión y revisa si la orden se creó antes de volver a intentar.';
                                            } else {
                                                message = 'No se pudo registrar la orden de venta (HTTP ' + xhr.status + '). Solicita al administrador revisar storage/logs/laravel.log.';
                                            }
                                            toastr.error(message);
                                        },
                                        complete: function () {
                                            orderModal.savingOrder = false;
                                            orderModal.$$formSubmit.prop('disabled', false);
                                        }
                                    });
                                    return false;
                                }
                            },
                            cancel: function () {
                                //close
                            },
                        },
                        onContentReady: function () {
                            $('#div_formulario_orden_venta').html(data.view);
                        }
                    });
                }else{
                    $.confirm({
                        title: 'Información',
                        content:    '<div id="div_formulario_orden_venta"></div>',
                        closeIcon: true,
                        closeIconClass: 'fa fa-close',
                        type: 'blue',
                        typeAnimated: true,
                        buttons: {   
                            cancel: function () {
                                //close
                            },
                        },
                        onContentReady: function () {
                            $('#div_formulario_orden_venta').html(data.view);
                        }
                    });
                }
            },
        });

        
    }

    //FUNCIONES DE COTIZACION PRODUCTO
    var isAddingCotizacionProducto = false;
    var isResettingProductoSelect = false;
    var queuedProductoSelection = null;

    $(document).on('change select2:select', '#productos_id', function(){
        queueAgregarCotizacionProducto($(this).val());
    });

    function queueAgregarCotizacionProducto(productoId) {
        if (isResettingProductoSelect || !productoId) {
            return;
        }

        productoId = String(productoId);

        if (queuedProductoSelection === productoId) {
            return;
        }

        queuedProductoSelection = productoId;

        setTimeout(function () {
            var selectedProductoId = String($('#productos_id').val() || '');

            if (selectedProductoId === productoId) {
                agregarCotizacionProducto();
            }

            queuedProductoSelection = null;
        }, 0);
    }

    function resetProductoSelect() {
        var $productoSelect = $("#productos_id");

        if (!$productoSelect.length) {
            return;
        }

        isResettingProductoSelect = true;
        $productoSelect.val(null).trigger('change');

        setTimeout(function () {
            isResettingProductoSelect = false;
            queuedProductoSelection = null;
        }, 0);
    }
    
    function agregarCotizacionProducto() {
        var cotizaciones_id=$('#cotizaciones_id').val();
        var productos_id=$('#productos_id').val();
        var $listaCotizacionesProductos = $("#listaCotizacionesProductos");
        var currentRows = $listaCotizacionesProductos.children('tr').length;

        if (!cotizaciones_id || !productos_id) {
            return;
        }

        if (isAddingCotizacionProducto) {
            return;
        }

        isAddingCotizacionProducto = true;

        $.ajax({
            type: "post",
            url: "/storeCotizacionProducto",
            data: {
                '_token': $('input[name=_token]').val(),
                'cotizaciones_id': cotizaciones_id,
                'productos_id': productos_id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                    $listaCotizacionesProductos.append(
                        renderCotizacionProductoRow(response.cotizacionproducto, currentRows + 1)
                    );

                    // Limpia el selector sin volver a disparar el flujo de agregado.
                    resetProductoSelect();
                }else{
                    toastr.error(response.error || 'No se pudo agregar el producto.');
                }
            },
            error: function (xhr) {
                var message = 'No se pudo agregar el producto a la cotizacion.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                toastr.error(message);
            },
            complete: function () {
                isAddingCotizacionProducto = false;
            }
        });
    }

     //EDITAR
     function editarCotizacionProducto(valor) {
        //$("#cargarproductos").addClass("hidden");
        //$("#editarcotizacionproductos").removeClass("hidden");
        
    }
     
    //ACTUALIZAR
    /*$(document).on('click','#btnActualizarOrdenVenta',function(){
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
    });*/

    /*var _timer, _timeOut = 600000000000000000000000000000; 
    function actualizarCotizacionProducto(id){
        setTimeout(_actualizarCotizacionProducto(id),_timeOut);    
    }*/

    var cotizacionProductoTimers = {};
    var cotizacionProductoSaving = {};
    var cotizacionProductoVersions = {};

    function numeroCotizacionProducto(selector) {
        var value = parseFloat($(selector).val());
        return isFinite(value) ? value : 0;
    }

    function programarActualizacionCotizacionProducto(id) {
        clearTimeout(cotizacionProductoTimers[id]);
        cotizacionProductoVersions[id] = (cotizacionProductoVersions[id] || 0) + 1;
        cotizacionProductoTimers[id] = setTimeout(function () {
            guardarActualizacionCotizacionProducto(id, cotizacionProductoVersions[id]);
        }, 450);
    }

    function calcularImporteCotizacionProducto(id){
        var cantidad = numeroCotizacionProducto('#cantidad' + id);
        var costo = numeroCotizacionProducto('#costo' + id);
        var importe = numeroCotizacionProducto('#importe' + id);
        var precio = cantidad ? roundTo(importe / cantidad, 5) : 0;
        var margen = costo ? roundTo(((precio - costo) * 100) / costo, 5) : 0;
        $('#margen' + id).val(margen);
        $('#precio' + id).val(precio);
        programarActualizacionCotizacionProducto(id);
    }

    function calcularPrecioCotizacionProducto(id){
        var cantidad = numeroCotizacionProducto('#cantidad' + id);
        var costo = numeroCotizacionProducto('#costo' + id);
        var margen = numeroCotizacionProducto('#margen' + id);
        var precio = roundTo(costo + (costo * margen / 100), 5);
        $('#precio' + id).val(precio);
        $('#importe' + id).val(roundTo(cantidad * precio, 2));
        programarActualizacionCotizacionProducto(id);
    }

    function calcularMargenCotizacionProducto(id){
        var cantidad = numeroCotizacionProducto('#cantidad' + id);
        var costo = numeroCotizacionProducto('#costo' + id);
        var precio = numeroCotizacionProducto('#precio' + id);
        $('#margen' + id).val(costo ? roundTo(((precio - costo) * 100) / costo, 5) : 0);
        $('#importe' + id).val(roundTo(cantidad * precio, 2));
        programarActualizacionCotizacionProducto(id);
    }

    function actualizarCotizacionProducto(id){
        clearTimeout(cotizacionProductoTimers[id]);
        cotizacionProductoVersions[id] = (cotizacionProductoVersions[id] || 0) + 1;
        guardarActualizacionCotizacionProducto(id, cotizacionProductoVersions[id]);
    }

    function guardarActualizacionCotizacionProducto(id, version) {
        if (cotizacionProductoSaving[id]) {
            programarActualizacionCotizacionProducto(id);
            return;
        }

        var cotizacionesId = $('#cotizaciones_id').val();
        if (!cotizacionesId) {
            return;
        }

        cotizacionProductoSaving[id] = true;
        $.ajax({
            type: 'post',
            url: '/updateCotizacionProducto',
            data: {
                _token: getCsrfToken(),
                cotizacionesproducto_id: id,
                cotizaciones_id: cotizacionesId,
                stock: $('#stock' + id).val(),
                cantidad: numeroCotizacionProducto('#cantidad' + id),
                costo: numeroCotizacionProducto('#costo' + id),
                proveedores_id: $('#proveedorcotizado' + id).length ? ($('#proveedorcotizado' + id).val() || null) : undefined,
                margen: numeroCotizacionProducto('#margen' + id)
            },
            error: function (xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'No se pudieron guardar los cambios del producto.');
            },
            complete: function () {
                cotizacionProductoSaving[id] = false;
                // Si el usuario siguió escribiendo mientras guardábamos, se manda
                // una única actualización adicional con el valor más reciente.
                if (version !== cotizacionProductoVersions[id]) {
                    programarActualizacionCotizacionProducto(id);
                }
            }
        });
    }

    //ELIMINAR
    function eliminarCotizacionProducto(id) {
        var cotizaciones_id=$('#cotizaciones_id').val();
        $.confirm({
            title: 'Eliminar',
            content: '¿Esta seguro de eliminar la el producto seleccionada?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            type: "post",
                            url: "/deleteCotizacionProducto",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'cotizaciones_id': cotizaciones_id
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                /*if (response.state==1) {
                                    toastr.success(response.message);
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

                                        return '<tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" value="'+cotizacionproducto.descripcion_producto+'"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="actualizarCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full " style="background: #e7e7e7" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+
                                                        '<button class="ergo-icon-btn" onclick="actualizarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-disk"></i></button>'+
                                                        '<button class="ergo-icon-btn" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-comment-alt"></i></button>'+
                                                        '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-trash"></i></button>'+
                                                    '</p></td>'+
                                                '</tr>';
                                    });
                                    $("#listaCotizacionesProductos").html(renderCotizacionProductosRows(cotizacionesproductos));
                                }else{
                                    toastr.success(response.error);
                                }*/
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

                                        return '<tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" value="'+cotizacionproducto.descripcion_producto+'"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="actualizarCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+
                                                    '<button class="ergo-icon-btn" onclick="actualizarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-disk"></i></button>'+
                                                    '<button class="ergo-icon-btn" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-comment-alt"></i></button>'+
                                                    '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-trash"></i></button>'+
                                                '</p></td>'+
                                            '</tr>';
                                    });
                                    $("#listaCotizacionesProductos").html(renderCotizacionProductosRows(cotizacionesproductos));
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

    //COMENTAR
    function comentarCotizacionProducto(id) {
        var cotizaciones_id=$('#cotizaciones_id').val();
        $.confirm({
            title: 'Agregar Comentario',
            content: '<form><label>Comentario</label><textarea id="comentario'+id+'" class="ergo-field-textarea" rows="4" placeholder="Escribe un comentario"></textarea></form>',
            type: 'blue',
            typeAnimated: true,
            buttons: {
                formSubmit: {
                    text: 'Aceptar',
                    btnClass: 'btn-blue',
                    action: function () {
                        var comentario = $("#comentario"+id).val();
                        $.ajax({
                            type: "post",
                            url: "/comentCotizacionProducto",
                            data: {
                                '_token': $('input[name=_token]').val(),
                                'id': id,
                                'comentario': comentario
                            },
                            //dataType: "dataType",
                            success: function (response) {
                                if (response.state==1) {
                                    toastr.success(response.message);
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

                                        return '<tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" value="'+cotizacionproducto.descripcion_producto+'"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="actualizarCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                                    '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+
                                                        '<button class="ergo-icon-btn" onclick="actualizarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-disk"></i></button>'+
                                                        '<button class="ergo-icon-btn" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-comment-alt"></i></button>'+
                                                        '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-trash"></i></button>'+
                                                    '</p></td>'+
                                                '</tr>';
                                    });
                                    console.log(listaCotizacionProducto);
                                    $("#listaCotizacionesProductos").html(renderCotizacionProductosRows(cotizacionesproductos));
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
    function mostrarCotizacion(id){
        $("#nuevascotizaciones").removeClass("hidden");
        $("#cotizaciones").addClass("hidden");
        $("#cotizaciones_id").val(id);
        $.ajax({
            type: "post",
            url: "/showCotizacionProducto",
            data: {
                '_token': $('input[name=_token]').val(),
                'cotizaciones_id': id,
            },
            //dataType: "dataType",
            success: function (response) {
                if (response.state==1) {
                    toastr.success(response.message);
                        var i=0;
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

                            return '<tr class="ergo-border-top-width tr-ergo ergo-hover-row" id="cotizacionproducto'+cotizacionproducto.id+'">'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white" ><p class="text-center text-gray-900 whitespace-no-wrap">'+i+'</p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full ergo-disabled" style="background: #e7e7e7" value="'+cotizacionproducto.descripcion_producto+'"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="text" class="w-full" style="background: #e7e7e7" id="stock'+cotizacionproducto.id+'" value="'+stock+'" oninput="actualizarCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="cantidad'+cotizacionproducto.id+'" value="'+cantidad+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="costo'+cotizacionproducto.id+'" value="'+costo+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="margen'+cotizacionproducto.id+'" value="'+margen+'" oninput="calcularPrecioCotizacionProducto('+cotizacionproducto.id+');"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full" style="background: #e7e7e7" id="precio'+cotizacionproducto.id+'" value="'+precio+'" onchange="calcularMargenCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap"><input type="number" class="w-full ergo-disabled" style="background: #e7e7e7" id="importe'+cotizacionproducto.id+'" value="'+importe+'" onchange="calcularImporteCotizacionProducto('+cotizacionproducto.id+')"/></p></td>'+
                                        '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  ><p class="text-center text-gray-900 whitespace-no-wrap">'+
                                            '<button class="ergo-icon-btn" onclick="actualizarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-disk"></i></button>'+
                                            '<button class="ergo-icon-btn" onclick="comentarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-comment-alt"></i></button>'+
                                            '<button class="ergo-icon-btn ergo-icon-btn-danger" onclick="eliminarCotizacionProducto('+cotizacionproducto.id+');"><i class="fi fi-rr-trash"></i></button>'+
                                        '</p></td>'+
                                    '</tr>';
                        });
                    $("#listaCotizacionesProductos").html(renderCotizacionProductosRows(cotizacionesproductos));
                }else{
                    toastr.success(response.error);
                }
            }
        });
    }
