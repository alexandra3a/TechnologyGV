<?php

namespace Tests\Feature;

use App\Models\{OrdenCompra, OrdenCompraDetalle, OrdenVentaProductos, User, TipoUsuario};
use App\Services\PurchaseOrders;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
use Tests\TestCase;

class OrdersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'jetstream.features' => []]);
        DB::purge('sqlite');
        Schema::create('empresas', function (Blueprint $t) {
            $t->id(); $t->string('razon_social'); $t->string('ruc_dni'); $t->integer('tipos_empresas_id'); $t->integer('state')->default(1);
        });
        Schema::create('monedas', function (Blueprint $t) {
            $t->id(); $t->string('moneda'); $t->string('simbolo'); $t->integer('state')->default(1);
        });
        Schema::create('estados', function (Blueprint $t) {
            $t->id(); $t->string('estado'); $t->string('color')->default(''); $t->integer('state')->default(1);
        });
        Schema::create('productos', function (Blueprint $t) {
            $t->id(); $t->string('producto'); $t->string('numero_parte')->nullable(); $t->integer('state')->default(1);
        });
        Schema::create('oportunidades', function (Blueprint $t) {
            $t->id(); $t->integer('monedas_id'); $t->integer('clientes_id'); $t->string('descripcion')->nullable();
        });
        Schema::create('cotizaciones', function (Blueprint $t) { $t->id(); $t->integer('oportunidades_id'); });
        Schema::create('orden_venta', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->string('numero_orden_compra')->nullable();
            $t->string('direccion_entrega')->nullable(); $t->integer('estados_id')->default(1); $t->integer('state')->default(1); $t->timestamps();
        });
        Schema::create('orden_venta_productos', function (Blueprint $t) {
            $t->id(); $t->integer('orden_venta_id'); $t->integer('productos_id'); $t->integer('orden_compra_id')->nullable();
            $t->integer('cantidad'); $t->decimal('costo_cotizacion')->default(10); $t->decimal('costo_compra')->nullable();
            foreach (['importe_subtotal', 'importe_igv', 'importe_total'] as $field) $t->decimal($field)->nullable();
            $t->integer('state')->default(1); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('orden_compra', function (Blueprint $t) {
            $t->id(); $t->string('numero')->nullable(); $t->string('proveedor'); $t->string('ruc');
            $t->string('ejecutivo')->default(''); $t->string('numero_cuenta'); $t->integer('moneda_id');
            foreach (['monto_subtotal', 'monto_igv', 'monto_total'] as $field) $t->decimal($field)->default(0);
            $t->integer('estados_id')->default(1); $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('email'); });
        DB::table('empresas')->insert([
            ['id' => 1, 'razon_social' => 'Proveedor Uno', 'ruc_dni' => '20100000001', 'tipos_empresas_id' => 1],
            ['id' => 2, 'razon_social' => 'Proveedor Dos', 'ruc_dni' => '20100000002', 'tipos_empresas_id' => 1],
            ['id' => 3, 'razon_social' => 'Cliente', 'ruc_dni' => '20100000003', 'tipos_empresas_id' => 2],
        ]);
        DB::table('monedas')->insert([['id' => 1, 'moneda' => 'Soles', 'simbolo' => 'S/'], ['id' => 2, 'moneda' => 'Dólares', 'simbolo' => '$']]);
        DB::table('estados')->insert([['id' => 1, 'estado' => 'Registrado'], ['id' => 2, 'estado' => 'En proceso']]);
        DB::table('productos')->insert(['id' => 1, 'producto' => 'Monitor', 'numero_parte' => 'MON-01']);
        DB::table('oportunidades')->insert(['id' => 10, 'monedas_id' => 1, 'clientes_id' => 3, 'descripcion' => 'Equipos de oficina']);
        DB::table('cotizaciones')->insert(['id' => 20, 'oportunidades_id' => 10]);
        DB::table('orden_venta')->insert(['id' => 1, 'cotizaciones_id' => 20, 'numero_orden_compra' => 'VEN-001', 'created_at' => '2026-12-11 10:00:00']);
        DB::table('orden_venta_productos')->insert(['id' => 1, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 10]);
        // An order created before this feature must survive the additive migration unchanged.
        DB::table('orden_compra')->insert(['id' => 9, 'proveedor' => 'Proveedor histórico', 'ruc' => '20100000001', 'numero_cuenta' => '', 'moneda_id' => 1, 'monto_total' => 23.6, 'created_at' => '2024-01-01']);
        DB::table('orden_venta_productos')->insert(['id' => 99, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 2, 'orden_compra_id' => 9, 'costo_compra' => 10, 'importe_subtotal' => 20, 'importe_igv' => 3.6, 'importe_total' => 23.6]);
        (require database_path('migrations/2026_12_11_000001_complete_purchase_orders.php'))->up();
        DB::table('users')->insert(['id' => 1, 'name' => 'Compras', 'email' => 'compras@example.test']);
        $user = User::find(1);
        $user->setRelation('TipoUsuario', new TipoUsuario(['tipo' => 'Administradora']));
        $this->actingAs($user);
    }

    private function payload($quantity = 4, $cost = 10, $supplier = 1): array
    {
        return ['proveedores_id' => $supplier, 'moneda_id' => 1, 'ejecutivo' => 'Contacto',
            'lineas' => [['id' => 1, 'cantidad' => $quantity, 'costo' => $cost]]];
    }

    public function test_creates_partial_purchases_for_different_suppliers_and_preserves_demand(): void
    {
        $first = $this->postJson('/storeOrdenCompra', $this->payload())->assertCreated()->assertJsonPath('state', 1)->json('id');
        $this->assertDatabaseHas('orden_compra', ['id' => $first, 'proveedores_id' => 1, 'proveedor' => 'Proveedor Uno', 'monto_subtotal' => 40, 'monto_igv' => 7.2, 'monto_total' => 47.2]);
        $pending = app(PurchaseOrders::class)->pendingQuery()->first();
        $this->assertEquals(4, $pending->cantidad_comprada);
        $second = $this->postJson('/storeOrdenCompra', $this->payload(6, 12.5, 2))->assertCreated()->json('id');
        $this->assertDatabaseHas('orden_compra', ['id' => $second, 'proveedores_id' => 2, 'monto_total' => 88.5]);
        $this->assertSame(0, app(PurchaseOrders::class)->pendingQuery()->count());
        $this->assertDatabaseHas('orden_venta_productos', ['id' => 1, 'cantidad' => 10, 'orden_compra_id' => null]);
        $this->assertDatabaseCount('orden_compra_eventos', 2);
    }

    public function test_does_not_purchase_an_already_reserved_quantity_or_leave_an_empty_header(): void
    {
        $this->postJson('/storeOrdenCompra', $this->payload(8))->assertCreated();
        $this->postJson('/storeOrdenCompra', $this->payload(3))->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertDatabaseCount('orden_compra', 2); // one legacy, one new
        $this->assertDatabaseCount('orden_compra_detalles', 1);
    }

    public function test_fractional_quantities_and_rounding_match_the_form_totals(): void
    {
        $id = $this->postJson('/storeOrdenCompra', $this->payload(2.5, 11.11))->assertCreated()->json('id');
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'monto_subtotal' => 27.78, 'monto_igv' => 5, 'monto_total' => 32.78]);
        $pending = app(PurchaseOrders::class)->pendingQuery()->first();
        $this->assertEquals(7.5, $pending->cantidad - $pending->cantidad_comprada);
    }

    public function test_rolls_back_the_header_when_a_calculated_amount_exceeds_storage_limits(): void
    {
        DB::table('orden_venta_productos')->where('id', 1)->update(['cantidad' => 999999999]);
        $this->postJson('/storeOrdenCompra', $this->payload(999999999, 999999999))->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertDatabaseCount('orden_compra', 1);
        $this->assertDatabaseCount('orden_compra_detalles', 0);
        $this->assertDatabaseCount('orden_compra_eventos', 0);
    }

    public function test_an_update_cannot_consume_quantities_already_reserved_by_another_purchase(): void
    {
        $id = $this->postJson('/storeOrdenCompra', $this->payload(4))->json('id');
        $this->postJson('/storeOrdenCompra', $this->payload(5, 12, 2))->assertCreated();
        $line = OrdenCompraDetalle::where('orden_compra_id', $id)->first();
        $this->postJson('/OrdenCompra/'.$id, ['estados_id' => 1, 'lineas' => [['id' => $line->id, 'cantidad' => 6, 'costo' => 10]]])
            ->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertEquals(4, $line->fresh()->cantidad);
        $this->assertEquals(47.2, OrdenCompra::find($id)->monto_total);
    }

    public function test_inactive_suppliers_and_inactive_products_are_not_purchasable(): void
    {
        DB::table('empresas')->where('id', 1)->update(['state' => 0]);
        $this->postJson('/storeOrdenCompra', $this->payload())->assertUnprocessable()->assertJsonValidationErrors('proveedores_id');
        DB::table('productos')->where('id', 1)->update(['state' => 0]);
        $this->postJson('/storeOrdenCompra', $this->payload(1, 10, 2))->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertDatabaseCount('orden_compra', 1);
    }

    public function test_additive_migration_can_be_reapplied_without_rewriting_legacy_data(): void
    {
        $migration = require database_path('migrations/2026_12_11_000001_complete_purchase_orders.php');
        $migration->down();
        $migration->up();
        $this->assertDatabaseHas('orden_compra', ['id' => 9, 'proveedor' => 'Proveedor histórico', 'monto_total' => 23.6]);
        $this->assertDatabaseHas('orden_venta_productos', ['id' => 99, 'cantidad' => 2, 'orden_compra_id' => 9]);
    }

    public static function invalidOrders(): array
    {
        return [
            'empty' => [['lineas' => []], 'lineas'],
            'zero quantity' => [['lineas' => [['id' => 1, 'cantidad' => 0, 'costo' => 1]]], 'lineas.0.cantidad'],
            'negative cost' => [['lineas' => [['id' => 1, 'cantidad' => 1, 'costo' => -1]]], 'lineas.0.costo'],
            'duplicate source' => [['lineas' => [['id' => 1, 'cantidad' => 1, 'costo' => 1], ['id' => 1, 'cantidad' => 1, 'costo' => 1]]], 'lineas.0.id'],
            'client as supplier' => [['proveedores_id' => 3], 'proveedores_id'],
            'unknown supplier' => [['proveedores_id' => 999], 'proveedores_id'],
            'wrong currency' => [['moneda_id' => 2], 'moneda_id'],
            'too much quantity' => [['lineas' => [['id' => 1, 'cantidad' => 11, 'costo' => 1]]], 'lineas'],
            'legacy allocated source' => [['lineas' => [['id' => 99, 'cantidad' => 1, 'costo' => 1]]], 'lineas'],
            'unknown source' => [['lineas' => [['id' => 999, 'cantidad' => 1, 'costo' => 1]]], 'lineas'],
        ];
    }

    /** @dataProvider invalidOrders */
    public function test_rejects_incomplete_or_inconsistent_purchases(array $changes, string $field): void
    {
        $this->postJson('/storeOrdenCompra', array_replace($this->payload(), $changes))->assertUnprocessable()->assertJsonValidationErrors($field);
        $this->assertDatabaseCount('orden_compra', 1);
        $this->assertDatabaseCount('orden_compra_detalles', 0);
    }

    public function test_updates_quantities_costs_status_and_history_with_server_totals(): void
    {
        $id = $this->postJson('/storeOrdenCompra', $this->payload())->assertCreated()->json('id');
        $line = OrdenCompraDetalle::where('orden_compra_id', $id)->firstOrFail();
        $this->postJson('/OrdenCompra/'.$id, ['estados_id' => 2, 'comentario' => 'Proveedor confirmó entrega',
            'lineas' => [['id' => $line->id, 'cantidad' => 3, 'costo' => 11.11]], 'monto_total' => 0])
            ->assertOk()->assertJsonPath('total', 39.33);
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'monto_subtotal' => 33.33, 'monto_igv' => 6, 'estados_id' => 2, 'comentario' => 'Proveedor confirmó entrega']);
        $this->assertDatabaseCount('orden_compra_eventos', 2);
        $this->assertEquals(3, app(PurchaseOrders::class)->pendingQuery()->first()->cantidad_comprada);
    }

    public function test_a_line_from_another_order_cannot_be_modified(): void
    {
        $first = $this->postJson('/storeOrdenCompra', $this->payload(2))->json('id');
        $second = $this->postJson('/storeOrdenCompra', $this->payload(2))->json('id');
        $foreignLine = OrdenCompraDetalle::where('orden_compra_id', $second)->first();
        $this->postJson('/OrdenCompra/'.$first, ['estados_id' => 1, 'lineas' => [['id' => $foreignLine->id, 'cantidad' => 1, 'costo' => 1]]])
            ->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertEquals(2, $foreignLine->fresh()->cantidad);
    }

    public function test_legacy_orders_keep_lines_and_cannot_change_original_quantities(): void
    {
        $order = OrdenCompra::findOrFail(9);
        $this->assertSame('Proveedor histórico', $order->proveedor);
        $this->assertSame([99], app(PurchaseOrders::class)->lines($order)->modelKeys());
        $this->postJson('/OrdenCompra/9', ['estados_id' => 1, 'lineas' => [['id' => 99, 'cantidad' => 3, 'costo' => 12]]])->assertUnprocessable();
        $this->postJson('/OrdenCompra/9', ['estados_id' => 2, 'lineas' => [['id' => 99, 'cantidad' => 2, 'costo' => 12]]])->assertOk();
        $this->assertDatabaseHas('orden_venta_productos', ['id' => 99, 'cantidad' => 2, 'costo_compra' => 12]);
        $this->assertDatabaseHas('orden_compra', ['id' => 9, 'proveedor' => 'Proveedor histórico', 'monto_total' => 28.32]);
    }

    public function test_pending_endpoint_searches_products_and_excludes_allocated_and_inactive_lines(): void
    {
        DB::table('orden_venta_productos')->insert(['id' => 2, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 2, 'state' => 0]);
        $response = $this->getJson('/OrdenCompra/pendientes?search=MON-01')->assertOk();
        $this->assertStringContainsString('data-pending-id="1"', $response->json('tabla'));
        $this->assertStringNotContainsString('data-pending-id="99"', $response->json('tabla'));
        $this->assertStringNotContainsString('data-pending-id="2"', $response->json('tabla'));
    }

    public function test_sale_pagination_keeps_search_status_and_dates(): void
    {
        for ($i = 100; $i < 112; $i++) DB::table('orden_venta')->insert(['id' => $i, 'cotizaciones_id' => 20, 'numero_orden_compra' => 'FILTRADA-'.$i, 'created_at' => '2026-12-11 10:00:00']);
        DB::table('orden_venta')->insert(['id' => 999, 'cotizaciones_id' => 20, 'numero_orden_compra' => 'FILTRADA-OTRA', 'estados_id' => 2, 'created_at' => '2026-12-11 10:00:00']);
        $response = $this->getJson('/OrdenVenta?search=FILTRADA&estado=1&desde=2026-12-01&hasta=2026-12-31&page=2', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->assertStringContainsString('FILTRADA-100', $response->json('tabla'));
        $this->assertStringNotContainsString('FILTRADA-OTRA', $response->json('tabla'));
        $this->assertStringContainsString('search=FILTRADA', $response->json('paginacion'));
        $this->assertStringContainsString('estado=1', $response->json('paginacion'));
        $this->assertStringContainsString('desde=2026-12-01', $response->json('paginacion'));
        $this->postJson('/searchOrdenVenta', ['termino' => 'FILTRADA', 'estado' => 1, 'page' => 2])->assertOk()->assertJsonStructure(['tabla', 'paginacion']);
    }

    public function test_purchase_pagination_keeps_supplier_and_status_filters_including_legacy_orders(): void
    {
        for ($i = 100; $i < 112; $i++) DB::table('orden_compra')->insert(['id' => $i, 'proveedor' => 'Proveedor Uno', 'ruc' => '20100000001', 'proveedores_id' => 1, 'numero_cuenta' => '', 'moneda_id' => 1, 'created_at' => '2026-12-11']);
        $response = $this->getJson('/OrdenCompra?proveedor_id=1&estado=1&page=2', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->assertStringContainsString('Proveedor histórico', $response->json('tabla'));
        $this->assertStringContainsString('proveedor_id=1', $response->json('paginacion'));
        $this->assertStringContainsString('estado=1', $response->json('paginacion'));
        $this->getJson('/OrdenCompra?proveedor_id=not-an-id')->assertUnprocessable();
    }

    public function test_creation_detail_and_pdf_render_with_the_current_layout(): void
    {
        if (getenv('ORDERS_BROWSER_FIXTURES')) {
            DB::table('orden_venta_productos')->insert(['id' => 2, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 5]);
        }
        $create = $this->get('/OrdenCompra/nueva')->assertOk()->assertSee('purchaseOrderForm', false)->assertSee('Monitor');
        if (getenv('ORDERS_BROWSER_FIXTURES')) {
            $folder = sys_get_temp_dir().'/technologygv-orders-browser';
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            file_put_contents($folder.'/create.html', $create->getContent());
            file_put_contents($folder.'/pending.json', $this->getJson('/OrdenCompra/pendientes')->getContent());
        }
        $id = $this->postJson('/storeOrdenCompra', $this->payload())->assertCreated()->json('id');
        $this->get('/detalleOrdenCompra/'.$id)->assertOk()->assertSee('Proveedor Uno')->assertSee('Historial de seguimiento');
        $pdf = $this->get('/vistaPreviaOrdenCompra/'.$id)->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->get('/detalleOrdenCompra/9')->assertOk()->assertSee('Proveedor histórico');
        $this->get('/ProductosComprarProveedores')->assertRedirect(route('ordencompra.create'));
    }

    public function test_sale_detail_uses_standardized_layout_and_preserves_order_actions(): void
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id(); $table->integer('empresas_id'); $table->string('nombres');
            $table->string('apellidos'); $table->integer('state')->default(1);
        });
        Schema::create('formas_pago', function (Blueprint $table) {
            $table->id(); $table->string('forma_pago'); $table->string('abreviatura'); $table->integer('state')->default(1);
        });
        Schema::create('cotizaciones_productos', function (Blueprint $table) {
            $table->id(); $table->integer('cotizaciones_id'); $table->string('descripcion_producto');
            $table->string('stock'); $table->integer('cantidad');
            foreach (['costo', 'margen_ganancia', 'precio', 'importe_subtotal'] as $column) $table->decimal($column);
            $table->integer('state')->default(1);
        });
        Schema::table('users', function (Blueprint $table) { $table->integer('tipos_usuarios_id')->nullable(); $table->integer('state')->default(1); });
        Schema::table('oportunidades', function (Blueprint $table) {
            $table->integer('contactos_id')->nullable(); $table->integer('formas_pago_id')->nullable(); $table->integer('ejecutiva_ventas_id')->nullable();
        });
        Schema::table('orden_venta', fn (Blueprint $table) => $table->string('archivo_orden_compra')->nullable());
        DB::table('personas')->insert(['id' => 1, 'empresas_id' => 3, 'nombres' => 'Contacto', 'apellidos' => 'de prueba']);
        DB::table('formas_pago')->insert(['id' => 1, 'forma_pago' => 'Factura a 30 días', 'abreviatura' => 'F30']);
        DB::table('users')->where('id', 1)->update(['tipos_usuarios_id' => 2]);
        DB::table('oportunidades')->where('id', 10)->update(['contactos_id' => 1, 'formas_pago_id' => 1, 'ejecutiva_ventas_id' => 1]);
        DB::table('orden_venta')->where('id', 1)->update(['estados_id' => 2, 'archivo_orden_compra' => 'ordenescompras/1/ejemplo.pdf']);
        DB::table('cotizaciones_productos')->insert(['cotizaciones_id' => 20, 'descripcion_producto' => 'Monitor de oficina con soporte ajustable', 'stock' => 'STOCK',
            'cantidad' => 1, 'costo' => 20.28, 'margen_ganancia' => 23.27416, 'precio' => 25, 'importe_subtotal' => 25]);

        $response = $this->get('/detalleOrdenVenta/1')->assertOk()
            ->assertSee('Datos del cliente')->assertSee('Condiciones comerciales')->assertSee('Detalle de productos')
            ->assertSee('ergo-sale-products', false)->assertSee('ergo-orders', false)
            ->assertSee('btnActualizarOrdenVenta', false)->assertSee('btnVistaPreviaOrdenVenta', false)
            ->assertSee('Orden de compra del cliente')->assertSee('Monitor de oficina con soporte ajustable');
        $this->assertDoesNotMatchRegularExpression('/style="background:\s*#e7e7e7/', $response->getContent());
        if (getenv('ORDERS_BROWSER_FIXTURES')) {
            $folder = sys_get_temp_dir().'/technologygv-orders-browser';
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            file_put_contents($folder.'/sale-detail.html', $response->getContent());
        }
        $this->postJson('/updateOrdenVenta', ['orden_venta_id' => 1, 'estados_id' => 1])->assertOk();
        $this->assertDatabaseHas('orden_venta', ['id' => 1, 'estados_id' => 1]);
        DB::table('cotizaciones_productos')->where('cotizaciones_id', 20)->update(['state' => 0]);
        $this->get('/detalleOrdenVenta/1')->assertOk()->assertSee('Esta orden no tiene productos registrados.');
    }
}
