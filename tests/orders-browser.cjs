// Exercises real Livewire HTTP requests against an isolated SQLite fixture.
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const net = require('node:net');
const {spawn, spawnSync} = require('node:child_process');
const assert = require('node:assert/strict');

(async () => {
    const root = path.resolve(__dirname, '..');
    const folder = fs.mkdtempSync(path.join(os.tmpdir(), 'technologygv-reactive-'));
    const database = path.join(folder, 'browser.sqlite');
    fs.writeFileSync(database, '');
    const seed = spawnSync('php', ['vendor/bin/phpunit', 'tests/Feature/ReactiveModulesTest.php', '--filter', 'test_browser_fixture'], {
        cwd:root, env:{...process.env, REACTIVE_BROWSER_DB:database}, encoding:'utf8', windowsHide:true
    });
    assert.equal(seed.status, 0, seed.stdout + seed.stderr);
    const reserve = net.createServer();
    await new Promise(resolve => reserve.listen(0, '127.0.0.1', resolve));
    const port = reserve.address().port;
    await new Promise(resolve => reserve.close(resolve));
    const base = 'http://127.0.0.1:' + port;
    const php = spawn('php', ['-S', '127.0.0.1:' + port, '-t', path.join(root,'public'), path.join(root,'tests/reactive-browser-router.php')], {
        cwd:root, env:{...process.env, APP_ENV:'testing', APP_URL:base, DB_CONNECTION:'sqlite', DB_DATABASE:database,
            REACTIVE_BROWSER_DB:database, SESSION_DRIVER:'array', CACHE_DRIVER:'array', MAIL_MAILER:'array'}, windowsHide:true, stdio:['ignore','ignore','pipe']
    });
    let serverErrors = ''; php.stderr.on('data', chunk => { serverErrors = (serverErrors + chunk).slice(-6000); });
    let browser, socket;
    const waitFor = async (check, label) => {
        const deadline = Date.now() + 20000;
        while (Date.now() < deadline) { if (await check()) return; await new Promise(resolve => setTimeout(resolve,100)); }
        throw new Error('Timed out: '+label);
    };
    try {
        await waitFor(async () => { try { return (await fetch(base+'/Marcas')).status===200; } catch { return false; } }, 'PHP server');
        const candidates=[process.env.ORDERS_TEST_BROWSER,'C:/Program Files/Google/Chrome/Application/chrome.exe','C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe'];
        const browserPath=candidates.find(file=>file && fs.existsSync(file));
        assert.ok(browserPath, 'Set ORDERS_TEST_BROWSER to a Chromium browser.');
        const profile=path.join(folder,'chrome');
        browser=spawn(browserPath,['--headless=new','--no-sandbox','--disable-gpu','--remote-debugging-port=0','--user-data-dir='+profile,'about:blank'], {windowsHide:true,stdio:'ignore'});
        const portFile=path.join(profile,'DevToolsActivePort');
        await waitFor(()=>fs.existsSync(portFile),'browser startup');
        const cdpPort=fs.readFileSync(portFile,'utf8').split('\n')[0];
        const target=(await (await fetch('http://127.0.0.1:'+cdpPort+'/json/list')).json()).find(item=>item.type==='page');
        socket=new WebSocket(target.webSocketDebuggerUrl);
        await new Promise((resolve,reject)=>{socket.onopen=resolve;socket.onerror=reject;});
        let sequence=0; const requests=new Map();
        socket.onmessage=event=>{const message=JSON.parse(event.data);if(message.method==='Page.javascriptDialogOpening'){process.stderr.write('Browser dialog: '+message.params.message+'\n');socket.send(JSON.stringify({id:++sequence,method:'Page.handleJavaScriptDialog',params:{accept:true}}));}if(message.method==='Runtime.exceptionThrown'){process.stderr.write('Browser JS: '+JSON.stringify(message.params.exceptionDetails).slice(0,400)+'\n');}if(requests.has(message.id)){const request=requests.get(message.id);requests.delete(message.id);message.error?request.reject(message.error):request.resolve(message.result);}};
        const call=(method,params={})=>new Promise((resolve,reject)=>{const id=++sequence;const timer=setTimeout(()=>{requests.delete(id);reject(new Error('CDP timeout: '+method+' '+String(params.expression||'').slice(0,120)));},15000);requests.set(id,{resolve:value=>{clearTimeout(timer);resolve(value);},reject:error=>{clearTimeout(timer);reject(error);}});socket.send(JSON.stringify({id,method,params}));});
        const evaluate=async expression=>{const result=await call('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});if(result.exceptionDetails)throw new Error(JSON.stringify(result.exceptionDetails));return result.result.value;};
        const navigate=async url=>{process.stdout.write('Open '+url+'\n');await call('Page.navigate',{url:base+url});await waitFor(()=>evaluate(`document.readyState==='complete' && !!window.Livewire && Array.from(document.querySelectorAll('main *')).some(e=>e.hasAttribute('wire:id'))`),'load '+url);};
        const set=async(model,value)=>evaluate(`(()=>{const el=Array.from(document.querySelectorAll('input,select,textarea')).find(e=>['wire:model','wire:model.defer','wire:model.debounce.350ms','wire:model.debounce.400ms','wire:model.debounce.500ms'].some(a=>e.getAttribute(a)===${JSON.stringify(model)}));if(!el)throw Error('Missing model '+${JSON.stringify(model)});el.value=${JSON.stringify(String(value))};el.dispatchEvent(new Event(el.tagName==='SELECT'?'change':'input',{bubbles:true}));})()`);
        const value=async model=>evaluate(`Array.from(document.querySelectorAll('input,select,textarea')).find(e=>['wire:model','wire:model.defer','wire:model.debounce.400ms','wire:model.debounce.500ms'].some(a=>e.getAttribute(a)===${JSON.stringify(model)}))?.value`);
        const click=async(text,scope='main')=>evaluate(`(()=>{const root=document.querySelector(${JSON.stringify(scope)});const el=Array.from(root.querySelectorAll('button,a')).find(e=>e.textContent.trim()===${JSON.stringify(text)});if(!el)throw Error('Missing button '+${JSON.stringify(text)});el.click();})()`);
        const contains=async text=>evaluate(`document.querySelector('main')?.textContent.includes(${JSON.stringify(text)}) || false`);
        await call('Page.enable');await call('Runtime.enable');await call('Network.enable');await call('Network.setBlockedURLs',{urls:['https://*']});
        await call('Emulation.setDeviceMetricsOverride',{width:1440,height:1100,deviceScaleFactor:1,mobile:false});
        await navigate('/Marcas');await click('Nuevo registro');
        await waitFor(()=>evaluate(`getComputedStyle(document.querySelector('.reactive-modal')).display!=='none'`),'catalog form');
        await set('form.marca','Marca navegador');await set('form.descripcion','Creada con Livewire');await click('Guardar','.reactive-modal');
        await waitFor(()=>contains('Marca navegador'),'catalog save');
        await click('Editar');await waitFor(async()=>await value('form.marca')==='Marca navegador' && await evaluate(`getComputedStyle(document.querySelector('.reactive-modal')).display!=='none'`),'catalog edit');
        await set('form.marca','Marca modificada');await click('Guardar','.reactive-modal');await waitFor(()=>contains('Marca modificada'),'catalog update');
        process.stdout.write('Catalog create and edit: OK\n');

        await navigate('/Proveedores');await click('Nuevo registro');
        await waitFor(()=>evaluate(`getComputedStyle(document.querySelector('.reactive-modal')).display!=='none'`),'supplier form');
        await set('form.razon_social','Proveedor navegador');await set('form.ruc_dni','20100000092');
        await set('form.cuentas.0.moneda_id',1);await set('form.cuentas.0.banco','Banco navegador');await set('form.cuentas.0.numero_cuenta','000987');await set('form.cuentas.0.cci','00923456789012345678');
        await click('Guardar','.reactive-modal');await waitFor(()=>contains('Proveedor navegador'),'supplier bank save');
        process.stdout.write('Supplier bank accounts: OK\n');

        await navigate('/ProductosComprarProveedores');
        await evaluate(`document.querySelector('.purchase-pending-row td:nth-child(2)').click()`);
        await waitFor(()=>contains('Comprar seleccionados (1)'),'row selection');await click('Comprar seleccionados (1)');
        await waitFor(()=>contains('Nueva orden de compra'),'purchase form');
        assert.equal(await evaluate(`Array.from(document.querySelectorAll('input')).some(e=>e.getAttribute('wire:model.debounce.350ms')==='search')`),false);
        await set('form.proveedores_id',1);await waitFor(async()=>await value('form.numero_cuenta')==='000123','currency bank account');
        await set('form.ejecutivo','Contacto escrito');await set('form.lineas.0.cantidad',2);await set('form.lineas.0.costo',4);
        await waitFor(()=>contains('9.44'),'purchase totals');await click('Guardar orden');
        await waitFor(()=>contains('Historial de seguimiento'),'purchase saved');
        const pdfUrl=await evaluate(`Array.from(document.querySelectorAll('main a')).find(e=>e.textContent==='Vista previa PDF').href`);
        assert.equal(Buffer.from(await (await fetch(pdfUrl)).arrayBuffer()).subarray(0,5).toString(),'%PDF-');
        await click('Volver al listado');await waitFor(()=>contains('Productos por comprar'),'return to pending list');
        assert.equal(await contains('10 / 2 / 8'),true);
        process.stdout.write('Row selection, partial purchase, bank account, PDF and return: OK\n');

        await navigate('/detalleCotizacion/10?cotizacion_id=20');
        await set('lineas.1.precio',15);await waitFor(async()=>await value('lineas.1.margen')==='50','price and margin');
        await click('Guardar');await waitFor(()=>contains('Producto guardado.'),'quotation line save');
        await evaluate(`document.querySelector('#cotizacion_producto_reactivo_search').click()`);
        await waitFor(()=>evaluate(`Array.from(document.querySelectorAll('button')).some(e=>e.getAttribute('wire:click')==="selectOption('1')" && getComputedStyle(e).display!=='none')`),'product selector');
        await evaluate(`Array.from(document.querySelectorAll('button')).find(e=>e.getAttribute('wire:click')==="selectOption('1')").click()`);
        await waitFor(()=>evaluate(`Array.from(document.querySelectorAll('tr')).filter(e=>(e.getAttribute('wire:key')||'').startsWith('linea-cotizacion-')).length===2`),'insert quotation product');
        process.stdout.write('Quotation price, margin and product insertion: OK\n');

        await navigate('/detalleOrdenVenta/1');await set('estado',2);await click('Guardar estado');await waitFor(()=>contains('Orden de venta actualizada.'),'sale status save');
        await navigate('/detalleOrdenVenta/1');assert.equal(await value('estado'),'2');
        for(const url of ['/','/UnidadesMedidas','/Productos','/Clientes','/Personas','/Oportunidades','/Cotizaciones','/OrdenVenta','/OrdenCompra'])await navigate(url);
        await call('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:false});
        const shot=await call('Page.captureScreenshot',{format:'png',captureBeyondViewport:true});fs.writeFileSync(path.join(folder,'reactive-mobile.png'),Buffer.from(shot.data,'base64'));
        process.stdout.write('Sales status and all module pages: OK\nScreenshot: '+path.join(folder,'reactive-mobile.png')+'\n');
    } catch(error) {
        fs.writeFileSync(path.join(folder,'server.log'),serverErrors);process.stderr.write('Server log: '+path.join(folder,'server.log')+'\n');throw error;
    } finally {
        if(socket)socket.close();if(browser)browser.kill();php.kill();
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
