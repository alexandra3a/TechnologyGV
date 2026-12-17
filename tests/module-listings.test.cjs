const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

function browser(module, input) {
    const values = new Map([[input, 'Empresa']]);
    const errors = [];
    const handlers = [];
    const requests = [];
    const timers = new Map();
    let timerId = 0;
    const document = { querySelector: () => null };
    const table = module === 'OrdenVenta' ? '#listaOrdenVenta' : '#tabla' + module;
    const $ = selector => ({
        length: selector === table ? 1 : 0,
        val(value) { if (value !== undefined) values.set(selector, value); return values.get(selector); },
        html(value) { values.set(selector, value); return this; },
        attr(name, value) {
            if (selector === 'meta[name=csrf-token]' && name === 'content') return 'test-csrf-token';
            return this;
        }, removeAttr() { return this; },
        on(event, target, callback) { handlers.push({ event, target, callback }); },
        ajaxSuccess() {}
    });
    $.ajax = settings => {
        const request = { settings, done(fn) { this.success = fn; return this; },
            fail(fn) { this.failure = fn; return this; }, always() { return this; }, abort() { this.aborted = true; } };
        requests.push(request);
        return request;
    };
    const window = { location: { href: 'https://example.test/' + module } };
    vm.runInNewContext(fs.readFileSync('public/app/js/ModuleListings.js', 'utf8'), {
        jQuery: $, window, document, URL,
        setTimeout(callback) { timers.set(++timerId, callback); return timerId; },
        clearTimeout(id) { timers.delete(id); },
        toastr: { error: message => errors.push(message) }
    });
    return { window, requests, values, handlers, table, timers, errors };
}

test('Clientes sends search, pagination and clear to the POST search endpoint with CSRF', () => {
    const b = browser('Clientes', '#buscadorcliente');
    b.window.buscarCliente();
    const first = b.requests[0].settings;
    assert.equal(first.url, '/searchCliente');
    assert.equal(first.type, 'POST');
    assert.equal(first.data.termino, 'Empresa');
    assert.equal(first.data._token, 'test-csrf-token');
    assert.equal(first.headers.Accept, 'application/json');
    const pagination = b.handlers.find(h => h.event === 'click' && h.target === '#paginacionClientes a');
    pagination.callback.call({ href: 'https://example.test/Clientes?page=2' }, { preventDefault() {} });
    assert.equal(b.requests[1].settings.url, '/searchCliente');
    assert.equal(b.requests[1].settings.data.page, 2);
    assert.equal(b.requests[1].settings.data.termino, 'Empresa');
    const clear = b.handlers.find(h => h.event === 'click' && h.target.startsWith('#limpiarbuscadorcliente,'));
    clear.callback();
    assert.equal(b.requests[2].settings.url, '/searchCliente');
    assert.equal(b.requests[2].settings.data.termino, '');
    assert.equal(b.requests[2].settings.data.page, 1);
});

for (const status of [401, 419, 500]) {
    test('Clientes distinguishes HTTP ' + status + ' failures', () => {
        const b = browser('Clientes', '#buscadorcliente');
        b.window.buscarCliente();
        b.requests[0].failure({ status }, 'error');
        assert.equal(b.errors.length, 1);
        assert.match(b.errors[0], status === 500 ? /HTTP 500/ : /sesión ha vencido/);
    });
}

for (const module of ['OrdenVenta', 'OrdenCompra']) {
    test(module + ': pagination retains the selected order filters', () => {
        const input = '#buscador' + module.toLowerCase();
        const b = browser(module, input);
        b.values.set('#filtroestado' + module, '2');
        b.values.set('#filtroproveedor_id' + module, '7');
        b.values.set('#filtrodesde' + module, '2026-12-01');
        b.values.set('#filtrohasta' + module, '2026-12-31');
        const page = b.handlers.find(h => h.event === 'click' && h.target === '#paginacion' + module + ' a');
        page.callback.call({ href: 'https://example.test/' + module + '?page=3' }, { preventDefault() {} });
        const data = b.requests[0].settings.data;
        assert.equal(data.page, 3);
        assert.equal(data.estado, '2');
        assert.equal(data.desde, '2026-12-01');
        assert.equal(data.hasta, '2026-12-31');
        const filter = b.handlers.find(h => h.event === 'change' && h.target.startsWith('.js-order-filters[data-module="' + module + '"]'));
        filter.callback();
        assert.equal(b.requests[1].settings.data.page, 1);
    });
}

for (const [module, name] of [['Clientes', 'cliente'], ['Cotizaciones', 'cotizaciones']]) {
    test(module + ': typing and Enter do not search; leaving with Tab sends one request', () => {
        const input = '#buscador' + name;
        const b = browser(module, input);
        const event = type => b.handlers.find(h => h.event === type && h.target === input).callback;
        b.values.set(input, 'derco');
        event('input')();
        let prevented = false;
        event('keydown')({ key: 'Enter', preventDefault() { prevented = true; } });
        assert.equal(prevented, true);
        assert.equal(b.requests.length, 0);
        assert.equal(b.timers.size, 0);
        event('keydown')({ key: 'Tab' });
        event('focusout')();
        assert.equal(b.requests.length, 1);
        assert.equal(b.requests[0].settings.data.search, 'derco');
        event('focusout')();
        assert.equal(b.requests.length, 1);
    });

    test(module + ': X clears an edited term with one request and ignores the pending filtered response', () => {
        const input = '#buscador' + name;
        const b = browser(module, input);
        const event = type => b.handlers.find(h => h.event === type && h.target === input).callback;
        event('input')();
        event('focusout')();
        const pending = b.requests[0];
        b.values.set(input, 'another term');
        event('input')();
        const mouse = b.handlers.find(h => h.event === 'mousedown' && h.target.startsWith('#limpiarbuscador' + name + ','));
        let prevented = false;
        mouse.callback({ preventDefault() { prevented = true; } });
        assert.equal(prevented, true);
        const clear = b.handlers.find(h => h.event === 'click' && h.target.startsWith('#limpiarbuscador' + name + ','));
        clear.callback();
        assert.equal(b.values.get(input), '');
        assert.equal(b.requests.length, 2);
        assert.equal(b.requests[1].settings.data.search, '');
        assert.equal(b.requests[1].settings.data.page, 1);
        b.requests[1].success({ state: 1, tabla: 'unfiltered', paginacion: '' });
        pending.success({ state: 1, tabla: 'old filter', paginacion: '' });
        event('focusout')();
        assert.equal(b.requests.length, 2);
        assert.equal(b.values.get(b.table), 'unfiltered');
        assert.equal(b.timers.size, 0);
    });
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
        const clear = b.handlers.find(h => h.event === 'click' && h.target.startsWith('#limpiarbuscador' + input + ','));
        clear.callback();
        assert.equal(b.requests[2].settings.data.page, 1);
        assert.equal(b.requests[2].settings.data.search, '');
        assert.equal(b.window.location.href, originalUrl);
    });
}
