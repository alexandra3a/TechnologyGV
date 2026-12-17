<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\{DB, Schema};
use Illuminate\Database\Schema\Blueprint;
use Livewire\Livewire;
use Tests\TestCase;

class ReactiveModulesTest extends TestCase
{
    use \Tests\Concerns\BuildsCommercialDatabase;

    protected function tearDown(): void
    {
        \Illuminate\Pagination\Paginator::defaultView('pagination::tailwind');
        \Illuminate\Pagination\Paginator::defaultSimpleView('pagination::simple-tailwind');
        parent::tearDown();
    }

    public static function catalogs(): array
    {
        return [
            'marcas' => [\App\Http\Livewire\Catalogos\Marcas::class, 'marcas', ['marca'=>'Marca nueva','descripcion'=>'Descripción']],
            'unidades' => [\App\Http\Livewire\Catalogos\Unidades::class, 'unidades_medidas', ['unidad_medida'=>'Unidad nueva','abreviatura'=>'UN']],
            'productos' => [\App\Http\Livewire\Catalogos\Productos::class, 'productos', ['producto'=>'Producto nuevo','numero_parte'=>'NP-01','descripcion'=>'Descripción','marcas_id'=>'','unidades_medidas_id'=>'']],
            'clientes' => [\App\Http\Livewire\Catalogos\Clientes::class, 'empresas', ['razon_social'=>'Cliente nuevo','ruc_dni'=>'20100000090','direccion'=>'Lima','correo'=>'cliente@example.test','celular'=>'','telefono'=>'']],
            'contactos' => [\App\Http\Livewire\Catalogos\Personas::class, 'personas', ['nombres'=>'Contacto nuevo','apellidos'=>'Apellido','empresas_id'=>3,'cargo'=>'Ventas','correo'=>'persona@example.test','celular'=>'','telefono'=>'']],
            'proveedores' => [\App\Http\Livewire\Catalogos\Proveedores::class, 'empresas', ['razon_social'=>'Proveedor nuevo','ruc_dni'=>'20100000091','direccion'=>'Lima','correo'=>'proveedor@example.test','celular'=>'','telefono'=>'',
                'cuentas'=>[['moneda_id'=>1,'banco'=>'Banco prueba','numero_cuenta'=>'0012345','cci'=>'00123456789012345678']]]],
        ];
    }

    /** @dataProvider catalogs */
    public function test_catalogs_create_edit_search_and_preserve_history_on_delete(string $component, string $table, array $data): void
    {
        $field = array_key_first($data); $value = $data[$field];
        $test = Livewire::test($component)->call('create')->set('form', $data)->call('save')->assertHasNoErrors()->assertSet('showForm', false);
        $record = DB::table($table)->where($field, $value)->first(); $this->assertNotNull($record);
        $test->set('search', $value)->assertSee($value)->call('edit', $record->id)->set('form.'.$field, $value.' editado')->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas($table, ['id'=>$record->id, $field=>$value.' editado']);
        $test->call('confirmDelete', $record->id)->call('delete')->assertHasNoErrors();
        $this->assertDatabaseHas($table, ['id'=>$record->id,'state'=>0]);
    }

    public function test_catalog_validation_and_company_scope_are_enforced(): void
    {
        Livewire::test(\App\Http\Livewire\Catalogos\Clientes::class)->call('create')->call('save')->assertHasErrors(['form.razon_social','form.ruc_dni']);
        $this->assertDatabaseHas('empresas',['id'=>1,'tipos_empresas_id'=>1]);
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(\App\Http\Livewire\Catalogos\Clientes::class)->call('edit', 1);
    }

    public function test_native_purchase_filters_accounts_and_creates_partial_purchase(): void
    {
        DB::table('proveedores_cuentas')->insert(['id'=>1,'proveedores_id'=>1,'moneda_id'=>1,'banco'=>'Banco Soles','numero_cuenta'=>'000123','cci'=>'00123456789012345678']);
        DB::table('proveedores_cuentas')->insert(['id'=>2,'proveedores_id'=>1,'moneda_id'=>2,'banco'=>'Banco Dolares','numero_cuenta'=>'000456','cci'=>'00223456789012345678']);
        $test = Livewire::test(\App\Http\Livewire\Compras\Editor::class, ['selected'=>[1]])
            ->assertSet('showPending', false)->assertSee('VEN-001')->set('form.proveedores_id',1)
            ->assertSet('form.numero_cuenta','000123')->set('form.moneda_id',2)->assertSet('form.numero_cuenta','000456')
            ->set('form.lineas.0.cantidad',2)->set('form.lineas.0.costo',3)->set('form.ejecutivo','Contacto libre')->call('save')->assertHasNoErrors();
        $order = \App\Models\OrdenCompra::where('proveedores_id',1)->firstOrFail();
        $test->assertRedirect(route('showOrdenCompra',$order->id));
        $this->assertSame('000456',$order->numero_cuenta); $this->assertEquals(7.08,$order->monto_total);
        $edit = Livewire::test(\App\Http\Livewire\Compras\Editor::class,['orderId'=>$order->id])->set('form.lineas.0.cantidad',3)->call('save')->assertHasNoErrors();
        $this->assertEquals(10.62,$order->fresh()->monto_total);
    }

    public function test_native_purchase_cannot_overallocate_and_retains_the_form_on_error(): void
    {
        Livewire::test(\App\Http\Livewire\Compras\Editor::class,['selected'=>[1]])->set('form.proveedores_id',1)
            ->set('form.lineas.0.cantidad',11)->set('form.lineas.0.costo',10)->call('save')->assertHasErrors()
            ->assertSet('form.lineas.0.cantidad',11);
        $this->assertDatabaseCount('orden_compra',1);
    }

