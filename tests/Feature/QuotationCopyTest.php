<?php

namespace Tests\Feature;

use App\Http\Livewire\Cotizaciones\Copy;
use App\Models\{CotizacionesProductos, TipoUsuario, User};
use App\Services\QuotationCopies;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
use Livewire\Livewire;
use Tests\TestCase;

class QuotationCopyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'jetstream.features' => []]);
        DB::purge('sqlite');
        Schema::create('empresas', function (Blueprint $t) {
            $t->id(); $t->integer('tipos_empresas_id'); $t->string('razon_social'); $t->string('ruc_dni'); $t->string('direccion')->nullable(); $t->integer('state')->default(1);
        });
        Schema::create('personas', function (Blueprint $t) {
            $t->id(); $t->integer('empresas_id'); $t->string('nombres'); $t->string('apellidos')->nullable(); $t->string('celular')->nullable(); $t->string('correo')->nullable(); $t->integer('state')->default(1);
        });
        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('email'); $t->integer('tipos_usuarios_id')->default(2); $t->integer('state')->default(1); });
        Schema::create('estados', function (Blueprint $t) { $t->id(); $t->string('estado'); $t->string('color')->default(''); $t->integer('state')->default(1); });
        Schema::create('monedas', function (Blueprint $t) { $t->id(); $t->string('moneda'); $t->string('simbolo'); $t->integer('state')->default(1); });
        Schema::create('formas_pago', function (Blueprint $t) { $t->id(); $t->string('forma_pago'); $t->string('abreviatura'); $t->integer('state')->default(1); });
        Schema::create('tiempos_validez', function (Blueprint $t) { $t->id(); $t->string('tiempo_validez')->nullable(); $t->integer('state')->default(1); });
        Schema::create('productos', function (Blueprint $t) { $t->id(); $t->string('producto'); $t->string('numero_parte')->nullable(); $t->string('descripcion')->nullable(); $t->integer('state')->default(1); });
        Schema::create('secuencia', function (Blueprint $t) { $t->id(); $t->integer('secuencia'); $t->timestamps(); });
        foreach (['oportunidades', 'cotizaciones'] as $table) Schema::create($table, function (Blueprint $t) use ($table) {
            $t->id(); $t->string('descripcion')->nullable(); $t->string('numero')->nullable(); $t->integer('secuencia')->nullable();
            $t->integer('estados_id')->default(5); $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
            if ($table === 'cotizaciones') { $t->integer('oportunidades_id'); $t->integer('tiempos_validez_id')->default(1); }
            else {
                foreach (['clientes_id', 'contactos_id', 'formas_pago_id', 'monedas_id', 'ejecutiva_ventas_id'] as $field) $t->integer($field)->nullable();
                foreach (['monto_subtotal', 'monto_igv', 'monto_total'] as $field) $t->decimal($field)->default(0);
            }
        });
        Schema::create('cotizaciones_productos', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->integer('productos_id')->nullable(); $t->integer('proveedores_id')->nullable();
            foreach (['descripcion_producto', 'stock', 'comentario', 'comentarios', 'disponibilidad'] as $field) $t->text($field)->nullable();
            foreach (['cantidad', 'costo', 'margen_ganancia', 'precio', 'importe_subtotal', 'importe_igv', 'importe_total'] as $field) $t->decimal($field)->nullable();
            $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        DB::table('empresas')->insert([['id' => 1, 'tipos_empresas_id' => 1, 'razon_social' => 'Proveedor', 'ruc_dni' => '20100000001'],
            ['id' => 2, 'tipos_empresas_id' => 2, 'razon_social' => 'Cliente', 'ruc_dni' => '20100000002']]);
        DB::table('personas')->insert(['id' => 1, 'empresas_id' => 2, 'nombres' => 'Contacto']);
        DB::table('users')->insert(['id' => 1, 'name' => 'Ventas', 'email' => 'ventas@example.test']);
        DB::table('estados')->insert([['id' => 1, 'estado' => 'Registrado'], ['id' => 5, 'estado' => 'Aprobado']]);
        DB::table('monedas')->insert(['id' => 1, 'moneda' => 'Soles', 'simbolo' => 'S/']);
        DB::table('formas_pago')->insert(['id' => 1, 'forma_pago' => 'Contado', 'abreviatura' => 'CON']);
        for ($id = 1; $id <= 4; $id++) DB::table('productos')->insert(['id' => $id, 'producto' => 'Producto '.$id, 'numero_parte' => 'PARTE-'.$id]);
        DB::table('secuencia')->insert(['id' => 1, 'secuencia' => 700]);
        DB::table('oportunidades')->insert([['id' => 100, 'descripcion' => 'Original', 'clientes_id' => 2, 'contactos_id' => 1, 'formas_pago_id' => 1, 'monedas_id' => 1, 'ejecutiva_ventas_id' => 1],
            ['id' => 200, 'descripcion' => 'Ajena', 'clientes_id' => 2, 'contactos_id' => 1, 'formas_pago_id' => 1, 'monedas_id' => 1, 'ejecutiva_ventas_id' => 1]]);
        DB::table('cotizaciones')->insert([['id' => 50, 'oportunidades_id' => 100], ['id' => 49, 'oportunidades_id' => 100], ['id' => 100, 'oportunidades_id' => 200]]);
        foreach ([[10, 50, 1, 1], [20, 50, 2, 1], [30, 50, 3, 0], [90, 100, 4, 1], [91, 49, 3, 1]] as [$id, $quote, $product, $state]) {
            DB::table('cotizaciones_productos')->insert(['id' => $id, 'cotizaciones_id' => $quote, 'productos_id' => $product, 'state' => $state,
                'proveedores_id' => 1, 'descripcion_producto' => 'Descripción '.$product, 'stock' => 'STOCK', 'comentario' => 'Comentario '.$product,
                'cantidad' => $product, 'costo' => 10, 'margen_ganancia' => 25, 'precio' => 12.5, 'importe_subtotal' => $product * 12.5,
                'importe_igv' => $product * 2.25, 'importe_total' => $product * 14.75, 'created_by' => 1, 'created_at' => '2026-12-01 10:00:00']);
        }
        $user = User::find(1); $user->setRelation('TipoUsuario', new TipoUsuario(['tipo' => 'Administradora'])); $this->actingAs($user);
    }

    private function originals(): array
    {
        return [DB::table('oportunidades')->whereIn('id', [100, 200])->orderBy('id')->get()->toArray(),
            DB::table('cotizaciones')->whereIn('id', [50, 49, 100])->orderBy('id')->get()->toArray(),
            DB::table('cotizaciones_productos')->whereIn('cotizaciones_id', [50, 49, 100])->orderBy('id')->get()->toArray()];
    }

    private function counts(): array
    {
        return [DB::table('oportunidades')->count(), DB::table('cotizaciones')->count(), DB::table('cotizaciones_productos')->count(), DB::table('secuencia')->value('secuencia')];
    }

    public function test_1_starting_a_copy_preserves_every_original_field_and_loads_only_its_active_lines(): void
    {
        $before = $this->originals(); $counts = $this->counts();
        $listing = $this->get('/Cotizaciones')->assertOk();
        preg_match_all('/copiarCotizacion\(([^)]*)\)/', $listing->getContent(), $calls);
        $this->assertContains('50', $calls[1]);
        $this->postJson('/copyCotizacion', ['cotizaciones_id' => 50, 'oportunidades_id' => 100])->assertOk()
            ->assertJsonPath('draft.lines.0.productos_id', 1)->assertJsonPath('draft.lines.1.productos_id', 2)->assertJsonCount(2, 'draft.lines');
        Livewire::test(Copy::class, ['recordId' => 50])->assertSee('Nueva cotización')
            ->assertSee('Descripción 1')->assertSee('Descripción 2')->assertDontSee('Descripción 3')->assertDontSee('Descripción 4')
            ->assertSet('draftLines.1.cantidad', 1)->assertSet('draftLines.1.precio', 12.5)->assertSet('draftLines.1.comentario', 'Comentario 1');
        $this->assertEquals($before, $this->originals()); $this->assertSame($counts, $this->counts());
        if ($target = getenv('QUOTATION_COPY_BROWSER_DB')) DB::statement('VACUUM INTO ?', [$target]);
    }

    public function test_2_edit_add_and_remove_products_changes_only_the_saved_new_quotation(): void
    {
        $before = $this->originals();
        $copy = Livewire::test(Copy::class, ['recordId' => 50])
            ->call('operate', 'POST', '/updateCotizacionProducto', ['cotizacionesproducto_id' => 1, 'descripcion_producto' => 'Nueva descripción', 'cantidad' => 4, 'costo' => 15, 'margen' => 20])
            ->call('operate', 'POST', '/storeCotizacionProducto', ['productos_id' => 4])
            ->call('operate', 'POST', '/deleteCotizacionProducto', ['id' => 2]);
        $this->assertEquals($before, $this->originals());
        $copy->call('operate', 'POST', '/copyCotizacion'); $id = $copy->get('savedQuotationId');
        $this->assertNotNull($id);
        $this->assertSame([1, 4], DB::table('cotizaciones_productos')->where('cotizaciones_id', $id)->orderBy('id')->pluck('productos_id')->all());
        $this->assertDatabaseHas('cotizaciones_productos', ['cotizaciones_id' => $id, 'descripcion_producto' => 'Nueva descripción', 'cantidad' => 4, 'precio' => 18]);
        $this->assertEquals($before, $this->originals());
    }

    public function test_3_adding_editing_and_removing_comments_keeps_order_and_product_association(): void
    {
        $before = $this->originals(); $copy = Livewire::test(Copy::class, ['recordId' => 50]);
        foreach (['Nuevo', 'Editado', ''] as $comment) {
            $copy->call('operate', 'POST', '/comentCotizacionProducto', ['id' => 2, 'comentario' => $comment]);
            $this->assertSame([1, 2], array_keys($copy->get('draftLines')));
            $copy->assertSet('draftLines.1.comentario', 'Comentario 1')->assertSet('draftLines.2.comentario', $comment);
            $this->assertEquals($before, $this->originals());
        }
        $copy->call('operate', 'POST', '/copyCotizacion'); $id = $copy->get('savedQuotationId');
        $lines = DB::table('cotizaciones_productos')->where('cotizaciones_id', $id)->orderBy('id')->get();
        foreach (['Agregado', 'Corregido', ''] as $comment) {
            $this->postJson('/comentCotizacionProducto', ['id' => $lines[1]->id, 'cotizaciones_id' => $id, 'comentario' => $comment])->assertOk()
                ->assertJsonPath('cotizacionesproductos.0.productos_id', 1)->assertJsonPath('cotizacionesproductos.1.productos_id', 2);
            $this->assertDatabaseHas('cotizaciones_productos', ['id' => $lines[0]->id, 'comentario' => 'Comentario 1']);
            $this->assertEquals($before, $this->originals());
        }
    }

    public function test_4_cancelling_after_edits_creates_no_records_and_does_not_consume_a_number(): void
    {
        $before = $this->originals(); $counts = $this->counts();
        $copy = Livewire::test(Copy::class, ['recordId' => 50])
            ->call('operate', 'POST', '/storeCotizacionProducto', ['productos_id' => 4])
            ->call('operate', 'POST', '/comentCotizacionProducto', ['id' => 1, 'comentario' => 'Descartar'])
            ->call('operate', 'POST', '/updateCotizacionProducto', ['cotizacionesproducto_id' => 1, 'cantidad' => 99, 'costo' => 1, 'margen' => 0])
            ->call('cancel')->assertRedirect(route('cotizaciones'));
        $copy->call('operate', 'POST', '/copyCotizacion');
        $this->assertSame($counts, $this->counts()); $this->assertEquals($before, $this->originals());
    }

    public function test_5_new_records_have_their_own_ids_and_later_edits_cannot_target_original_details(): void
    {
        $before = $this->originals(); $draft = app(QuotationCopies::class)->snapshot(50);
        $id = $this->postJson('/copyCotizacion', ['cotizaciones_id' => 50, 'header' => $draft['header'], 'lineas' => $draft['lines']])->assertCreated()->json('cotizacion.id');
        $this->assertNotSame(50, $id);
        $quote = DB::table('cotizaciones')->find($id); $this->assertNotSame(100, $quote->oportunidades_id);
        $lines = DB::table('cotizaciones_productos')->where('cotizaciones_id', $id)->orderBy('id')->get();
        foreach ($lines as $line) $this->assertNotContains($line->id, [10, 20, 30, 90, 91]);
        $this->postJson('/updateCotizacionProducto', ['cotizacionesproducto_id' => $lines[0]->id, 'cotizaciones_id' => $id,
            'descripcion_producto' => 'Cambio posterior', 'cantidad' => 7, 'costo' => 4, 'margen' => 50])->assertOk();
        $this->assertDatabaseHas('cotizaciones_productos', ['id' => $lines[0]->id, 'descripcion_producto' => 'Cambio posterior', 'precio' => 6]);
        $this->postJson('/comentCotizacionProducto', ['id' => 10, 'cotizaciones_id' => $id, 'comentario' => 'No permitido'])->assertNotFound();
        $this->postJson('/deleteCotizacionProducto', ['id' => 10, 'cotizaciones_id' => $id])->assertNotFound();
        $this->postJson('/updateCotizacionProducto', ['cotizacionesproducto_id' => 10, 'cotizaciones_id' => $id, 'cantidad' => 9])->assertNotFound();
        $this->postJson('/updateCotizacion', ['cotizaciones_id' => $id, 'oportunidades_id' => 100])->assertNotFound();
        $this->assertEquals($before, $this->originals());
    }

    public function test_6_before_after_comparisons_and_sql_audit_show_no_original_updates_or_deletes(): void
    {
        $before = $this->originals(); $mutations = [];
        DB::listen(function ($query) use (&$mutations) { if (preg_match('/^(update|delete)/i', $query->sql)) $mutations[] = [$query->sql, $query->bindings]; });
        $copy = Livewire::test(Copy::class, ['recordId' => 50])->call('operate', 'POST', '/comentCotizacionProducto', ['id' => 1, 'comentario' => 'Copia']);
        $this->assertEquals($before, $this->originals());
        $copy->call('operate', 'POST', '/copyCotizacion'); $this->assertEquals($before, $this->originals());
        Livewire::test(Copy::class, ['recordId' => 50])->call('operate', 'POST', '/deleteCotizacionProducto', ['id' => 1])->call('cancel');
        $this->assertEquals($before, $this->originals());
        foreach ($mutations as [$sql, $bindings]) {
            if (str_contains($sql, '"oportunidades"')) $this->assertNotContains(end($bindings), [100, 200]);
            if (str_contains($sql, '"cotizaciones_productos"')) $this->assertNotContains(end($bindings), [10, 20, 30, 90, 91]);
            if (str_contains($sql, '"cotizaciones"')) $this->assertNotContains(end($bindings), [50, 49, 100]);
        }
        $this->assertNotEmpty($mutations); // Audit includes the new opportunity totals and sequence update.
    }

    public function test_a_failed_save_rolls_back_headers_details_and_sequence(): void
    {
        $before = $this->originals(); $counts = $this->counts(); $created = 0;
        CotizacionesProductos::creating(function () use (&$created) { if (++$created === 2) throw new \RuntimeException('Simulated insert failure'); });
        try {
            $draft = app(QuotationCopies::class)->snapshot(50);
            app(QuotationCopies::class)->save(50, $draft['header'], $draft['lines']);
            $this->fail('Expected insert failure');
        } catch (\RuntimeException $e) { $this->assertSame('Simulated insert failure', $e->getMessage()); }
        finally { CotizacionesProductos::flushEventListeners(); }
        $this->assertEquals($before, $this->originals()); $this->assertSame($counts, $this->counts());
    }

    public function test_copy_refuses_mismatched_opportunity_and_quotation_ids(): void
    {
        $counts = $this->counts(); $before = $this->originals();
        $this->postJson('/copyCotizacion', ['cotizaciones_id' => 50, 'oportunidades_id' => 200])->assertUnprocessable();
        $this->assertSame($counts, $this->counts()); $this->assertEquals($before, $this->originals());
    }

    public function test_saved_copy_editor_keeps_the_explicit_id_even_when_opportunity_ids_collide(): void
    {
        $draft = app(QuotationCopies::class)->snapshot(50); $quote = app(QuotationCopies::class)->save(50, $draft['header'], $draft['lines']);
        DB::table('cotizaciones')->insert(['id' => $quote->oportunidades_id, 'oportunidades_id' => $quote->oportunidades_id]);
        DB::table('cotizaciones_productos')->insert(['cotizaciones_id' => $quote->oportunidades_id, 'productos_id' => 4, 'descripcion_producto' => 'Producto intruso']);
        $this->get('/detalleCotizacion/'.$quote->oportunidades_id.'?cotizacion_id='.$quote->id)->assertOk()->assertSee('Descripción 1')->assertDontSee('Producto intruso');
    }
}
