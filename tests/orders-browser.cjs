// Uses the real Blade form and application JavaScript with a local HTTP fixture server.
// PHP feature tests independently exercise the real persistence endpoints.
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const http = require('node:http');
const { spawn, spawnSync } = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
    const root = path.resolve(__dirname, '..');
    const fixture = path.join(os.tmpdir(), 'technologygv-orders-browser');
    const php = spawnSync('php', ['vendor/bin/phpunit', 'tests/Feature/OrdersTest.php', '--filter', 'test_creation_detail_and_pdf_render_with_the_current_layout|test_sale_detail_uses_standardized_layout_and_preserves_order_actions'], {
        cwd: root, env: { ...process.env, ORDERS_BROWSER_FIXTURES: '1' }, encoding: 'utf8', windowsHide: true
    });
    assert.equal(php.status, 0, php.stdout + php.stderr);
    process.stdout.write('Blade fixtures generated.\n');
    const candidates = [process.env.ORDERS_TEST_BROWSER,
        'C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe'];
    const browserPath = candidates.find(candidate => candidate && fs.existsSync(candidate));
    assert.ok(browserPath, 'Set ORDERS_TEST_BROWSER to a Chromium browser executable.');
    function prepareHtml(file) {
    let html = fs.readFileSync(path.join(fixture, file), 'utf8');
    html = html.replace(/<script\b(?![^>]*type="application\/json")[^>]*>[\s\S]*?<\/script>/gi, '');
    html = html.replace(/(href|src)="https?:\/\/[^/"\s]+\/(app|css|image|js)\//g, '$1="/$2/');
    html = html.replace(/action="https?:\/\/[^/"\s]+\//g, 'action="/');
    html = html.replace(/href="https?:\/\/[^/"\s]+\/ProductosComprarProveedores"/g, 'href="/ProductosComprarProveedores"');
    html = html.replace(/<link\b[^>]*href="https?:[^>]*>/gi, '');
    html = html.replace('</body>', `<script src="/app/js/jquery-3.3.1.min.js"></script>
        <script>window.notifications=[];window.toastr={error:m=>notifications.push(m),success:m=>notifications.push(m)};</script>
        <script src="/app/js/OrdenCompra.js"></script></body>`);
    return html;
    }
    const html = prepareHtml('create.html');
    const saleHtml = prepareHtml('sale-detail.html');
    const selectedHtml = prepareHtml('selected-create.html');
    const suppliersHtml = prepareHtml('suppliers.html').replace('</body>', `<script>
        window.PROVEEDORES_MONEDAS=${fs.readFileSync(path.join(fixture, 'currencies.json'), 'utf8')};
    </script><script src="/app/js/jquery-confirm.js"></script><script src="/app/js/Proveedores.js"></script></body>`);
    const pendingHtml = prepareHtml('pending-list.html').replace('</body>', `<script>
        document.querySelector('#purchase-pending-list').setAttribute('x-data', '{ automatico: true }');
    </script><script src="/test-alpine.js"></script></body>`);
    const submissions = [];
    const saleUpdates = [];
    const supplierSubmissions = [];
    let pendingLoads = 0;
    const server = http.createServer((req, res) => {
        const url = new URL(req.url, 'http://localhost');
        if (url.pathname === '/') { res.setHeader('Content-Type', 'text/html; charset=utf-8'); res.end(html); return; }
        if (url.pathname === '/sale') { res.setHeader('Content-Type', 'text/html; charset=utf-8'); res.end(saleHtml); return; }
        if (url.pathname === '/selected') { res.setHeader('Content-Type', 'text/html; charset=utf-8'); res.end(selectedHtml); return; }
        if (url.pathname === '/suppliers') { res.setHeader('Content-Type', 'text/html; charset=utf-8'); res.end(suppliersHtml); return; }
        if (url.pathname === '/Proveedores/1/datos-compra') {
            const currency = url.searchParams.get('moneda_id') === '2' ? 2 : 1;
            res.setHeader('Content-Type', 'application/json');
            res.end(fs.readFileSync(path.join(fixture, 'supplier-data-' + currency + '.json'))); return;
        }
        if (url.pathname === '/Proveedores/2/datos-compra') {
            res.setHeader('Content-Type', 'application/json'); res.end(JSON.stringify({ state: 1, cuentas: [], contactos: [] })); return;
        }
        if (url.pathname === '/storeProveedor') {
            let body = ''; req.on('data', chunk => { body += chunk; });
            req.on('end', () => {
                supplierSubmissions.push(new URLSearchParams(body));
                res.setHeader('Content-Type', 'application/json'); res.end(JSON.stringify({ state: 1, message: 'Proveedor registrado' }));
            }); return;
        }
        if (url.pathname === '/ProductosComprarProveedores') { res.setHeader('Content-Type', 'text/html; charset=utf-8'); res.end(pendingHtml); return; }
        if (url.pathname === '/test-alpine.js') {
            res.setHeader('Content-Type', 'text/javascript');
            res.end(fs.readFileSync(path.join(root, 'node_modules/alpinejs/dist/cdn.min.js'))); return;
        }
        if (url.pathname === '/updateOrdenVenta') {
            let body = ''; req.on('data', chunk => { body += chunk; });
            req.on('end', () => {
                saleUpdates.push(new URLSearchParams(body));
                res.setHeader('Content-Type', 'application/json');
                res.end(JSON.stringify({ state: 1, message: 'Orden actualizada.' }));
            }); return;
        }
        if (url.pathname === '/OrdenCompra/pendientes') {
            ++pendingLoads;
            res.setHeader('Content-Type', 'application/json'); res.end(fs.readFileSync(path.join(fixture, 'pending.json'))); return;
        }
        if (url.pathname === '/storeOrdenCompra') {
            let body = ''; req.on('data', chunk => { body += chunk; });
            req.on('end', () => {
                submissions.push(new URLSearchParams(body));
                res.setHeader('Content-Type', 'application/json');
                if (submissions.length === 1) { res.statusCode = 422; res.end(JSON.stringify({ errors: { lineas: ['El saldo pendiente cambió. Revise las cantidades.'] } })); }
                else { res.statusCode = 201; res.end(JSON.stringify({ state: 1, message: 'Orden registrada', url: '/created' })); }
            }); return;
        }
        if (url.pathname === '/created') { res.end('<html><body>Orden guardada</body></html>'); return; }
        const file = path.resolve(root, 'public', '.' + url.pathname);
        if (file.startsWith(path.resolve(root, 'public') + path.sep) && fs.existsSync(file) && fs.statSync(file).isFile()) {
            if (file.endsWith('.js')) res.setHeader('Content-Type', 'text/javascript');
            if (file.endsWith('.css')) res.setHeader('Content-Type', 'text/css');
            fs.createReadStream(file).pipe(res); return;
        }
        res.statusCode = 404; res.end();
    });
    await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
    const port = server.address().port;
    const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'technologygv-orders-chromium-'));
    const browser = spawn(browserPath, ['--headless=new', '--no-sandbox', '--disable-gpu', '--disable-extensions', '--disable-background-networking', '--no-first-run', '--no-default-browser-check', '--remote-debugging-port=0', '--user-data-dir=' + profile, 'about:blank'], { windowsHide: true, stdio: 'ignore' });
    let socket;
    try {
        const portFile = path.join(profile, 'DevToolsActivePort');
        const waitFor = async (check, label) => {
            const deadline = Date.now() + 15000;
            while (Date.now() < deadline) { if (await check()) return; await new Promise(resolve => setTimeout(resolve, 100)); }
            throw new Error('Timed out: ' + label);
        };
        let cdpPort;
        await waitFor(() => {
            try { cdpPort = fs.readFileSync(portFile, 'utf8').split('\n')[0]; return /^\d+$/.test(cdpPort); }
            catch { return false; }
        }, 'browser startup');
        const targets = await (await fetch('http://127.0.0.1:' + cdpPort + '/json/list')).json();
        process.stdout.write('Chromium started.\n');
        const target = targets.find(item => item.type === 'page');
        socket = new WebSocket(target.webSocketDebuggerUrl);
        await new Promise((resolve, reject) => { socket.onopen = resolve; socket.onerror = reject; });
        let nextId = 0; const pending = new Map();
        socket.onmessage = event => {
            const result = JSON.parse(event.data);
            if (result.id && pending.has(result.id)) {
                const { resolve, reject } = pending.get(result.id); pending.delete(result.id);
                if (result.error) reject(result.error); else resolve(result.result);
            }
        };
        const call = (method, params = {}) => new Promise((resolve, reject) => {
            const id = ++nextId;
            const timeout = setTimeout(() => { pending.delete(id); reject(new Error('CDP timed out: ' + method)); }, 10000);
            pending.set(id, { resolve: value => { clearTimeout(timeout); resolve(value); }, reject: error => { clearTimeout(timeout); reject(error); } });
            socket.send(JSON.stringify({ id, method, params }));
        });
        const evaluate = async expression => {
            const result = await call('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
            if (result.exceptionDetails) throw new Error(JSON.stringify(result.exceptionDetails));
            return result.result.value;
        };
        await call('Emulation.setDeviceMetricsOverride', { width: 1440, height: 1100, deviceScaleFactor: 1, mobile: false });
        await call('Network.enable');
        await call('Network.setBlockedURLs', { urls: ['https://*'] });
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/' });
        await waitFor(() => evaluate('!!window.jQuery && document.querySelectorAll(".js-purchase-add").length===2'), 'form load');
        process.stdout.write('Form loaded.\n');
        await evaluate(`document.querySelector('#purchase-supplier').value='1';document.querySelector('.js-purchase-add').click();`);
        assert.equal(await evaluate(`document.querySelectorAll('#purchase-selected .js-purchase-line').length`), 1);
        await waitFor(() => evaluate(`document.querySelector('#purchase-account').value==='001-123456'`), 'supplier accounts in soles');
        assert.equal(await evaluate(`document.querySelector('#purchase-bank').value`), 'Banco Soles');
        assert.equal(await evaluate(`document.querySelector('#purchase-cci').value`), '00123456789012345678');
        assert.equal(await evaluate(`document.querySelector('#purchase-contact-options option').value`), 'Ana Perez');
        await evaluate(`document.querySelector('#purchase-currency').value='2';document.querySelector('#purchase-currency').dispatchEvent(new Event('change',{bubbles:true}))`);
        await waitFor(() => evaluate(`document.querySelector('#purchase-account').value==='002-654321'`), 'supplier accounts in dollars');
        assert.equal(await evaluate(`document.querySelector('#purchase-bank-account').options.length`), 2, 'Only dollar accounts should be listed');
        await evaluate(`document.querySelector('#purchase-currency').value='1';document.querySelector('#purchase-currency').dispatchEvent(new Event('change',{bubbles:true}))`);
        await waitFor(() => evaluate(`document.querySelector('#purchase-account').value==='001-123456'`), 'back to soles');
        assert.equal(await evaluate(`document.querySelector('#purchase-bank-account').options.length`), 3, 'Both soles accounts should be selectable');
        await evaluate(`{ let account=document.querySelector('#purchase-bank-account');account.value='503';account.dispatchEvent(new Event('change',{bubbles:true})); }`);
        assert.equal(await evaluate(`document.querySelector('#purchase-account').value`), '003-111111');
        await evaluate(`{ let account=document.querySelector('#purchase-bank-account');account.value='501';account.dispatchEvent(new Event('change',{bubbles:true}));document.querySelector('#purchase-contact').value='Contacto escrito'; }`);
        await evaluate(`let q=document.querySelector('.js-purchase-quantity');q.value='2.5';let c=document.querySelector('.js-purchase-cost');c.value='11.11';c.dispatchEvent(new Event('input',{bubbles:true}));`);
        assert.equal(await evaluate(`document.querySelector('#purchase-total').textContent`), '32.78');
        await evaluate(`document.querySelectorAll('.js-purchase-add')[1].click()`);
        assert.equal(await evaluate(`document.querySelector('.js-purchase-quantity').value`), '2.5');
        await evaluate(`document.querySelectorAll('.js-purchase-remove')[1].click();document.querySelector('#purchase-pending-search').dispatchEvent(new Event('input',{bubbles:true}));`);
        await waitFor(() => pendingLoads >= 1, 'pending search request');
        await waitFor(() => evaluate(`document.querySelector('#purchase-pending-table').getAttribute('aria-busy')===null && document.querySelector('.js-purchase-add').disabled`), 'pending search refresh');
        await evaluate(`document.querySelector('#purchase-pending-pagination').innerHTML='<a href="/OrdenCompra/pendientes?page=2">2</a>';document.querySelector('#purchase-pending-pagination a').click();`);
        await waitFor(() => pendingLoads >= 2, 'pending pagination request');
        await waitFor(() => evaluate(`document.querySelector('#purchase-pending-table').getAttribute('aria-busy')===null`), 'pending pagination refresh');
        assert.equal(await evaluate(`document.querySelector('.js-purchase-quantity').value`), '2.5');
        assert.equal(await evaluate(`document.querySelector('#purchase-total').textContent`), '32.78');
        const shot = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        fs.writeFileSync(path.join(fixture, 'purchase-order.png'), Buffer.from(shot.data, 'base64'));
        await call('Emulation.setDeviceMetricsOverride', { width: 390, height: 844, deviceScaleFactor: 1, mobile: false });
        assert.equal(await evaluate(`Array.from(document.querySelectorAll('.ergo-orders .ergo-table-scroll')).every(el=>el.getBoundingClientRect().right<=innerWidth)`), true, 'Tables must scroll within the order form on narrow screens');
        const mobile = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        fs.writeFileSync(path.join(fixture, 'purchase-order-mobile.png'), Buffer.from(mobile.data, 'base64'));
        await evaluate(`document.querySelector('#purchaseOrderForm').requestSubmit()`);
        await waitFor(() => evaluate(`!document.querySelector('#purchase-errors').classList.contains('hidden')`), 'validation response');
        assert.equal(await evaluate(`document.querySelector('.js-purchase-quantity').value`), '2.5');
        assert.match(await evaluate(`document.querySelector('#purchase-errors').textContent`), /saldo pendiente/);
        assert.equal(submissions[0].get('lineas[0][cantidad]'), '2.5');
        assert.equal(submissions[0].get('lineas[0][costo]'), '11.11');
        assert.equal(submissions[0].get('proveedores_id'), '1');
        assert.equal(submissions[0].get('cuenta_bancaria_id'), '501');
        assert.equal(submissions[0].get('ejecutivo'), 'Contacto escrito');
        await evaluate(`document.querySelector('#purchaseOrderForm').requestSubmit()`);
        await waitFor(() => evaluate(`location.pathname==='/created'`), 'successful save');
        assert.equal(submissions.length, 2);
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/selected' });
        await waitFor(() => evaluate(`document.querySelectorAll('#purchase-selected .js-purchase-line').length===1`), 'selected products form');
        assert.equal(await evaluate(`document.querySelector('#purchase-pending-table')===null && document.querySelector('#purchase-pending-search')===null`), true, 'Selected purchase form must hide the pending catalog');
        await evaluate(`Array.from(document.querySelectorAll('a')).find(a=>a.textContent.trim()==='Volver al listado').click()`);
        await waitFor(() => evaluate(`!!document.querySelector('#purchase-pending-list')?._x_dataStack`), 'return to pending list with Alpine');
        assert.equal(await evaluate(`document.querySelector('#purchaseOrderForm')===null`), true, 'Returning to the list must hide the purchase form');
        assert.equal(await evaluate(`document.querySelector('.purchase-pending-checkbox').getBoundingClientRect().height>=22`), true, 'Selection checkbox must have a usable height');
        await evaluate(`document.querySelector('.purchase-pending-row td:nth-child(2)').click()`);
        assert.equal(await evaluate(`document.querySelector('.purchase-pending-checkbox').checked`), true, 'Clicking the row must select the product');
        await evaluate(`document.querySelector('.purchase-pending-checkbox').click()`);
        assert.equal(await evaluate(`document.querySelector('.purchase-pending-checkbox').checked`), false, 'Clicking the checkbox must toggle once');
        await evaluate(`document.querySelector('.purchase-pending-row').dispatchEvent(new KeyboardEvent('keydown',{key:' ',bubbles:true,cancelable:true}))`);
        assert.equal(await evaluate(`document.querySelector('.purchase-pending-checkbox').checked`), true, 'Space on a focused row must select it');
        await evaluate(`let link=document.querySelector('.purchase-pending-row a');link.addEventListener('click',e=>e.preventDefault(),{once:true});link.click()`);
        assert.equal(await evaluate(`document.querySelector('.purchase-pending-checkbox').checked`), true, 'Opening a sale link must not toggle selection');
        process.stdout.write('Pending list checks passed: checkbox height, row selection, single toggle, selected form and return navigation.\n');
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/suppliers' });
        await waitFor(() => evaluate(`typeof window.nuevoProveedor==='function'`), 'supplier editor load');
        await evaluate(`window.nuevoProveedor()`);
        await waitFor(() => evaluate(`!!document.querySelector('.supplier-form')`), 'supplier registration form');
        await evaluate(`document.querySelector('#supplier-razon_social').value='Proveedor de prueba';document.querySelector('#supplier-ruc_dni').value='20100000009';
            document.querySelector('[data-account=moneda_id]').value='1';document.querySelector('[data-account=banco]').value='Banco de prueba';
            document.querySelector('[data-account=numero_cuenta]').value='000123456';document.querySelector('[data-account=cci]').value='00123456789012345678';
            document.querySelector('.js-supplier-add-account').click();`);
        assert.equal(await evaluate(`document.querySelectorAll('.supplier-bank-row').length`), 2);
        await evaluate(`document.querySelectorAll('.js-supplier-remove-account')[1].click();document.querySelector('.jconfirm-buttons .btn-blue').click()`);
        await waitFor(() => supplierSubmissions.length === 1, 'supplier bank account save');
        assert.equal(supplierSubmissions[0].get('cuentas[0][numero_cuenta]'), '000123456');
        assert.equal(supplierSubmissions[0].get('cuentas[0][cci]'), '00123456789012345678');
        process.stdout.write('Banking checks passed: supplier registration, currency filtering, account selection and typed contacts.\n');
        await call('Emulation.setDeviceMetricsOverride', { width: 1440, height: 1100, deviceScaleFactor: 1, mobile: false });
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/sale' });
        await waitFor(() => evaluate(`!!window.jQuery && !!document.querySelector('.ergo-sale-products') && document.readyState==='complete'`), 'sale detail load');
        assert.equal(await evaluate(`document.querySelector('#estados_id').value`), '2');
        assert.equal(await evaluate(`document.querySelector('#listaCotizacionesProductos').getBoundingClientRect().height<200`), true, 'One product must not stretch to half the viewport');
        const saleShot = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        fs.writeFileSync(path.join(fixture, 'sale-order.png'), Buffer.from(saleShot.data, 'base64'));
        await call('Emulation.setDeviceMetricsOverride', { width: 390, height: 844, deviceScaleFactor: 1, mobile: false });
        assert.equal(await evaluate(`document.querySelector('.ergo-orders .ergo-table-scroll').getBoundingClientRect().right<=innerWidth`), true);
        const saleMobile = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true });
        fs.writeFileSync(path.join(fixture, 'sale-order-mobile.png'), Buffer.from(saleMobile.data, 'base64'));
        await evaluate(`document.querySelector('#estados_id').value='1';document.querySelector('#btnActualizarOrdenVenta').click()`);
        await waitFor(() => saleUpdates.length === 1, 'sale status update');
        assert.equal(saleUpdates[0].get('orden_venta_id'), '1');
        assert.equal(saleUpdates[0].get('estados_id'), '1');
        process.stdout.write('Sale detail checks passed: standardized layout, compact rows, mobile table scrolling and save action.\n');
        process.stdout.write('Browser checks passed: selection, quantities, costs, totals, pending refresh, validation preservation and successful save.\nScreenshot: ' + path.join(fixture, 'purchase-order.png') + '\n');
    } finally {
        if (socket) socket.close();
        browser.kill();
        server.closeAllConnections(); server.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
