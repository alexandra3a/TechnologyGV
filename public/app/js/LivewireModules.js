(function ($) {
    'use strict';

    function activeModule() {
        var element = document.querySelector('[data-livewire-module]');
        return element && window.Livewire ? { element: element, wire: window.Livewire.find(element.getAttribute('wire:id')) } : null;
    }

    // Existing dialogs keep their markup and callbacks; requests travel through Livewire.
    $.technologyRequest = function (settings) {
        var module = activeModule();
        if (!module) return $.ajax(settings);
        var deferred = $.Deferred();
        var cancelled = false;
        var context = settings.context || settings;
        var xhr = deferred.promise({ status: 0, abort: function () {
            cancelled = true;
            deferred.rejectWith(context, [xhr, 'abort']);
            if (settings.complete) settings.complete.call(context, xhr, 'abort');
        } });
        var url = new URL(settings.url, window.location.href);
        if (url.origin !== window.location.origin) return $.ajax(settings);
        var method = (settings.type || settings.method || 'GET').toUpperCase();
        var data = settings.data || {};

        // function failure(status, body, error) {
        //     if (cancelled) return;
        //     xhr.status = status;
        //     xhr.responseJSON = body;
        //     xhr.responseText = JSON.stringify(body || {});
        //     if (settings.error) settings.error.call(context, xhr, 'error', error);
        //     else if (settings.success && window.toastr) {
        //         window.toastr.error((body && body.message) || 'No se pudo completar la operación.');
        //     }
        //     deferred.rejectWith(context, [xhr, 'error', error]);
        //     if (settings.complete) settings.complete.call(context, xhr, 'error');
        // }

        function send(payload) {
            if (cancelled) return;
            module.wire.call('operate', method, url.pathname + url.search, payload).then(function (response) {
                if (cancelled) return;
                if (response.status >= 400) { failure(response.status, response.body); return; }
                xhr.status = response.status;
                xhr.responseJSON = response.body;
                xhr.responseText = JSON.stringify(response.body);
                if (settings.success) settings.success.call(context, response.body, 'success', xhr);
                deferred.resolveWith(context, [response.body, 'success', xhr]);
                if (settings.complete) settings.complete.call(context, xhr, 'success');
                if (module.element.dataset.moduleMode === 'index' && /^\/(store|update|delete)/.test(url.pathname)) {
                    module.wire.call('$refresh');
                }
            }).catch(function (error) { failure((error && error.status) || 500, error && error.responseJSON, error); });
        }

        if (settings.beforeSend && settings.beforeSend.call(context, xhr, settings) === false) {
            xhr.abort();
            return xhr;
        }
        if (data instanceof FormData) {
            var payload = {};
            var file;
            data.forEach(function (value, key) {
                if (value instanceof File) { if (key === 'archivo_orden_compra' && value.size) file = value; }
                else payload[key] = value;
            });
            // Clear an earlier file before another attempt, so a cancelled selection is never reused.
            module.wire.set('customerOrderFile', null, true);
            if (file) module.wire.upload('customerOrderFile', file, function () { send(payload); }, function () { failure(422, { message: 'No se pudo cargar el archivo de la OC.' }); });
            else send(payload);
        } else {
            if (typeof data === 'string') data = Object.fromEntries(new URLSearchParams(data));
            send(data);
        }
        return xhr;
    };

    $.technologyPost = function (url, data, success) {
        return $.technologyRequest({ url: url, type: 'POST', data: data, success: success });
    };


    // Reuse the original pagination links and clear/search buttons without AJAX listings.
    $(document).on('click', '[data-livewire-module] [id^=paginacion] a', function (event) {
        event.preventDefault();
        activeModule().wire.call('gotoPage', Number(new URL(this.href).searchParams.get('page')) || 1);
    });
    $(document).on('click', '[data-livewire-module] [data-listing-clear], [data-livewire-module] [id^=limpiarbuscador]', function (event) {
        event.preventDefault();
        activeModule().wire.call('clearSearch');
    });
    $(document).on('click', '[data-livewire-module] [data-listing-search]', function (event) {
        event.preventDefault();
        activeModule().wire.call('$refresh');
    });
})(jQuery);
