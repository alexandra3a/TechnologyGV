<?php

namespace Tests\Feature;

use App\Models\{OrdenCompra, OrdenCompraDetalle, OrdenVentaProductos, User, TipoUsuario};
use App\Services\PurchaseOrders;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
use Tests\TestCase;

class OrdersTest extends TestCase
{
    use \Tests\Concerns\BuildsCommercialDatabase;

    private function payload($quantity = 4, $cost = 10, $supplier = 1): array
    {
        return ['proveedores_id' => $supplier, 'moneda_id' => 1, 'ejecutivo' => 'Contacto',
            'lineas' => [['id' => 1, 'cantidad' => $quantity, 'costo' => $cost]]];
    }

    private function supplierPayload(): array
    {
        return ['razon_social' => 'Proveedor bancarizado', 'ruc_dni' => '20100000009', 'cuentas' => [
            ['moneda_id' => 1, 'banco' => 'Banco Soles', 'numero_cuenta' => '001-123456', 'cci' => '00123456789012345678'],
            ['moneda_id' => 2, 'banco' => 'Banco Dolares', 'numero_cuenta' => '002-654321', 'cci' => '00223456789012345678'],
        ]];
    }

    public function test_supplier_registration_saves_multiple_accounts_and_filters_by_purchase_currency(): void
    {
        $id = $this->postJson('/storeProveedor', $this->supplierPayload())->assertOk()->json('proveedor.id');
        $this->assertDatabaseHas('proveedores_cuentas', ['proveedores_id' => $id, 'moneda_id' => 1, 'numero_cuenta' => '001-123456']);
        DB::table('personas')->insert(['empresas_id' => $id, 'nombres' => 'Ana', 'apellidos' => 'Perez']);
        DB::table('personas')->insert(['empresas_id' => 2, 'nombres' => 'Contacto ajeno', 'apellidos' => 'Otro']);
        $this->getJson('/Proveedores/'.$id.'/datos-compra?moneda_id=1')->assertOk()
            ->assertJsonCount(1, 'cuentas')->assertJsonPath('cuentas.0.banco', 'Banco Soles')
            ->assertJsonPath('cuentas.0.cci', '00123456789012345678')
            ->assertJsonCount(1, 'contactos')->assertJsonPath('contactos.0.nombre', 'Ana Perez');
        $this->getJson('/Proveedores/'.$id.'/datos-compra?moneda_id=2')->assertOk()->assertJsonPath('cuentas.0.banco', 'Banco Dolares');
        $this->getJson('/Proveedores/3/datos-compra?moneda_id=1')->assertNotFound();
    }

    public function test_supplier_accounts_are_validated_and_cannot_be_taken_from_another_supplier(): void
    {
        $this->postJson('/storeProveedor', ['razon_social' => 'Sin cuentas', 'ruc_dni' => '20100000009'])
            ->assertUnprocessable()->assertJsonValidationErrors('cuentas');
        $invalid = $this->supplierPayload(); $invalid['cuentas'][0]['cci'] = '123';
        $this->postJson('/storeProveedor', $invalid)->assertUnprocessable()->assertJsonValidationErrors('cuentas.0.cci');
        $id = $this->postJson('/storeProveedor', $this->supplierPayload())->assertOk()->json('proveedor.id');
        $account = \App\Models\ProveedorCuenta::where('proveedores_id', $id)->firstOrFail();
        $data = $this->supplierPayload(); $data['id'] = 1; $data['cuentas'][0]['id'] = $account->id;
        $this->postJson('/updateProveedor', $data)->assertUnprocessable()->assertJsonValidationErrors('cuentas');
        $this->assertDatabaseHas('empresas', ['id' => 1, 'razon_social' => 'Proveedor Uno']);
    }

