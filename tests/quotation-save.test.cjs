const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function quotationSave(response) {
    const successes = [], errors = [];
    let refreshes = 0;
    const $ = selector => ({
        length: 0, ready() {}, on() {},
        val() { return '1'; },
        html() { throw new Error('The detail must not rebuild the listing'); }
    });
    $.technologyRequest = settings => settings.success(response);
    const context = { $, document: { querySelector: () => null },
        window: { addEventListener() {} }, console: { log() {} },
        toastr: { success: value => successes.push(value), error: value => errors.push(value) } };
    vm.createContext(context);
    vm.runInContext(fs.readFileSync('public/app/js/Cotizaciones.js', 'utf8'), context);
    context.buscarCotizacion = () => refreshes++;
    context.actualizarCotizacion();
    return { successes, errors, refreshes };
}

test('Saving a quotation accepts the paginated response without a client exception', () => {
    const result = quotationSave({ state: 1, message: 'Guardado', oportunidades: { data: [{ id: 1 }], total: 1 } });
    assert.deepEqual(result.successes, ['Guardado']);
    assert.deepEqual(result.errors, []);
    assert.equal(result.refreshes, 0);
});

test('A rejected quotation save uses the error notification', () => {
    const result = quotationSave({ state: 0, error: 'No se pudo guardar' });
    assert.deepEqual(result.successes, []);
    assert.deepEqual(result.errors, ['No se pudo guardar']);
});
