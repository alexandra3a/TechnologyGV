<?php

// Isolated localhost browser harness. Never serves the development database.
if (getenv('APP_ENV') !== 'testing' || !getenv('REACTIVE_BROWSER_DB') || !is_file(getenv('REACTIVE_BROWSER_DB'))) {
    http_response_code(403); exit;
}
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$public = realpath(__DIR__.'/../public');
$asset = realpath($public.$path);
if ($path !== '/' && $asset && str_starts_with($asset, $public.DIRECTORY_SEPARATOR) && is_file($asset)) return false;
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'sqlite', 'database.connections.sqlite.database'=>getenv('REACTIVE_BROWSER_DB'), 'jetstream.features'=>[]]);
$sessionDirectory = dirname(getenv('REACTIVE_BROWSER_DB')).'/sessions';
Illuminate\Support\Facades\File::ensureDirectoryExists($sessionDirectory);
config(['session.driver'=>'file','session.files'=>$sessionDirectory,'session.domain'=>null,'session.secure'=>false,'session.cookie'=>'reactive_browser']);
$user = App\Models\User::firstOrFail();
$user->setRelation('TipoUsuario', new App\Models\TipoUsuario(['tipo'=>'Administradora']));
Illuminate\Support\Facades\Auth::setUser($user);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());
$response->send();
$kernel->terminate($request, $response);
