const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const net = require('node:net');
const assert = require('node:assert/strict');
const { spawn, spawnSync } = require('node:child_process');

(async () => {
    const root = path.resolve(__dirname, '..');
    const folder = fs.mkdtempSync(path.join(os.tmpdir(), 'technology-dashboard-'));
    const database = path.join(folder, 'fixture.sqlite');
    const reservation = net.createServer();
    await new Promise(resolve => reservation.listen(0, '127.0.0.1', resolve));
    const port = reservation.address().port;
    await new Promise(resolve => reservation.close(resolve));
    const env = { ...process.env, TECHNOLOGY_COMPONENT_BROWSER: '1', TECHNOLOGY_COMPONENT_DB: database, TECHNOLOGY_COMPONENT_PORT: String(port) };
    const seed = spawnSync('php', ['vendor/bin/phpunit', 'tests/Feature/CommercialDashboardTest.php', '--filter', 'test_populated_dashboard_renders'], {
        cwd: root, env: { ...env, DASHBOARD_BROWSER_DB: database }, encoding: 'utf8', windowsHide: true
    });
    assert.equal(seed.status, 0, seed.stdout + seed.stderr);
    const server = spawn('php', ['-S', '127.0.0.1:' + port, '-t', 'public', 'tests/fixtures/module-browser-router.php'], { cwd: root, env, windowsHide: true, stdio: 'ignore' });
    const executable = [process.env.ORDERS_TEST_BROWSER, 'C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe'].find(p => p && fs.existsSync(p));
    assert.ok(executable, 'A Chromium browser is required.');
    const browser = spawn(executable, ['--headless=new', '--no-sandbox', '--disable-gpu', '--disable-extensions', '--no-first-run', '--remote-debugging-port=0', '--user-data-dir=' + folder, 'about:blank'], { windowsHide: true, stdio: 'ignore' });
    let socket;
    async function waitFor(check, label) {
        for (let attempt = 0; attempt < 100; attempt++) {
            if (await check()) return;
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        throw new Error('Timed out: ' + label);
    }
    try {
        await waitFor(() => fs.existsSync(path.join(folder, 'DevToolsActivePort')), 'browser');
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
            const timer = setTimeout(() => { pending.delete(key); reject(new Error('CDP timeout: ' + method)); }, 15000);
            pending.set(key, { resolve: value => { clearTimeout(timer); resolve(value); }, reject: error => { clearTimeout(timer); reject(error); } });
            socket.send(JSON.stringify({ id: key, method, params }));
        });
        const evaluate = async expression => {
            const result = await call('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
            if (result.exceptionDetails) throw new Error(JSON.stringify(result.exceptionDetails));
            return result.result.value;
        };
        await call('Emulation.setDeviceMetricsOverride', { width: 1440, height: 1100, deviceScaleFactor: 1, mobile: false });
        await call('Page.navigate', { url: 'http://127.0.0.1:' + port + '/' });
        await waitFor(() => evaluate('!!window.Livewire && !!document.querySelector(".commercial-dashboard")'), 'dashboard');
        await waitFor(() => evaluate('document.querySelector(".commercial-dashboard").getBoundingClientRect().width > 1000'), 'styles');
        assert.equal(await evaluate('document.querySelector(".commercial-sales strong").textContent'), 'S/ 826.00');
        assert.equal(await evaluate('document.documentElement.scrollWidth <= innerWidth'), true, 'No desktop overflow');
        const output = path.join(root, 'storage', 'app', 'dashboard-preview');
        fs.mkdirSync(output, { recursive: true });
        fs.writeFileSync(path.join(output, 'desktop.png'), Buffer.from((await call('Page.captureScreenshot', { captureBeyondViewport: true })).data, 'base64'));
        await evaluate('document.querySelector(".commercial-kpis button:last-child").click()');
        await waitFor(() => evaluate('document.querySelector(".commercial-detail").textContent.includes("OV-7")'), 'order drill down');
        await evaluate('{const select=document.querySelector("#dashboard-currency");select.value="2";select.dispatchEvent(new Event("change",{bubbles:true}))}');
        await waitFor(() => evaluate('document.querySelector(".commercial-sales strong").textContent === "$ 0.00"'), 'currency refresh');
        assert.equal(await evaluate('document.querySelector(".commercial-detail").textContent.includes("No hay documentos")'), true);
        await call('Emulation.setDeviceMetricsOverride', { width: 390, height: 844, deviceScaleFactor: 1, mobile: true });
        await evaluate('{const select=document.querySelector("#dashboard-currency");select.value="1";select.dispatchEvent(new Event("change",{bubbles:true}))}');
        await waitFor(() => evaluate('document.querySelector(".commercial-sales strong").textContent === "S/ 826.00"'), 'mobile data');
        assert.equal(await evaluate('document.documentElement.scrollWidth <= innerWidth'), true, 'No mobile page overflow');
        fs.writeFileSync(path.join(output, 'mobile.png'), Buffer.from((await call('Page.captureScreenshot', { captureBeyondViewport: true })).data, 'base64'));
        process.stdout.write('Dashboard browser checks passed: real Livewire, order drill down, currency filter, empty state, desktop/mobile overflow. Screenshots: ' + output + '\n');
    } finally {
        socket?.close(); browser.kill(); server.kill();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
