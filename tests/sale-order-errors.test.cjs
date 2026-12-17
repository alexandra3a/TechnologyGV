const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function saleDialog() {
    const requests = [], dialogs = [], errors = [];
    const values = { '#cotizaciones_id': '21', '#numero_orden_compra': '2604879', '#archivo_orden_compra': 'cliente.pdf', '#direccion_entrega': 'Lima' };
    const document = { getElementById: () => ({}) };
    const $ = selector => ({
        ready() {}, on() { return this; }, css() { return this; }, html() { return this; },
        val() { return values[selector] || 'test-token'; }
    });
    $.ajax = settings => { requests.push(settings); };
    $.confirm = settings => { dialogs.push(settings); };
    $.alert = () => {};
    const context = { $, document, window: { addEventListener() {} }, console: { log() {} },
        FormData: class {}, toastr: { error: value => errors.push(value), success() {} } };
    vm.createContext(context);
    vm.runInContext(fs.readFileSync('public/app/js/Cotizaciones.js', 'utf8'), context);
    context.ordenVenta();
    requests[0].success({ ordenventa: null, view: '<form></form>' });
    const dialog = { $content: { find: $ }, $$formSubmit: { prop(name, value) { dialog.disabled = value; } }, close() { this.closed = true; } };
    assert.equal(dialogs[0].buttons.formSubmit.action.call(dialog), false);
    assert.equal(requests[1].headers.Accept, 'application/json');
    return { request: requests[1], dialog, errors };
}

for (const [code, status, expected] of [
    [419, 'error', /sesión venció/], [401, 'error', /sesión venció/],
    [413, 'error', /tamaño del archivo/], [500, 'error', /HTTP 500/],
    [200, 'parsererror', /página en lugar/], [0, 'error', /No hubo respuesta/]
]) {
    test('Sale registration explains HTTP ' + code + ' and keeps the dialog open', () => {
        const browser = saleDialog();
        browser.request.error({ status: code, responseJSON: { message: 'SQLSTATE secret internal detail' } }, status);
        browser.request.complete();
        assert.match(browser.errors[0], expected);
        assert.doesNotMatch(browser.errors[0], /SQLSTATE/);
        assert.equal(browser.dialog.closed, undefined);
        assert.equal(browser.dialog.disabled, false);
        assert.equal(browser.dialog.savingOrder, false);
    });
}

test('Sale registration shows the actionable validation error and server reference', () => {
    const browser = saleDialog();
    browser.request.error({ status: 422, responseJSON: { errors: { orden_venta: ['Falta actualizar el módulo. Referencia: prueba-123'] } } }, 'error');
    assert.match(browser.errors[0], /Referencia: prueba-123/);
});
