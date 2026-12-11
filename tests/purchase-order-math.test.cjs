const { test } = require('node:test');
const assert = require('node:assert/strict');
const { amounts, totals } = require('../public/app/js/OrdenCompra.js');

test('calculates partial quantities, supplier costs and IGV per line', () => {
    assert.deepEqual(amounts(2.5, 11.11), { subtotal: 27.78, tax: 5, total: 32.78 });
    assert.deepEqual(amounts(3, 11.11), { subtotal: 33.33, tax: 6, total: 39.33 });
    assert.deepEqual(amounts(1, 1.005), { subtotal: 1.01, tax: 0.18, total: 1.19 });
});
test('sums rounded line totals consistently with the server', () => {
    assert.deepEqual(totals([{ cantidad: 2.5, costo: 11.11 }, { cantidad: 3, costo: 11.11 }]),
        { subtotal: 61.11, tax: 11, total: 72.11 });
});
test('keeps invalid and empty edits from producing NaN or negative totals', () => {
    assert.deepEqual(amounts('invalid', 1), { subtotal: 0, tax: 0, total: 0 });
    assert.deepEqual(amounts(-1, 10), { subtotal: 0, tax: 0, total: 0 });
    assert.deepEqual(totals([]), { subtotal: 0, tax: 0, total: 0 });
});
