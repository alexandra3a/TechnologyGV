const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

function browser(module, input) {
    const values = new Map([[input, 'Empresa']]);
    const handlers = [];
    const requests = [];
    const document = {};
    const table = module === 'OrdenVenta' ? '#listaOrdenVenta' : '#tabla' + module;
    const $ = selector => ({
        length: selector === table ? 1 : 0,
        val(value) { if (value !== undefined) values.set(selector, value); return values.get(selector); },
        html(value) { values.set(selector, value); return this; },
        attr() { return this; }, removeAttr() { return this; },
        on(event, target, callback) { handlers.push({ event, target, callback }); },
        ajaxSuccess() {}
    });
    $.ajax = settings => {
        const request = { settings, done(fn) { this.success = fn; return this; },
            fail() { return this; }, always() { return this; }, abort() { this.aborted = true; } };
        requests.push(request);
        return request;
    };
    const window = { location: { href: 'https://example.test/' + module } };
    vm.runInNewContext(fs.readFileSync('public/app/js/ModuleListings.js', 'utf8'), {
        jQuery: $, window, document, URL, setTimeout, clearTimeout,
        toastr: { error: () => assert.fail('Unexpected error') }
    });
    return { window, requests, values, handlers, table };
}

for (const [module, input, singular] of [
    ['Clientes', 'cliente', 'Cliente'], ['Productos', 'productos', 'Producto'],
    ['Proveedores', 'proveedor', 'Proveedor'], ['Marcas', 'marcas', 'Marca'],
    ['UnidadesMedidas', 'unidadesmedidas', 'UnidadMedida'],
    ['Oportunidades', 'oportunidad', 'Oportunidad'], ['OrdenVenta', 'ordenventa', 'OrdenVenta'],
    ['OrdenCompra', 'ordencompra', 'OrdenCompra'], ['Cotizaciones', 'cotizaciones', 'Cotizacion']
]) {
    test(module + ': pagination preserves the filter, clear resets page, stale responses are ignored', () => {
        const b = browser(module, '#buscador' + input);
        const originalUrl = b.window.location.href;
        b.window['buscar' + singular]();
        const first = b.requests[0];
        first.success({ state: 1, tabla: 'first', paginacion: 'pages' });
        const click = b.handlers.find(h => h.target === '#paginacion' + module + ' a');
        let prevented = false;
        click.callback.call({ href: 'https://example.test/anything?page=2' }, { preventDefault() { prevented = true; } });
        const second = b.requests[1];
        assert.equal(prevented, true);
        assert.equal(second.settings.data.page, 2);
        assert.equal(second.settings.data.search, 'Empresa');
        second.success({ state: 1, tabla: 'second', paginacion: 'pages' });
        first.success({ state: 1, tabla: 'stale', paginacion: 'pages' });
        assert.equal(b.values.get(b.table), 'second');
        const clear = b.handlers.find(h => h.target.startsWith('#limpiarbuscador' + input + ','));
        clear.callback();
        assert.equal(b.requests[2].settings.data.page, 1);
        assert.equal(b.requests[2].settings.data.search, '');
        assert.equal(b.window.location.href, originalUrl);
    });
}
