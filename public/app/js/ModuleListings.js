(function ($) {
    'use strict';

    var listings = [
        ['Clientes', 'cliente', 'Cliente'],
        ['Productos', 'productos', 'Producto'],
        ['Proveedores', 'proveedor', 'Proveedor'],
        ['Marcas', 'marcas', 'Marca'],
        ['UnidadesMedidas', 'unidadesmedidas', 'UnidadMedida'],
        ['Oportunidades', 'oportunidad', 'Oportunidad'],
        ['OrdenVenta', 'ordenventa', 'OrdenVenta'],
        ['OrdenCompra', 'ordencompra', 'OrdenCompra'],
        ['Cotizaciones', 'cotizaciones', 'Cotizacion']
    ];

    listings.forEach(function (config) {
        var module = config[0];
        if (document.querySelector('[data-livewire-module="' + module + '"]')) {
            window['buscar' + config[2]] = function () {
                var element = document.querySelector('[data-livewire-module="' + module + '"]');
                var wire = window.Livewire.find(element.getAttribute('wire:id'));
                wire.set('search', ($('#buscador' + config[1]).val() || '').trim());
            };
            return;
        }
        var input = '#buscador' + config[1];
        var pagination = '#paginacion' + module;
        var table = module === 'OrdenVenta' ? '#listaOrdenVenta' : '#tabla' + module;
        var page = 1;
        var request;
        var timer;
        var version = 0;
        var searchOnBlur = module === 'Clientes' || module === 'Cotizaciones';
        var dirty = false;
        var clearSelector = '#limpiarbuscador' + config[1] + ', [data-listing-clear="' + module + '"]';
        var searchSelector = '[data-listing-search="' + module + '"]';

        function load(nextPage) {
            if (!$(table).length) return;
            clearTimeout(timer);
            dirty = false;
            var currentVersion = ++version;
            if (request) request.abort();
            var data = { search: ($(input).val() || '').trim(), page: nextPage || 1 };
            if (module === 'OrdenVenta' || module === 'OrdenCompra') {
                ['estado', 'proveedor_id', 'desde', 'hasta'].forEach(function (filter) {
                    var value = $('#filtro' + filter + module).val();
                    if (value) data[filter] = value;
                });
            }
            var quotation = module === 'Cotizaciones';
            var client = module === 'Clientes';
            if (quotation || client) {
                data.termino = data.search;
                data._token = $('meta[name=csrf-token]').attr('content') || $('input[name=_token]').val();
            }
            $(table).attr('aria-busy', 'true');
            request = $.ajax({
                url: quotation ? '/searchCotizacion' : (client ? '/searchCliente' : '/' + module),
                type: quotation || client ? 'POST' : 'GET',
                dataType: 'json',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                data: data
            }).done(function (response) {
                if (currentVersion !== version) return;
                if (response.state !== 1) {
                    toastr.error('No se pudo cargar el listado.');
                    return;
                }
                if (response.page) {
                    load(response.page);
                    return;
                }
                page = data.page;
                $(table).html(response.tabla);
                $(pagination).html(response.paginacion);
            }).fail(function (xhr, status) {
                if (currentVersion !== version) return;
                if (status !== 'abort') {
                    dirty = true;
                    var message = 'No se pudo cargar el listado. Intente nuevamente.';
                    if (xhr.status === 401 || xhr.status === 419) {
                        message = 'La sesión ha vencido. Recargue la página e inicie sesión nuevamente.';
                    } else if (status === 'parsererror') {
                        message = 'El servidor no devolvió el listado en el formato esperado. Recargue la página.';
                    } else if (xhr.status >= 400) {
                        message = 'No se pudo cargar el listado (HTTP ' + xhr.status + ').';
                    }
                    toastr.error(message);
                }
            }).always(function () {
                if (currentVersion === version) $(table).removeAttr('aria-busy');
            });
        }

        window['buscar' + config[2]] = function () { load(1); };
        if (module === 'OrdenVenta' || module === 'OrdenCompra') {
            $(document).on('change', '.js-order-filters[data-module="' + module + '"] select, .js-order-filters[data-module="' + module + '"] input', function () { load(1); });
        }
        $(document).on('click', pagination + ' a', function (event) {
            event.preventDefault();
            load(Number(new URL(this.href, window.location.href).searchParams.get('page')) || 1);
        });
        $(document).on('keydown', input, function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                if (!searchOnBlur) load(1);
            }
        });
        if (searchOnBlur) {
            $(document).on('focusout', input, function () {
                if (dirty) load(1);
            });
            // Keep focus on the input when clicking its buttons, so blur does not
            // issue a request immediately before the search or clear action.
            $(document).on('mousedown', clearSelector + ', ' + searchSelector, function (event) {
                event.preventDefault();
            });
        }
        $(document).on('click', searchSelector, function () { load(1); });
        $(document).on('input', input, function () {
            // Invalidate an older response as soon as the search term changes.
            ++version;
            dirty = true;
            if (request) request.abort();
            clearTimeout(timer);
            $(table).removeAttr('aria-busy');
            if (!searchOnBlur) timer = setTimeout(function () { load(1); }, 300);
        });
        $(document).on('click', clearSelector, function () {
            $(input).val('');
            load(1);
        });
        $(document).ajaxSuccess(function (event, xhr, settings, response) {
            var path = new URL(settings.url, window.location.href).pathname;
            if (response && response.state === 1 &&
                new RegExp('^/(store|update|delete)' + config[2] + '$').test(path)) {
                load(page);
            }
        });
    });
})(jQuery);