    public function test_native_quotations_create_copy_and_edit_lines_with_persisted_totals(): void
    {
        $test=Livewire::test(\App\Http\Livewire\Comercial\Cotizaciones::class)->call('create')->set('form',[
            'descripcion'=>'Proyecto reactivo','clientes_id'=>3,'contactos_id'=>'','monedas_id'=>1,'formas_pago_id'=>1,'ejecutiva_ventas_id'=>1,'estados_id'=>1,
        ])->call('save')->assertHasNoErrors();
        $quote=\App\Models\Cotizaciones::where('descripcion','Proyecto reactivo')->firstOrFail();
        $editor=Livewire::test(\App\Http\Livewire\Cotizaciones\Editor::class,['oportunidadId'=>$quote->oportunidades_id,'cotizacionId'=>$quote->id])->call('addProduct',1);
        $line=$quote->ProductosActivos()->firstOrFail();
        $editor->set('lineas.'.$line->id.'.cantidad',2)->set('lineas.'.$line->id.'.costo',10)->set('lineas.'.$line->id.'.margen',20)->call('saveLine',$line->id)->assertHasNoErrors();
        $this->assertDatabaseHas('cotizaciones_productos',['id'=>$line->id,'precio'=>12,'importe_subtotal'=>24]);
        Livewire::test(\App\Http\Livewire\Comercial\Cotizaciones::class)->call('copy',$quote->id)->assertHasNoErrors();
        $this->assertSame(2,\App\Models\Cotizaciones::where('descripcion','Proyecto reactivo')->count());
    }

    public function test_native_sale_updates_status_and_rejects_mutating_the_route_id(): void
    {
        Livewire::test(\App\Http\Livewire\Ventas\Detalle::class,['orderId'=>1])->set('estado',2)->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('orden_venta',['id'=>1,'estados_id'=>2]);
        Livewire::test(\App\Http\Livewire\Ventas\Detalle::class,['orderId'=>1])->set('orderId',9)->assertForbidden();
    }

    public function test_native_quotation_upload_registers_customer_po_without_duplicating_demand(): void
    {
        $opportunity=app(\App\Services\Quotations::class)->save(['descripcion'=>'OC nativa','clientes_id'=>3,'contactos_id'=>'','monedas_id'=>1,'formas_pago_id'=>1,'ejecutiva_ventas_id'=>1,'estados_id'=>1],null,true);
        $quote=\App\Models\Cotizaciones::where('oportunidades_id',$opportunity->id)->firstOrFail();
        $editor=Livewire::test(\App\Http\Livewire\Cotizaciones\Editor::class,['oportunidadId'=>$opportunity->id,'cotizacionId'=>$quote->id])
            ->call('addProduct',1)->set('numeroOrden','OC-LIVEWIRE')->set('direccionEntrega','Lima')
            ->set('archivo',\Illuminate\Http\UploadedFile::fake()->create('orden.pdf',10,'application/pdf'))->call('createSale')->assertHasNoErrors();
        $sale=\App\Models\OrdenVenta::where('cotizaciones_id',$quote->id)->firstOrFail();
        try {
            $this->assertFileExists(public_path($sale->archivo_orden_compra));
            $this->assertSame(5,$quote->fresh()->estados_id);
            $this->assertSame(1,app(\App\Services\PurchaseOrders::class)->pendingQuery('OC-LIVEWIRE')->count());
        } finally { \Illuminate\Support\Facades\File::delete(public_path($sale->archivo_orden_compra)); }
    }

    public function test_editing_an_opportunity_updates_it_instead_of_creating_a_duplicate(): void
    {
        Livewire::test(\App\Http\Livewire\Oportunidades\Editor::class,['opportunityId'=>10])
            ->set('form.formas_pago_id',1)->set('form.descripcion','Oportunidad editada')->call('save')->assertHasNoErrors();
        $this->assertDatabaseCount('oportunidades',1);
        $this->assertDatabaseHas('oportunidades',['id'=>10,'descripcion'=>'Oportunidad editada']);
    }

    public function test_native_commercial_lists_render_without_legacy_handlers(): void
    {
        foreach(['/Marcas','/UnidadesMedidas','/Productos','/Clientes','/Proveedores','/Personas','/Oportunidades','/Cotizaciones','/OrdenVenta','/OrdenCompra'] as $path) {
            $this->get($path)->assertOk()->assertSee('wire:id=',false)->assertDontSee('/app/js/ModuleListings.js',false)->assertDontSee('/app/js/Cotizaciones.js',false);
        }
    }

    public function test_browser_fixture(): void
    {
        if (!getenv('REACTIVE_BROWSER_DB')) $this->markTestSkipped('Only used to create the isolated browser database.');
        DB::table('proveedores_cuentas')->insert(['id'=>1,'proveedores_id'=>1,'moneda_id'=>1,'banco'=>'Banco Soles','numero_cuenta'=>'000123','cci'=>'00123456789012345678']);
        DB::table('personas')->insert(['id'=>1,'empresas_id'=>1,'nombres'=>'Ana','apellidos'=>'Perez']);
        DB::table('cotizaciones_productos')->where('id',1)->update(['descripcion_producto'=>'Monitor','comentario'=>'']);
        $this->assertTrue(true);
    }
}