    public function test_purchase_snapshots_selected_bank_details_and_accepts_a_typed_contact(): void
    {
        $supplier = $this->postJson('/storeProveedor', $this->supplierPayload())->assertOk()->json('proveedor');
        $account = $supplier['cuentas'][0];
        $data = array_replace($this->payload(2, 10, $supplier['id']), [
            'cuenta_bancaria_id' => $account['id'], 'numero_cuenta' => 'forged', 'banco' => 'forged',
            'cci' => '99999999999999999999', 'ejecutivo' => 'Contacto digitado libremente',
        ]);
        $id = $this->postJson('/storeOrdenCompra', $data)->assertCreated()->json('id');
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'banco' => 'Banco Soles', 'numero_cuenta' => '001-123456',
            'cci' => '00123456789012345678', 'ejecutivo' => 'Contacto digitado libremente']);
        $update = $this->supplierPayload(); $update['id'] = $supplier['id'];
        $update['cuentas'][0]['id'] = $account['id']; $update['cuentas'][0]['numero_cuenta'] = 'CAMBIADA';
        $this->postJson('/updateProveedor', $update)->assertOk();
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'numero_cuenta' => '001-123456']);
        $this->get('/detalleOrdenCompra/'.$id)->assertOk()->assertSee('001-123456')->assertSee('Banco Soles');
        $this->get('/vistaPreviaOrdenCompra/'.$id)->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_purchase_rejects_accounts_from_another_supplier_or_currency(): void
    {
        $supplier = $this->postJson('/storeProveedor', $this->supplierPayload())->assertOk()->json('proveedor');
        $data = $this->payload(2, 10, $supplier['id']);
        $this->postJson('/storeOrdenCompra', $data)->assertUnprocessable()->assertJsonValidationErrors('cuenta_bancaria_id');
        $data['cuenta_bancaria_id'] = $supplier['cuentas'][1]['id'];
        $this->postJson('/storeOrdenCompra', $data)->assertUnprocessable()->assertJsonValidationErrors('cuenta_bancaria_id');
        $data['cuenta_bancaria_id'] = $supplier['cuentas'][0]['id']; $data['proveedores_id'] = 2;
        $this->postJson('/storeOrdenCompra', $data)->assertUnprocessable()->assertJsonValidationErrors('cuenta_bancaria_id');
        $this->assertDatabaseCount('orden_compra', 1);
    }

    public static function ineligibleSales(): array
    {
        return [
            'quotation not approved' => ['cotizaciones', ['estados_id' => 1]],
            'inactive quotation' => ['cotizaciones', ['state' => 0]],
            'missing customer PO number' => ['orden_venta', ['numero_orden_compra' => null]],
            'blank customer PO number' => ['orden_venta', ['numero_orden_compra' => '   ']],
            'missing customer PO file' => ['orden_venta', ['archivo_orden_compra' => null]],
            'inactive sale' => ['orden_venta', ['state' => 0]],
        ];
    }

    /** @dataProvider ineligibleSales */
    public function test_only_approved_quotations_with_customer_po_are_purchasable(string $table, array $changes): void
    {
        DB::table($table)->where('id', $table === 'cotizaciones' ? 20 : 1)->update($changes);
        $this->assertSame(0, app(PurchaseOrders::class)->pendingQuery()->count());
        $this->postJson('/storeOrdenCompra', $this->payload())->assertUnprocessable()->assertJsonValidationErrors('lineas');
        $this->assertDatabaseCount('orden_compra', 1);
    }

    public function test_purchase_currency_is_independent_of_sales_currency_and_costs_are_explicit(): void
    {
        $data = array_replace($this->payload(2, 3), ['moneda_id' => 2]);
        $id = $this->postJson('/storeOrdenCompra', $data)->assertCreated()->json('id');
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'moneda_id' => 2, 'monto_subtotal' => 6, 'monto_total' => 7.08]);
        $this->assertDatabaseHas('oportunidades', ['id' => 10, 'monedas_id' => 1]);
    }

    public function test_pending_products_show_customer_po_and_quoted_supplier_and_preserve_selection(): void
    {
        $this->getJson('/OrdenCompra/pendientes?search=VEN-001')->assertOk()->assertJsonPath('state', 1);
        $this->assertSame(1, app(PurchaseOrders::class)->pendingQuery('Proveedor Uno')->count());
        $this->get('/OrdenCompra/nueva?productos[]=1')->assertOk()->assertSee('wire:submit.prevent="save"', false)->assertSee('VEN-001')
            ->assertDontSee('id="purchase-pending-table"', false)->assertDontSee('id="purchase-pending-search"', false)
            ->assertSee('href="'.route('productoscomprarproveedores').'">Volver al listado', false);

        $paginationView = \Illuminate\Pagination\Paginator::$defaultView;
        $simplePaginationView = \Illuminate\Pagination\Paginator::$defaultSimpleView;
        try {
            \Livewire\Livewire::test(\App\Http\Livewire\Compras\Pendientes::class)
                ->assertSee('VEN-001')->assertSee('Proveedor Uno')
                ->set('seleccionados', ['1'])->set('search', 'sin coincidencias')
                ->assertSet('seleccionados', ['1'])->assertSee('No hay productos pendientes')
                ->call('comprar')->assertRedirect(route('ordencompra.create', ['productos' => ['1']]));
        } finally {
            \Illuminate\Pagination\Paginator::defaultView($paginationView);
            \Illuminate\Pagination\Paginator::defaultSimpleView($simplePaginationView);
        }
        DB::table('cotizaciones')->where('id', 20)->update(['estados_id' => 1]);
        $this->get('/OrdenCompra/nueva?productos[]=1')->assertRedirect(route('productoscomprarproveedores'));
    }

    public function test_customer_po_creates_one_demand_per_active_quotation_line_and_approves_the_sale(): void
    {
        DB::table('cotizaciones')->insert(['id' => 21, 'oportunidades_id' => 10, 'estados_id' => 1]);
        foreach ([2 => 2, 3 => 3] as $id => $quantity) {
            DB::table('cotizaciones_productos')->insert(['id' => $id, 'cotizaciones_id' => 21, 'productos_id' => 1, 'cantidad' => $quantity, 'costo' => 4, 'proveedores_id' => 2]);
        }
        DB::table('cotizaciones_productos')->insert(['id' => 4, 'cotizaciones_id' => 21, 'productos_id' => 1, 'cantidad' => 9, 'state' => 0]);
        $data = ['cotizaciones_id' => 21, 'numero_orden_compra' => 'CLIENTE-2026', 'direccion_entrega' => 'Lima',
            'archivo_orden_compra' => \Illuminate\Http\UploadedFile::fake()->create('cliente.pdf', 10, 'application/pdf')];
        $this->postJson('/storeOrdenVenta', array_diff_key($data, ['archivo_orden_compra' => true]))
            ->assertUnprocessable()->assertJsonValidationErrors('archivo_orden_compra');
        $response = $this->postJson('/storeOrdenVenta', $data)->assertOk()->assertJsonPath('state', 1);
        $saleId = $response->json('orden_venta.id');
        $path = public_path($response->json('orden_venta.archivo_orden_compra'));
        try {
            $this->assertFileExists($path);
            $this->assertDatabaseHas('cotizaciones', ['id' => 21, 'estados_id' => 5]);
            $lines = OrdenVentaProductos::where('orden_venta_id', $saleId)->orderBy('id')->get();
            $this->assertSame([2, 3], $lines->pluck('cotizacion_producto_id')->all());
            $this->assertEquals([2, 3], $lines->pluck('cantidad')->all());
            $this->assertSame(2, app(PurchaseOrders::class)->pendingQuery('CLIENTE-2026')->count());
            $data['archivo_orden_compra'] = \Illuminate\Http\UploadedFile::fake()->create('cliente.pdf', 10, 'application/pdf');
            $this->postJson('/storeOrdenVenta', $data)->assertUnprocessable()->assertJsonValidationErrors('cotizaciones_id');
            $this->assertSame(2, OrdenVentaProductos::where('orden_venta_id', $saleId)->count());
        } finally {
            \Illuminate\Support\Facades\File::delete($path);
        }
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
            'unknown currency' => [['moneda_id' => 999], 'moneda_id'],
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
        $this->get('/OrdenCompra/nueva')->assertOk()->assertSee('wire:submit.prevent="save"', false)->assertSee('Monitor');
        $id = $this->postJson('/storeOrdenCompra', $this->payload())->assertCreated()->json('id');
        $this->get('/detalleOrdenCompra/'.$id)->assertOk()->assertSee('Proveedor Uno')->assertSee('Historial de seguimiento')
            ->assertSee('href="'.route('productoscomprarproveedores').'">Volver al listado', false);
        $pdf = $this->get('/vistaPreviaOrdenCompra/'.$id)->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->get('/detalleOrdenCompra/9')->assertOk()->assertSee('Proveedor histórico');
        $this->get('/ProductosComprarProveedores')->assertOk()->assertSee('Productos por comprar')->assertSee('VEN-001')->assertSee('Proveedor Uno');
    }

    public function test_sale_detail_uses_standardized_layout_and_preserves_order_actions(): void
    {
        DB::table('cotizaciones_productos')->where('id',1)->update(['descripcion_producto'=>'Monitor de oficina con soporte ajustable']);
        $this->get('/detalleOrdenVenta/1')->assertOk()
            ->assertSee('Datos del cliente')->assertSee('Condiciones comerciales')->assertSee('Detalle de productos')
            ->assertSee('wire:submit.prevent="save"', false)->assertSee('Vista previa PDF')
            ->assertSee('Orden de compra del cliente')->assertSee('Monitor de oficina con soporte ajustable');
        $this->postJson('/updateOrdenVenta', ['orden_venta_id' => 1, 'estados_id' => 1])->assertOk();
        $this->assertDatabaseHas('orden_venta', ['id' => 1, 'estados_id' => 1]);
        DB::table('cotizaciones_productos')->where('cotizaciones_id', 20)->update(['state' => 0]);
        $this->get('/detalleOrdenVenta/1')->assertOk()->assertSee('Esta orden no tiene productos registrados.');
    }
}