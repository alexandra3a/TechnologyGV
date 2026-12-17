const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const net = require('node:net');
const assert = require('node:assert/strict');
const { spawn, spawnSync } = require('node:child_process');

(async () => {
    const root = path.resolve(__dirname, '..');
    const creating = process.env.TECHNOLOGY_CREATE_BROWSER === '1';
    const copying = creating || process.env.TECHNOLOGY_COPY_BROWSER === '1';
    const folder = fs.mkdtempSync(path.join(os.tmpdir(), 'technology-components-'));
    const database = path.join(folder, 'fixture.sqlite');
    if (!copying) fs.writeFileSync(database, '');
    const reservation = net.createServer();
    await new Promise(resolve => reservation.listen(0, '127.0.0.1', resolve));
    const port = reservation.address().port;
    await new Promise(resolve => reservation.close(resolve));
    const env = { ...process.env, TECHNOLOGY_COMPONENT_BROWSER: '1', TECHNOLOGY_COMPONENT_DB: database, TECHNOLOGY_COMPONENT_PORT: String(port) };
    const seed = spawnSync('php', copying ? ['vendor/bin/phpunit', 'tests/Feature/QuotationCopyTest.php', '--filter', 'test_1_starting_a_copy'] : ['tests/fixtures/module-browser-router.php'], {
        cwd: root, env: { ...env, QUOTATION_COPY_BROWSER_DB: copying ? database : '' }, encoding: 'utf8', windowsHide: true
    });
    assert.equal(seed.status, 0, seed.stdout + seed.stderr);
    const server = spawn('php', ['-S', '127.0.0.1:' + port, '-t', 'public', 'tests/fixtures/module-browser-router.php'], { cwd: root, env, windowsHide: true, stdio: 'ignore' });
    const executable = [process.env.ORDERS_TEST_BROWSER, 'C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe'].find(p => p && fs.existsSync(p));
    assert.ok(executable, 'Set ORDERS_TEST_BROWSER to a Chromium browser executable.');
    const browser = spawn(executable, ['--headless=new', '--no-sandbox', '--disable-gpu', '--disable-extensions', '--no-first-run', '--remote-debugging-port=0', '--user-data-dir=' + folder, 'about:blank'], { windowsHide: true, stdio: 'ignore' });
    let socket;
    let inspect;
    const waitFor = async (check, label) => {
        const deadline = Date.now() + 20000;
        while (Date.now() < deadline) { try { if (await check()) return; } catch {} await new Promise(resolve => setTimeout(resolve, 100)); }
        throw new Error('Timed out: ' + label);
    };
    try {
        await waitFor(() => fs.existsSync(path.join(folder, 'DevToolsActivePort')), 'Chromium');
        const cdpPort = fs.readFileSync(path.join(folder, 'DevToolsActivePort'), 'utf8').split('\n')[0];
        const targets = await (await fetch('http://127.0.0.1:' + cdpPort + '/json/list')).json();
        socket = new WebSocket(targets.find(t => t.type === 'page').webSocketDebuggerUrl);
        await new Promise((resolve, reject) => { socket.onopen = resolve; socket.onerror = reject; });
        let id = 0; const pending = new Map();
        socket.onmessage = event => {
            const result = JSON.parse(event.data);
            if (pending.has(result.id)) { const job = pending.get(result.id); pending.delete(result.id); result.error ? job.reject(result.error) : job.resolve(result.result); }
        };
        const call = (method, params = {}) => new Promise((resolve, reject) => {
            const key = ++id;
            const timer = setTimeout(() => { pending.delete(key); reject(new Error('CDP timed out: ' + method)); }, 10000);
            pending.set(key, { resolve: value => { clearTimeout(timer); resolve(value); }, reject: error => { clearTimeout(timer); reject(error); } });
            socket.send(JSON.stringify({ id: key, method, params }));
        });
        const evaluate = async expression => {
            const response = await call('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
            if (response.exceptionDetails) throw new Error(JSON.stringify(response.exceptionDetails));
            return response.result.value;
        };
        inspect = evaluate;
        await call('Network.enable');
        await call('Network.setBlockedURLs', { urls: ['https://*'] });
        if (creating) {
            await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/Cotizaciones' });
            await waitFor(() => evaluate('!!window.Livewire && !!window.jQuery?.confirm && !!document.querySelector("#btnNuevaCotizacion")'), 'quotation listing');
            await evaluate(`document.querySelector('#btnNuevaCotizacion').click(); document.querySelector('#descripcion').value='Borrador conservado'; document.querySelector('#clientes_id_search').click();`);
            await evaluate(`Array.from(document.querySelectorAll('#nuevacotizacion button')).find(b => b.getAttribute('wire:click')?.startsWith('selectOption')).click()`);
            await waitFor(() => evaluate('document.querySelector("#clientes_id").value === "2" && document.querySelector("#contactos_id option[value=\\"1\\"]")'), 'selected customer and contacts');
            assert.equal(await evaluate('!document.querySelector("#nuevacotizacion").classList.contains("hidden")'), true, 'Selecting a customer must keep the form open');
            assert.equal(await evaluate('document.querySelector("#descripcion").value'), 'Borrador conservado');
            await evaluate(`Livewire.find(document.querySelector('[data-livewire-module]').getAttribute('wire:id')).call('$refresh')`);
            assert.equal(await evaluate('!document.querySelector("#nuevacotizacion").classList.contains("hidden")'), true, 'A parent render must preserve the form');
            assert.equal(await evaluate('document.querySelector("#descripcion").value'), 'Borrador conservado');
            await evaluate(`$('#contactos_id').val('1'); $('#formas_pago_id').val('1'); $('#monedas_id').val('1'); $('#ejecutiva_ventas_id').val('1'); document.querySelector('#btnGuardarCotizacion').click();`);
            await waitFor(() => evaluate('document.querySelector("#listaCotizaciones").textContent.includes("Borrador conservado")'), 'saved quotation in listing');
            assert.equal(await evaluate('document.querySelector("#nuevacotizacion").classList.contains("hidden")'), true, 'Saving returns to listing');
            process.stdout.write('Quotation creation browser checks passed: customer, contacts and draft survive selection and parent render.\n');
            return;
        }
        if (copying) {
            await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/Cotizaciones' });
            await waitFor(() => evaluate('!!window.Livewire && typeof copiarCotizacion === "function" && !!window.jQuery.confirm && !!document.querySelector("#oportunidad-100 [onclick^=copiarCotizacion]")'), 'quotation list');
            await evaluate(`document.querySelector('#oportunidad-100 [title="Copiar Cotizacion"]').click();`);
            await waitFor(() => evaluate('!!document.querySelector("[data-quotation-copy]") && !!window.jQuery.confirm'), 'copy draft form');
            assert.equal(await evaluate('location.pathname'), '/Cotizaciones/copiar/50');
            assert.deepEqual(await evaluate('Array.from(document.querySelectorAll("#listaCotizacionesProductos tr")).map(r=>r.dataset.productId)'), ['1', '2']);
            assert.equal(await evaluate('document.querySelector("#precio1").value'), '12.5');
            await evaluate(`window.copyRow=document.querySelector('#cotizacionproducto1'); $('#cantidad1').val('7'); $('#descripcion1').val('Descripción editada en copia'); comentarCotizacionProducto(2);`);
            await waitFor(() => evaluate('!!document.querySelector(".jconfirm textarea")'), 'comment dialog');
            assert.equal(await evaluate('document.querySelector(".jconfirm textarea").value'), 'Comentario 2');
            for (const comment of ['Comentario nuevo', 'Comentario editado', '']) {
                await evaluate(`$('.jconfirm textarea').val(${JSON.stringify(comment)}); $('.jconfirm .btn-blue').click();`);
                await waitFor(() => evaluate('!document.querySelector(".jconfirm")'), 'comment saved');
                assert.equal(await evaluate('document.querySelector("#cotizacionproducto1") === window.copyRow'), true, 'Comment must preserve existing row nodes');
                assert.equal(await evaluate('document.querySelector("#cantidad1").value'), '7');
                assert.deepEqual(await evaluate('Array.from(document.querySelectorAll("#listaCotizacionesProductos tr")).map(r=>r.dataset.productId)'), ['1', '2']);
                if (comment !== '') { await evaluate('comentarCotizacionProducto(2)'); await waitFor(() => evaluate('!!document.querySelector(".jconfirm textarea")'), 'edit comment'); }
            }
            await evaluate(`document.querySelector('#btnCancelarCopiaCotizacion').click();`);
            await waitFor(() => evaluate('location.pathname === "/Cotizaciones" && !!document.querySelector("#listaCotizaciones")'), 'cancel returns to list');
            await evaluate('copiarCotizacion(50)');
            await waitFor(() => evaluate('!!document.querySelector("[data-quotation-copy]") && !!window.jQuery.confirm'), 'second draft');
            await evaluate(`$('#cantidad1').val('7'); $('#precio1').val('30'); $('#descripcion1').val('Descripción editada en copia');
                document.querySelector('#productos_id').value='4'; agregarCotizacionProducto();`);
            await waitFor(() => evaluate('document.querySelectorAll("#listaCotizacionesProductos tr").length === 3'), 'add product to draft');
            await evaluate('eliminarCotizacionProducto(2)');
            await waitFor(() => evaluate('!!document.querySelector(".jconfirm .btn-red")'), 'delete dialog');
            await evaluate(`$('.jconfirm .btn-red').click()`);
            await waitFor(() => evaluate('!document.querySelector("#cotizacionproducto2") && !document.querySelector(".jconfirm")'), 'delete from draft');
            assert.equal(await evaluate('document.querySelector("#cantidad1").value'), '7', 'Deleting another row must preserve unsent edits');
            await evaluate(`document.querySelector('#btnActualizarCotizacion').click();`);
            await waitFor(() => evaluate('location.pathname.startsWith("/detalleCotizacion/") && !document.querySelector("[data-quotation-copy]") && !!document.querySelector("#listaCotizacionesProductos")'), 'new quotation saved');
            assert.deepEqual(await evaluate('Array.from(document.querySelectorAll("#listaCotizacionesProductos tr")).map(r=>r.dataset.productId)'), ['1', '4']);
            assert.equal(await evaluate('document.querySelector("#listaCotizacionesProductos input[id^=cantidad]").value'), '7');
            assert.equal(await evaluate('document.querySelector("#listaCotizacionesProductos input[id^=precio]").value'), '30');
            await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/detalleCotizacion/100?cotizacion_id=50' });
            await waitFor(() => evaluate('!!document.querySelector("#cantidad10")'), 'original still accessible');
            assert.equal(await evaluate('document.querySelector("#cantidad10").value'), '1');
            assert.equal(await evaluate('document.querySelector("#precio10").value'), '12.5');
            assert.equal(await evaluate('document.querySelector("#descripcion10").value'), 'Descripción 1');
            assert.equal(await evaluate('document.querySelector("#cotizacionproducto20").dataset.comment'), 'Comentario 2');
            process.stdout.write('Quotation copy browser checks passed: exact source, comments preserve nodes/order/unsent edits, cancellation, add/delete, save, independent prices and unchanged original.\n');
            return;
        }
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/Marcas' });
        await waitFor(() => evaluate('!!window.Livewire && !!document.querySelector("[data-livewire-module=Marcas]") && !!window.jQuery'), 'Livewire module');
        await waitFor(() => evaluate('!!window.jQuery.confirm'), 'existing dialog library');
        await evaluate(`window.moduleRequests=[]; new PerformanceObserver(list=>list.getEntries().forEach(e=>moduleRequests.push(e.name))).observe({entryTypes:['resource']});
            nuevaMarca();`);
        await waitFor(() => evaluate('!!document.querySelector(".jconfirm #marca")'), 'original create dialog');
        await evaluate(`jQuery('.jconfirm #marca').val('Marca creada Livewire'); jQuery('.jconfirm #descripcion_marca').val('Prueba'); jQuery('.jconfirm-buttons .btn-blue').click();`);
        await waitFor(() => evaluate('document.querySelector("#tablaMarcas").textContent.includes("Marca creada Livewire") && moduleRequests.some(u=>u.includes("/livewire/message/"))'), 'Livewire save and list refresh');
        await waitFor(() => evaluate('document.querySelectorAll("#listaMarcas tr").length===10'), 'server-rendered page after saving');
        assert.equal(await evaluate('moduleRequests.some(u=>/\\/(storeMarca|showMarca|updateMarca|deleteMarca)(?:\\?|$)/.test(u))'), false, 'Dialog must use the component transport');
        await evaluate(`const input=document.querySelector('#buscadormarcas'); input.focus(); input.value='Marca 12'; input.dispatchEvent(new Event('input',{bubbles:true}));`);
        await waitFor(() => evaluate('document.querySelectorAll("#listaMarcas tr").length===1 && document.querySelector("#listaMarcas").textContent.includes("Marca 12")'), 'reactive search');
        await evaluate(`document.querySelector('[data-listing-clear=Marcas]').dispatchEvent(new MouseEvent('click',{bubbles:true}));`);
        await waitFor(() => evaluate('document.querySelectorAll("#listaMarcas tr").length===10'), 'clear search');
        await evaluate(`document.querySelector('#paginacionMarcas a[rel=next]').click();`);
        await waitFor(() => evaluate('document.querySelectorAll("#listaMarcas tr").length===3'), 'pagination');
        assert.equal(await evaluate('document.querySelector("#table_id0").classList.contains("table-ergo")'), true);
        process.stdout.write('Livewire browser checks passed: original dialog, save, component transport, reactive search, clear and pagination.\n');
    } catch (error) {
        if (inspect) console.error(await inspect('({title:document.title,path:location.pathname,copy:!!document.querySelector("[data-quotation-copy]"),copyFunction:typeof copiarCotizacion,confirm:typeof window.jQuery?.confirm,notices:document.querySelector("#toast-container")?.textContent,dialogs:document.querySelector(".jconfirm")?.textContent,listing:document.querySelector("#listaCotizaciones")?.outerHTML.slice(0,2400),rows:Array.from(document.querySelectorAll("tr[id]")).map(r=>r.id)})'));
        throw error;
    } finally {
        socket?.close(); browser.kill(); server.kill();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });

