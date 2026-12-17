<?php

// Isolated browser fixture. Never connects to the configured application database.
if (getenv('TECHNOLOGY_COMPONENT_BROWSER') !== '1' || !getenv('TECHNOLOGY_COMPONENT_DB')) {
    http_response_code(404); exit;
}
$root = dirname(__DIR__, 2);
if (PHP_SAPI !== 'cli' && is_file($root.'/public'.parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) return false;
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$request = Illuminate\Http\Request::capture();
$app->instance('request', $request);
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => getenv('TECHNOLOGY_COMPONENT_DB'),
    'jetstream.features' => [], 'session.driver' => 'file', 'session.secure' => false,
    'session.files' => dirname(getenv('TECHNOLOGY_COMPONENT_DB')).'/sessions', 'cache.default' => 'array',
    'app.url' => 'http://127.0.0.1:'.getenv('TECHNOLOGY_COMPONENT_PORT')]);
Illuminate\Support\Facades\DB::purge('sqlite');
if (!is_dir(config('session.files'))) mkdir(config('session.files'));
if (PHP_SAPI === 'cli') {
    $schema = Illuminate\Support\Facades\Schema::getFacadeRoot();
    $schema->create('marcas', function ($t) {
        $t->id(); $t->string('marca'); $t->string('descripcion')->nullable(); $t->integer('state')->default(1);
        $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
    });
    $schema->create('users', function ($t) { $t->id(); $t->string('name'); $t->string('email'); });
    Illuminate\Support\Facades\DB::table('users')->insert(['id' => 1, 'name' => 'Prueba de componentes', 'email' => 'browser@example.test']);
    for ($i = 1; $i <= 12; $i++) Illuminate\Support\Facades\DB::table('marcas')->insert(['marca' => 'Marca '.$i]);
    exit;
}
$user = App\Models\User::findOrFail(1);
$user->setRelation('TipoUsuario', new App\Models\TipoUsuario(['tipo' => 'Administradora']));
Illuminate\Support\Facades\Auth::setUser($user);
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
