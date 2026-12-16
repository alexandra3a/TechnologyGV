<?php

namespace Tests\Feature;

use App\Http\Livewire\Components\ProductSelect;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ProductSelectTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('producto');
            $table->string('numero_parte');
            $table->string('descripcion')->nullable();
            $table->integer('state')->default(1);
        });
        for ($id = 1; $id <= 205; $id++) {
            DB::table('productos')->insert([
                'id' => $id, 'producto' => 'Articulo '.$id,
                'numero_parte' => 'PARTE-'.$id, 'descripcion' => 'Detalle '.$id,
            ]);
        }
        DB::table('productos')->insert([
            'id' => 206, 'producto' => 'Inactivo', 'numero_parte' => 'BAJA', 'state' => 0,
        ]);
    }

    public function test_it_loads_products_in_batches_of_100_without_duplicates(): void
    {
        $component = Livewire::test(ProductSelect::class, ['label' => 'Producto', 'name' => 'productos_id']);
        $this->assertCount(100, $component->instance()->filteredOptions);
        $component->assertSet('hasMore', true)->assertSee('Cargar 100 más');
        $component->call('loadMore');
        $this->assertCount(200, $component->instance()->filteredOptions);
        $component->call('loadMore')->assertSet('hasMore', false)->assertDontSee('Cargar 100 más');
        $options = $component->instance()->filteredOptions;
        $this->assertCount(205, $options);
        $this->assertCount(205, array_unique(array_column($options, 'value')));
    }

    public function test_empty_initial_selection_does_not_query_a_numeric_id_with_empty_text(): void
    {
        DB::enableQueryLog();
        DB::flushQueryLog();

        Livewire::test(ProductSelect::class, ['label' => 'Producto', 'name' => 'productos_id'])
            ->assertSet('selected', '')->assertSet('selectedLabel', '');

        foreach (DB::getQueryLog() as $query) {
            $this->assertNotContains('', $query['bindings'], $query['query']);
        }
        DB::disableQueryLog();
    }

    public function test_search_includes_unloaded_products_and_resets_the_batch(): void
    {
        $component = Livewire::test(ProductSelect::class, ['label' => 'Producto', 'name' => 'productos_id'])
            ->call('loadMore')->set('search', 'PARTE-205')
            ->assertSet('visibleCount', 100)->assertSee('Articulo 205')->assertSet('hasMore', false);
        $this->assertCount(1, $component->instance()->filteredOptions);
        $component->set('search', '')->assertSet('hasMore', true);
        $this->assertCount(100, $component->instance()->filteredOptions);
        $component->set('search', 'Inactivo');
        $this->assertCount(0, $component->instance()->filteredOptions);
    }

    public function test_selecting_a_product_keeps_the_event_used_to_insert_it(): void
    {
        Livewire::test(ProductSelect::class, ['label' => 'Producto', 'name' => 'productos_id'])
            ->set('search', 'PARTE-205')->call('selectOption', '205')
            ->assertSet('selected', '205')->assertSet('selectedLabel', '205 - PARTE-205 - Articulo 205')
            ->assertDispatchedBrowserEvent('searchable-select-updated', [
                'name' => 'productos_id', 'value' => '205', 'label' => '205 - PARTE-205 - Articulo 205',
            ]);
    }
}
