(function ($) {
    'use strict';
    function escape(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
        });
    }
    function csrf() { return $('meta[name=csrf-token]').attr('content') || $('input[name=_token]').val(); }
    function field(name, label, supplier, type) {
        return '<div><label class="ergo-field-label" for="supplier-' + name + '">' + label + '</label>' +
            '<input class="ergo-field-input w-full" id="supplier-' + name + '" name="' + name + '" type="' + (type || 'text') + '" ' +
            (name === 'razon_social' || name === 'ruc_dni' ? 'required ' : '') +
            'value="' + escape(supplier[name]) + '"></div>';
    }
    function accountRow(account) {
        return '<div class="supplier-bank-row ergo-panel-card mt-3" data-account-id="' + escape(account.id || '') + '">' +
            '<div class="grid gap-3 md:grid-cols-2"><label>Moneda<select class="ergo-field-input w-full" data-account="moneda_id" required><option value="">Seleccione moneda</option>' +
            (window.PROVEEDORES_MONEDAS || []).map(function (currency) {
                return '<option value="' + currency.id + '"' + (String(account.moneda_id) === String(currency.id) ? ' selected' : '') + '>' + escape(currency.moneda) + '</option>';
            }).join('') + '</select></label>' +
            '<label>Banco<input class="ergo-field-input w-full" data-account="banco" required maxlength="100" value="' + escape(account.banco) + '"></label>' +
            '<label>Número de cuenta<input type="text" class="ergo-field-input w-full" data-account="numero_cuenta" required maxlength="50" value="' + escape(account.numero_cuenta) + '"></label>' +
            '<label>CCI<input type="text" class="ergo-field-input w-full" data-account="cci" required inputmode="numeric" pattern="[0-9]{20}" minlength="20" maxlength="20" placeholder="20 dígitos" value="' + escape(account.cci) + '"></label></div>' +
            '<button type="button" class="ergo-btn-secondary mt-3 js-supplier-remove-account">Quitar cuenta</button></div>';
    }
    function form(supplier) {
        return '<form class="supplier-form"><div class="supplier-errors text-red-700" role="alert"></div><div class="grid gap-4 md:grid-cols-2">' +
            field('razon_social', 'Razón social', supplier) + field('ruc_dni', 'RUC', supplier) + field('direccion', 'Dirección', supplier) +
            field('correo', 'Correo', supplier, 'email') + field('celular', 'Celular', supplier) + field('telefono', 'Teléfono', supplier) + '</div>' +
            '<h3 class="ergo-panel-title mt-6">Cuentas bancarias</h3><p>Registra al menos una cuenta. Puedes añadir varias cuentas por moneda.</p>' +
            '<div class="supplier-bank-accounts">' + (supplier.cuentas && supplier.cuentas.length ? supplier.cuentas : [{}]).map(accountRow).join('') + '</div>' +
            '<button type="button" class="ergo-btn-secondary mt-3 js-supplier-add-account">Añadir cuenta bancaria</button></form>';
    }
    $(document).on('click', '.js-supplier-add-account', function () {
        $(this).closest('form').find('.supplier-bank-accounts').append(accountRow({}));
    });
    $(document).on('click', '.js-supplier-remove-account', function () { $(this).closest('.supplier-bank-row').remove(); });
    function modal(supplier, readonly) {
        var saving = false;
        var buttons = { cancel: { text: readonly ? 'Cerrar' : 'Cancelar' } };
        if (!readonly) buttons.save = {
            text: 'Guardar', btnClass: 'btn-blue', action: function () {
                var dialog = this;
                var $form = dialog.$content.find('form');
                if (saving || !$form[0].reportValidity()) return false;
                var data = { _token: csrf(), id: supplier.id, cuentas: [] };
                $form.serializeArray().forEach(function (field) { data[field.name] = field.value; });
                $form.find('.supplier-bank-row').each(function () {
                    var account = {}; var id = $(this).attr('data-account-id');
                    if (id) account.id = id;
                    $(this).find('[data-account]').each(function () { account[$(this).attr('data-account')] = this.value; });
                    data.cuentas.push(account);
                });
                if (!data.cuentas.length) { $form.find('.supplier-errors').text('Registra al menos una cuenta bancaria.'); return false; }
                saving = true; dialog.$$save.prop('disabled', true);
                ($.technologyRequest || $.ajax)({ type: 'POST', url: supplier.id ? '/updateProveedor' : '/storeProveedor', dataType: 'json', data: data })
                    .done(function (response) { toastr.success(response.message); dialog.close(); })
                    .fail(function (xhr) {
                        var response = xhr.responseJSON || {};
                        $form.find('.supplier-errors').text(response.errors ? Object.values(response.errors).flat().join(' ') : (response.message || 'No se pudo guardar el proveedor.'));
                    }).always(function () { saving = false; dialog.$$save.prop('disabled', false); });
                return false;
            }
        };
        $.confirm({ title: readonly ? 'Proveedor' : (supplier.id ? 'Editar proveedor' : 'Nuevo proveedor'), content: form(supplier),
            columnClass: 'col-md-12', closeIcon: true, type: 'blue', buttons: buttons,
            onContentReady: function () { if (readonly) this.$content.find('input,select,button').prop('disabled', true); }
        });
    }
    function load(id, readonly) {
        ($.technologyPost || $.post)('/showProveedor', { _token: csrf(), id: id }).done(function (response) { modal(response.proveedor, readonly); })
            .fail(function () { toastr.error('No se pudo cargar el proveedor.'); });
    }
    window.nuevoProveedor = function () { modal({}, false); };
    window.mostrarProveedor = function (id) { load(id, true); };
    window.actualizarProveedor = function (id) { load(id, false); };
    window.eliminarProveedor = function (id) {
        $.confirm({ title: 'Eliminar proveedor', content: '¿Deseas eliminar este proveedor?', buttons: {
            cancel: { text: 'Cancelar' }, confirm: { text: 'Eliminar', action: function () {
                ($.technologyPost || $.post)('/deleteProveedor', { _token: csrf(), id: id }).done(function (response) { toastr.success(response.message); })
                    .fail(function () { toastr.error('No se pudo eliminar el proveedor.'); });
            } }
        } });
    };
})(jQuery);
