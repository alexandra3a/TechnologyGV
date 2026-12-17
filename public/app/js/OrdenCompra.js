(function (root) {
    'use strict';
    function money(value) { return Math.round((value + Number.EPSILON) * 100) / 100; }
    function amounts(quantity, cost) {
        quantity = Number(quantity); cost = Number(cost);
        if (!Number.isFinite(quantity) || !Number.isFinite(cost) || quantity < 0 || cost < 0) {
            return { subtotal: 0, tax: 0, total: 0 };
        }
        var subtotal = money(quantity * cost);
        var tax = money(subtotal * 0.18);
        return { subtotal: subtotal, tax: tax, total: money(subtotal + tax) };
    }
    function totals(lines) {
        return lines.reduce(function (result, line) {
            var amount = amounts(line.cantidad, line.costo);
            result.subtotal = money(result.subtotal + amount.subtotal);
            result.tax = money(result.tax + amount.tax);
            result.total = money(result.total + amount.total);
            return result;
        }, { subtotal: 0, tax: 0, total: 0 });
    }
    if (typeof module === 'object' && module.exports) {
        module.exports = { amounts: amounts, totals: totals };
        return;
    }
    var $ = root.jQuery;
    var selected = new Map();
    var pendingRequest;
    var pendingVersion = 0;
    var pendingTimer;
    var saving = false;
    var supplierRequest;
    var supplierVersion = 0;
    var supplierAccounts = [];

    function displayBankAccount() {
        var account = supplierAccounts.find(function (item) { return String(item.id) === String($('#purchase-bank-account').val()); });
        $('#purchase-account').val(account ? account.numero_cuenta : '');
        $('#purchase-bank').val(account ? account.banco : '');
        $('#purchase-cci').val(account ? account.cci : '');
    }

    function loadSupplierData(clearContact) {
        var supplier = $('#purchase-supplier').val() || $('#purchase-supplier-id').val();
        var currency = $('#purchase-currency').val() || $('#purchase-currency-id').val();
        var version = ++supplierVersion;
        if (supplierRequest) supplierRequest.abort();
        supplierAccounts = [];
        $('#purchase-contact-options').empty();
        if (clearContact) $('#purchase-contact').val('');
        var $accounts = $('#purchase-bank-account');
        $accounts.empty().append(new Option('Selecciona proveedor y moneda', '')).prop('required', false).prop('disabled', true);
        if ($accounts.length) displayBankAccount();
        if (!supplier) { $('#purchase-bank-status').text(''); return; }
        $('#purchase-bank-status').text('Cargando cuentas bancarias...');
        supplierRequest = ($.technologyRequest || $.ajax)({ url: '/Proveedores/' + encodeURIComponent(supplier) + '/datos-compra', dataType: 'json', data: currency ? { moneda_id: currency } : {} })
            .done(function (response) {
                if (version !== supplierVersion) return;
                (response.contactos || []).forEach(function (person) { $('#purchase-contact-options').append(new Option(person.nombre, person.nombre)); });
                supplierAccounts = response.cuentas || [];
                $accounts.empty().append(new Option('Selecciona una cuenta bancaria', ''));
                supplierAccounts.forEach(function (account) {
                    $accounts.append(new Option(account.banco + ' · ' + account.numero_cuenta, account.id));
                });
                $accounts.prop('disabled', !supplierAccounts.length).prop('required', !!supplierAccounts.length);
                $('#purchase-bank-status').text(!currency ? 'Selecciona la moneda de compra.' : (supplierAccounts.length ? 'Cuentas del proveedor en la moneda elegida.' : 'El proveedor no tiene cuentas registradas en esta moneda. Puedes registrarlas en Proveedores.'));
                if (supplierAccounts.length) $accounts.val(String(supplierAccounts[0].id));
                if ($accounts.length) displayBankAccount();
            }).fail(function (xhr, status) {
                if (version === supplierVersion && status !== 'abort') $('#purchase-bank-status').text('No se pudieron cargar las cuentas. Vuelve a seleccionar el proveedor para reintentar.');
            });
    }
    function csrf() { return $('meta[name=csrf-token]').attr('content') || $('input[name=_token]').val(); }
    function escape(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
        });
    }
    function errors(xhr) {
        var response = xhr.responseJSON || {};
        var messages = response.errors ? Object.values(response.errors).flat() : [response.message || 'No se pudo guardar la orden. Intente nuevamente.'];
        if (xhr.status === 401 || xhr.status === 419) messages = ['La sesión venció. Recargue la página para continuar.'];
        $('#purchase-errors').removeClass('hidden').html(messages.map(function (message) { return '<p>' + escape(message) + '</p>'; }).join('')).trigger('focus');
    }
    function lines() {
        return $('#purchase-selected .js-purchase-line').map(function () {
            var $row = $(this);
            return { id: Number($row.attr('data-line-id')), cantidad: $row.find('.js-purchase-quantity').val(), costo: $row.find('.js-purchase-cost').val() };
        }).get();
    }
    function refreshTotals() {
        var data = lines();
        $('#purchase-selected .js-purchase-line').each(function (index) {
            $(this).find('.js-purchase-subtotal').text(amounts(data[index].cantidad, data[index].costo).subtotal.toFixed(2));
        });
        var sum = totals(data);
        $('#purchase-subtotal').text(sum.subtotal.toFixed(2));
        $('#purchase-tax').text(sum.tax.toFixed(2));
        $('#purchase-total').text(sum.total.toFixed(2));
    }
    function updateButtons() {
        $('#purchase-pending-table [data-pending-id]').each(function () {
            var added = selected.has(Number($(this).attr('data-pending-id')));
            $(this).find('.js-purchase-add').prop('disabled', added)
                .attr('aria-label', added ? 'Producto agregado' : 'Agregar producto')
                .attr('title', added ? 'Producto agregado' : 'Agregar producto')
                .html('<i class="fi ' + (added ? 'fi-rr-check' : 'fi-rr-plus') + '"></i>');
        });
    }
    function renderSelection() {
        // Persist quantity/cost edits before re-rendering after an add or remove.
        lines().forEach(function (line) {
            if (selected.has(line.id)) Object.assign(selected.get(line.id), line);
        });
        $('#purchase-selected').html(Array.from(selected.values()).map(function (line) {
            return '<tr class="js-purchase-line tr-ergo" data-line-id="' + line.id + '">' +
                '<td class="ergo-table-cell">' + escape(line.name) + '<p class="ergo-page-copy">' + escape(line.part) + '</p><p class="ergo-page-copy">OV: ' + escape(line.sale) + ' · OC cliente: ' + escape(line.customerOrder) + '</p></td>' +
                '<td class="ergo-table-cell"><input type="number" class="ergo-field-input js-purchase-quantity" required min="0.001" step="0.001" max="' + line.max + '" value="' + escape(line.cantidad) + '" aria-label="Cantidad de ' + escape(line.name) + '"></td>' +
                '<td class="ergo-table-cell"><input type="number" class="ergo-field-input js-purchase-cost" required min="0.00001" step="0.00001" max="999999999" value="' + escape(line.costo) + '" aria-label="Costo unitario de ' + escape(line.name) + '"></td>' +
                '<td class="ergo-table-cell js-purchase-subtotal"></td><td class="ergo-table-cell"><button type="button" class="ergo-icon-btn ergo-icon-btn-danger js-purchase-remove" title="Quitar producto"><i class="fi fi-rr-trash"></i></button></td></tr>';
        }).join('') || '<tr><td colspan="5" class="ergo-empty-state">Agrega al menos un producto pendiente.</td></tr>');
        updateButtons();
        refreshTotals();
    }
    function loadPending(page) {
        var version = ++pendingVersion;
        clearTimeout(pendingTimer);
        if (pendingRequest) pendingRequest.abort();
        $('#purchase-pending-table').attr('aria-busy', 'true');
        pendingRequest = ($.technologyRequest || $.ajax)({ url: '/OrdenCompra/pendientes', dataType: 'json', data: { search: $('#purchase-pending-search').val(), page: page || 1 } })
            .done(function (response) {
                if (version !== pendingVersion) return;
                $('#purchase-pending-table').html(response.tabla);
                $('#purchase-pending-pagination').html(response.paginacion);
                updateButtons();
            }).fail(function (xhr, status) {
                if (version === pendingVersion && status !== 'abort') toastr.error('No se pudieron cargar los productos pendientes.');
            }).always(function () {
                if (version === pendingVersion) $('#purchase-pending-table').removeAttr('aria-busy');
            });
    }
    $(document).on('click', '.js-purchase-add', function () {
        var $row = $(this).closest('[data-pending-id]');
        var id = Number($row.attr('data-pending-id'));
        if (selected.has(id)) return;
        if (selected.size >= 200) { toastr.error('Agregue hasta 200 productos por orden.'); return; }
        var currency = $row.attr('data-currency');
        if (!$('#purchase-currency').val()) { $('#purchase-currency').val(currency); loadSupplierData(false); }
        selected.set(id, { id: id, name: $row.attr('data-product'), part: $row.attr('data-part'),
            cantidad: $row.attr('data-quantity'), max: Number($row.attr('data-quantity')),
            costo: String($('#purchase-currency').val()) === String(currency) ? $row.attr('data-cost') : '',
            currency: currency, sale: $row.attr('data-sale'), customerOrder: $row.attr('data-customer-order') });
        renderSelection();
    });
    $(document).on('click', '.js-purchase-remove', function () {
        selected.delete(Number($(this).closest('[data-line-id]').attr('data-line-id')));
        renderSelection();
    });
    $(document).on('input', '.js-purchase-quantity, .js-purchase-cost', refreshTotals);
    $(document).on('change', '#purchase-supplier', function () {
        $('#purchase-supplier-ruc').text('RUC: ' + ($(this).find(':selected').attr('data-ruc') || ''));
        loadSupplierData(true);
    });
    $(document).on('change', '#purchase-bank-account', displayBankAccount);
    $(document).on('change', '#purchase-currency', function () {
        loadSupplierData(false);
        if (selected.size) {
            $('#purchase-selected .js-purchase-cost').val('');
            selected.forEach(function (line) { line.costo = ''; });
            refreshTotals();
            toastr.success('Ingresa los costos en la nueva moneda de compra.');
        }
    });
    $(document).on('input', '#purchase-pending-search', function () {
        ++pendingVersion;
        if (pendingRequest) pendingRequest.abort();
        clearTimeout(pendingTimer);
        pendingTimer = setTimeout(function () { loadPending(1); }, 300);
    });
    $(document).on('keydown', '#purchase-pending-search', function (event) {
        if (event.key === 'Enter') { event.preventDefault(); loadPending(1); }
    });
    $(document).on('click', '#purchase-pending-pagination a', function (event) {
        event.preventDefault();
        loadPending(Number(new URL(this.href, root.location.href).searchParams.get('page')) || 1);
    });
    $(document).on('submit', '#purchaseOrderForm', function (event) {
        event.preventDefault();
        if (saving || !this.reportValidity()) return;
        var $form = $(this);
        var payload = {};
        $form.serializeArray().forEach(function (field) { payload[field.name] = field.value; });
        payload._token = csrf();
        payload.lineas = lines();
        if (!payload.lineas.length) { errors({ responseJSON: { message: 'Agregue al menos un producto a la orden.' } }); return; }
        saving = true;
        $form.find('[type=submit]').prop('disabled', true);
        $('#purchase-errors').addClass('hidden').empty();
        ($.technologyRequest || $.ajax)({ type: 'POST', url: $form.attr('action'), dataType: 'json', headers: { Accept: 'application/json' }, data: payload })
            .done(function (response) {
                if (response.state !== 1) { errors({ responseJSON: response }); return; }
                toastr.success(response.message);
                if (response.url) root.location.assign(response.url);
                else root.location.reload();
            }).fail(errors).always(function () {
                saving = false;
                $form.find('[type=submit]').prop('disabled', false);
            });
    });
    // Keep the sale-order actions used by the existing detail screen.
    $(document).on('click', '#btnVistaPreviaOrdenVenta', function () {
        root.open('/vistaPreviaOrdenVenta/' + $('#orden_venta_id').val());
    });
    $(document).on('click', '#btnActualizarOrdenVenta', function () {
        var $button = $(this).prop('disabled', true);
        ($.technologyRequest || $.ajax)({ type: 'POST', url: '/updateOrdenVenta', dataType: 'json', data: {
            _token: csrf(), orden_venta_id: $('#orden_venta_id').val(), estados_id: $('#estados_id').val()
        } }).done(function (response) { toastr.success(response.message || 'Orden actualizada.'); })
            .fail(function () { toastr.error('No se pudo actualizar la orden de venta.'); })
            .always(function () { $button.prop('disabled', false); });
    });
    $(function () {
        var initial = document.getElementById('purchase-initial-selection');
        if (initial) {
            var initialLines = JSON.parse(initial.textContent);
            initialLines.forEach(function (line) { selected.set(Number(line.id), line); });
            if (initialLines.length) {
                var currency = initialLines[0].currency;
                $('#purchase-currency').val(currency);
                selected.forEach(function (line) { if (String(line.currency) !== String(currency)) line.costo = ''; });
                renderSelection();
            }
        }
        if ($('#purchaseOrderForm').length) { refreshTotals(); loadSupplierData(false); }
    });
})(typeof window === 'undefined' ? globalThis : window);
