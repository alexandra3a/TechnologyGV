<?php

namespace Tests\Feature;

use App\Http\Controllers\ClientesController;
use App\Http\Controllers\MarcasController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\UnidadesMedidasController;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ModuleListingsTest extends TestCase
{
    public static function modules(): array
    {
        return [
            'clientes' => [ClientesController::class, 'empresas', 'razon_social', 2],
            'proveedores' => [ProveedoresController::class, 'empresas', 'razon_social', 1],
            'productos' => [ProductosController::class, 'productos', 'producto', null],
            'marcas' => [MarcasController::class, 'marcas', 'marca', null],
            'unidades' => [UnidadesMedidasController::class, 'unidades_medidas', 'unidad_medida', null],
        ];
    }

    /** @dataProvider modules */
    public function test_search_paginates_all_matches_and_excludes_inactive_records($controller, $table, $field, $type): void
    {
        // Use a dedicated in-memory connection; do not run application migrations.
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create($table, function (Blueprint $schema) {
            $schema->id();
            foreach (['razon_social', 'ruc_dni', 'direccion', 'correo', 'celular', 'telefono',
                'producto', 'numero_parte', 'descripcion', 'marca', 'unidad_medida', 'abreviatura'] as $column) {
                $schema->string($column)->nullable();
            }
            $schema->integer('state');
            $schema->integer('tipos_empresas_id')->nullable();
        });
        for ($i = 1; $i <= 12; $i++) {
            DB::table($table)->insert([$field => 'Coincide '.$i, 'state' => 1, 'tipos_empresas_id' => $type]);
        }
        DB::table($table)->insert([$field => 'Coincide inactivo', 'state' => 0, 'tipos_empresas_id' => $type]);
        DB::table($table)->insert([$field => 'Otro registro', 'state' => 1, 'tipos_empresas_id' => $type]);
        if ($type !== null) {
            DB::table($table)->insert([$field => 'Coincide otro tipo', 'state' => 1, 'tipos_empresas_id' => 3 - $type]);
        }

        $first = $this->listing($controller, ['search' => ' coincide ', 'page' => 1]);
        $this->assertSame(1, $first['state']);
        $this->assertStringContainsString('Coincide 12', $first['tabla']);
        $this->assertStringNotContainsString('inactivo', $first['tabla']);
        $this->assertStringNotContainsString('otro tipo', $first['tabla']);
        $this->assertStringNotContainsString('Otro registro', $first['tabla']);
        $this->assertStringContainsString('page=2', $first['paginacion']);

        if ($controller === ClientesController::class) {
            $request = Request::create('/searchCliente', 'POST', ['termino' => ' coincide ', 'page' => 2]);
            $this->app->instance('request', $request);
            $search = (new ClientesController)->search($request)->getData(true);
            $this->assertSame(1, $search['state']);
            $this->assertSame(12, $search['clientes']['total']);
            $this->assertSame(2, $search['clientes']['current_page']);
            $this->assertStringContainsString('Coincide 1', $search['tabla']);
            $this->assertStringNotContainsString('Coincide 12', $search['tabla']);
            $this->assertStringNotContainsString('Dirección/th>', $search['tabla']);

            $this->actingAs(new User(['name' => 'Prueba', 'email' => 'test@example.test']));
            $http = $this->postJson('/searchCliente', ['termino' => 'coincide', 'page' => 2]);
            $http->assertOk()->assertJsonPath('state', 1)
                ->assertJsonPath('clientes.total', 12)
                ->assertJsonPath('clientes.current_page', 2);
            $this->assertStringContainsString('Coincide 1', $http->json('tabla'));
            $this->assertStringNotContainsString('Coincide 12', $http->json('tabla'));
            $this->postJson('/searchCliente', ['termino' => 'sin coincidencias'])
                ->assertOk()->assertJsonPath('clientes.total', 0);
            $this->postJson('/searchCliente', ['termino' => ''])
                ->assertOk()->assertJsonPath('clientes.total', 13);
            $this->postJson('/searchCliente', ['termino' => 'coincide', 'page' => 10])
                ->assertOk()->assertJsonPath('page', 2);
        }

        $second = $this->listing($controller, ['search' => 'coincide', 'page' => 2]);
        $this->assertStringContainsString('Coincide 1', $second['tabla']);
        $this->assertStringNotContainsString('Coincide 12', $second['tabla']);
        $this->assertMatchesRegularExpression('/>\s*11\s*</', strip_tags($second['tabla'], '<td><p>'));

        $empty = $this->listing($controller, ['search' => 'sin coincidencias']);
        $this->assertStringContainsString('No se encontraron', $empty['tabla']);

        $cleared = $this->listing($controller, ['search' => '']);
        $this->assertStringContainsString('Otro registro', $cleared['tabla']);

        $beyondLast = $this->listing($controller, ['page' => 10]);
        $this->assertSame(2, $beyondLast['page']);
    }

    /** @dataProvider modules */
    public function test_components_keep_the_existing_catalog_views_and_filter_all_pages($controller, $table, $field, $type): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create($table, function (Blueprint $schema) {
            $schema->id();
            foreach (['razon_social', 'ruc_dni', 'direccion', 'correo', 'celular', 'telefono',
                'producto', 'numero_parte', 'descripcion', 'marca', 'unidad_medida', 'abreviatura'] as $column) $schema->string($column)->nullable();
            $schema->integer('state')->default(1);
            $schema->integer('tipos_empresas_id')->nullable();
            $schema->integer('created_by')->nullable(); $schema->integer('updated_by')->nullable(); $schema->timestamps();
        });
        if ($table === 'productos') Schema::create('marcas', fn (Blueprint $t) => [$t->id(), $t->integer('state')]);
        if ($type === 1) Schema::create('monedas', fn (Blueprint $t) => [$t->id(), $t->string('moneda'), $t->integer('state')]);
        for ($i = 1; $i <= 12; $i++) DB::table($table)->insert([$field => 'Coincide '.$i, 'tipos_empresas_id' => $type]);
        DB::table($table)->insert([$field => 'Inactivo', 'state' => 0, 'tipos_empresas_id' => $type]);
        $user = new User(['name' => 'Prueba', 'email' => 'test@example.test']); $user->id = 1;
        $this->actingAs($user);
        $alias = strtolower(str_replace('Controller', '', class_basename($controller)));
        $component = \Livewire\Livewire::test('modules.'.$alias)
            ->assertSee('Coincide 12')->assertDontSee('Inactivo')
            ->call('gotoPage', 2)->assertSee('Coincide 1')->assertDontSee('Coincide 12')
            ->set('search', 'Coincide 12')->assertSet('page', 1)->assertSee('Coincide 12')->assertDontSee('Coincide 11')
            ->call('clearSearch')->assertSee('Coincide 11');
        if ($table === 'marcas') {
            $component->call('operate', 'POST', '/storeMarca', ['marca' => 'Creada con Livewire', 'descripcion' => 'Descripción']);
            $record = DB::table($table)->where('marca', 'Creada con Livewire')->first();
            $this->assertNotNull($record);
            $component->call('operate', 'POST', '/updateMarca', ['id' => $record->id, 'marca' => 'Actualizada', 'descripcion' => 'Descripción']);
            $this->assertDatabaseHas($table, ['id' => $record->id, 'marca' => 'Actualizada']);
            $component->call('operate', 'POST', '/deleteMarca', ['id' => $record->id]);
            $this->assertDatabaseMissing($table, ['id' => $record->id]);
        }
    }

    private function listing(string $controller, array $parameters): array
    {
        $request = Request::create('/listado', 'GET', $parameters, [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
        $this->app->instance('request', $request);

        return (new $controller)->index($request)->getData(true);
    }
}
