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
            foreach (['direccion', 'correo', 'celular', 'telefono'] as $field) $t->string($field)->nullable();
            $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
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
            $t->id(); $t->integer('monedas_id'); $t->integer('clientes_id'); $t->string('descripcion')->nullable(); $t->integer('estados_id')->default(5); $t->timestamps();
        });
        Schema::create('cotizaciones', function (Blueprint $t) { $t->id(); $t->integer('oportunidades_id'); $t->integer('estados_id')->default(5); $t->integer('state')->default(1); $t->timestamps(); });
        Schema::create('cotizaciones_productos', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->integer('productos_id')->nullable(); $t->integer('proveedores_id')->nullable();
            $t->string('descripcion_producto')->nullable(); $t->string('stock')->nullable(); $t->decimal('cantidad')->default(1);
            foreach (['costo', 'margen_ganancia', 'precio', 'importe_subtotal'] as $field) $t->decimal($field)->default(0);
            $t->integer('state')->default(1); $t->timestamps();
        });
        Schema::create('orden_venta', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->string('numero_orden_compra')->nullable();
            $t->string('direccion_entrega')->nullable(); $t->string('numero')->nullable(); $t->string('archivo_orden_compra')->nullable();
            $t->integer('created_by')->nullable(); $t->integer('estados_id')->default(1); $t->integer('state')->default(1); $t->timestamps();
        });
        Schema::create('orden_venta_productos', function (Blueprint $t) {
            $t->id(); $t->integer('orden_venta_id'); $t->integer('productos_id'); $t->integer('orden_compra_id')->nullable();
            $t->integer('cantidad'); $t->decimal('costo_cotizacion')->default(10); $t->decimal('costo_compra')->nullable();
            foreach (['importe_subtotal', 'importe_igv', 'importe_total'] as $field) $t->decimal($field)->nullable();
            $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('orden_compra', function (Blueprint $t) {
            $t->id(); $t->string('numero')->nullable(); $t->string('proveedor'); $t->string('ruc');
            $t->string('ejecutivo')->default(''); $t->string('numero_cuenta'); $t->integer('moneda_id');
            foreach (['monto_subtotal', 'monto_igv', 'monto_total'] as $field) $t->decimal($field)->default(0);
            $t->integer('estados_id')->default(1); $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('email'); });
        Schema::create('personas', function (Blueprint $t) {
            $t->id(); $t->integer('empresas_id'); $t->string('nombres'); $t->string('apellidos')->nullable(); $t->integer('state')->default(1);
        });
        DB::table('empresas')->insert([
            ['id' => 1, 'razon_social' => 'Proveedor Uno', 'ruc_dni' => '20100000001', 'tipos_empresas_id' => 1],
            ['id' => 2, 'razon_social' => 'Proveedor Dos', 'ruc_dni' => '20100000002', 'tipos_empresas_id' => 1],
            ['id' => 3, 'razon_social' => 'Cliente', 'ruc_dni' => '20100000003', 'tipos_empresas_id' => 2],
        ]);
        DB::table('monedas')->insert([['id' => 1, 'moneda' => 'Soles', 'simbolo' => 'S/'], ['id' => 2, 'moneda' => 'Dólares', 'simbolo' => '$']]);
        DB::table('estados')->insert([['id' => 1, 'estado' => 'Registrado'], ['id' => 2, 'estado' => 'En proceso'], ['id' => 5, 'estado' => 'Aprobado']]);
        DB::table('productos')->insert(['id' => 1, 'producto' => 'Monitor', 'numero_parte' => 'MON-01']);
        DB::table('oportunidades')->insert(['id' => 10, 'monedas_id' => 1, 'clientes_id' => 3, 'descripcion' => 'Equipos de oficina']);
        DB::table('cotizaciones')->insert(['id' => 20, 'oportunidades_id' => 10]);
        DB::table('cotizaciones_productos')->insert(['id' => 1, 'cotizaciones_id' => 20, 'productos_id' => 1, 'proveedores_id' => 1, 'cantidad' => 10, 'costo' => 10]);
        DB::table('orden_venta')->insert(['id' => 1, 'cotizaciones_id' => 20, 'numero_orden_compra' => 'VEN-001', 'archivo_orden_compra' => 'ordenescompras/1/cliente.pdf', 'created_at' => '2026-12-11 10:00:00']);
        DB::table('orden_venta_productos')->insert(['id' => 1, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 10]);
        // An order created before this feature must survive the additive migration unchanged.
        DB::table('orden_compra')->insert(['id' => 9, 'proveedor' => 'Proveedor histórico', 'ruc' => '20100000001', 'numero_cuenta' => '', 'moneda_id' => 1, 'monto_total' => 23.6, 'created_at' => '2024-01-01']);
        DB::table('orden_venta_productos')->insert(['id' => 99, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 2, 'orden_compra_id' => 9, 'costo_compra' => 10, 'importe_subtotal' => 20, 'importe_igv' => 3.6, 'importe_total' => 23.6]);
        (require database_path('migrations/2026_12_11_000001_complete_purchase_orders.php'))->up();
        (require database_path('migrations/2026_12_16_000001_link_purchase_demand_to_quotation_lines.php'))->up();
        (require database_path('migrations/2026_12_16_000002_supplier_bank_accounts.php'))->up();
        DB::table('users')->insert(['id' => 1, 'name' => 'Compras', 'email' => 'compras@example.test']);
        $user = User::find(1);
        $user->setRelation('TipoUsuario', new TipoUsuario(['tipo' => 'Administradora']));
        $this->actingAs($user);
    }

    public function test_livewire_purchase_action_reuses_validation_and_reserves_only_the_selected_quantity(): void
    {
        $component = \Livewire\Livewire::test('modules.ordencompra')
            ->call('operate', 'POST', '/storeOrdenCompra', $this->payload(4));
        $this->assertDatabaseHas('orden_compra_detalles', ['orden_venta_producto_id' => 1, 'cantidad' => 4]);
        $component->call('operate', 'POST', '/storeOrdenCompra', $this->payload(7));
        $this->assertSame(1, DB::table('orden_compra_detalles')->count());
        $component->call('operate', 'POST', '/storeOrdenCompra', ['proveedores_id' => 999]);
        $this->assertSame(2, DB::table('orden_compra')->count());
    }

    public function test_livewire_purchase_edit_resolves_the_order_route_for_form_request_validation(): void
    {
        $id = $this->postJson('/storeOrdenCompra', $this->payload(4))->assertCreated()->json('id');
        $line = DB::table('orden_compra_detalles')->where('orden_compra_id', $id)->first();
        \Livewire\Livewire::test('modules.ordencompra', ['mode' => 'detail', 'recordId' => $id])
            ->assertSee('Historial de seguimiento')
            ->call('operate', 'POST', '/OrdenCompra/'.$id, [
                'estados_id' => 2, 'lineas' => [['id' => $line->id, 'cantidad' => 3, 'costo' => 12]],
            ]);
        $this->assertDatabaseHas('orden_compra', ['id' => $id, 'estados_id' => 2]);
        $this->assertDatabaseHas('orden_compra_detalles', ['id' => $line->id, 'cantidad' => 3, 'costo_compra' => 12]);
    }

    public function test_livewire_supplier_validation_and_bank_accounts_use_existing_business_rules(): void
    {
        $component = \Livewire\Livewire::test('modules.proveedores');
        $component->call('operate', 'POST', '/storeProveedor', ['razon_social' => 'Incompleto']);
        $this->assertSame(3, DB::table('empresas')->count());
        $component->call('operate', 'POST', '/storeProveedor', [
            'razon_social' => 'Proveedor Livewire', 'ruc_dni' => '20123456789', 'cuentas' => [
                ['moneda_id' => 1, 'banco' => 'BCP', 'numero_cuenta' => '12345', 'cci' => '12345678901234567890'],
            ],
        ]);
        $this->assertDatabaseHas('empresas', ['razon_social' => 'Proveedor Livewire', 'tipos_empresas_id' => 1]);
        $this->assertDatabaseHas('proveedores_cuentas', ['banco' => 'BCP', 'moneda_id' => 1, 'numero_cuenta' => '12345']);
    }

    public function test_livewire_sales_component_accepts_customer_po_upload_and_blocks_duplicates(): void
    {
        $payload = $this->customerPurchaseOrderPayload();
        $file = $payload['archivo_orden_compra'];
        unset($payload['archivo_orden_compra']);
        $component = \Livewire\Livewire::test('modules.ordencompra')
            ->set('customerOrderFile', $file)
            ->call('operate', 'POST', '/storeOrdenVenta', $payload);
        $sale = DB::table('orden_venta')->where('cotizaciones_id', 21)->first();
        $this->assertNotNull($sale);
        $this->assertFileExists(public_path($sale->archivo_orden_compra));
        try {
            $component->set('customerOrderFile', $file)->call('operate', 'POST', '/storeOrdenVenta', $payload);
            $this->assertSame(1, DB::table('orden_venta')->where('cotizaciones_id', 21)->count());
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory(public_path('ordenescompras/'.$sale->id));
        }
    }

    public function test_livewire_purchase_filter_and_pagination_keep_original_table_and_reset_after_search(): void
    {
        for ($i = 100; $i < 112; $i++) DB::table('orden_compra')->insert(['id' => $i, 'proveedor' => 'Proveedor Uno', 'ruc' => '20100000001', 'proveedores_id' => 1, 'numero_cuenta' => '', 'moneda_id' => 1]);
        \Livewire\Livewire::test('modules.ordencompra')
            ->assertSee('ergo-table-modern', false)
            ->set('filters.proveedor_id', '1')->call('gotoPage', 2)
            ->assertSee('Proveedor histórico')->assertSet('page', 2)
            ->set('search', 'sin coincidencias')->assertSet('page', 1)
            ->assertDontSee('Proveedor histórico')->call('clearSearch')->assertSee('Proveedor Uno');
    }

    public function test_livewire_operations_cannot_dispatch_unrelated_application_routes(): void
    {
        \Livewire\Livewire::test('modules.ordencompra')->call('operate', 'GET', '/')->assertStatus(404);
    }

    public function test_livewire_commercial_lists_and_quotation_line_actions_keep_the_existing_views(): void
    {
        Schema::table('oportunidades', function (Blueprint $t) {
            $t->integer('state')->default(1); $t->integer('contactos_id')->nullable();
            foreach (['monto_total', 'monto_subtotal', 'monto_igv'] as $column) $t->decimal($column)->default(0);
        });
        Schema::table('personas', function (Blueprint $t) { $t->string('celular')->nullable(); $t->string('correo')->nullable(); });
        Schema::table('users', function (Blueprint $t) { $t->integer('state')->default(1); $t->integer('tipos_usuarios_id')->default(2); });
        Schema::create('formas_pago', function (Blueprint $t) { $t->id(); $t->string('forma_pago'); $t->string('abreviatura'); $t->integer('state')->default(1); });
        Schema::table('cotizaciones_productos', function (Blueprint $t) {
            $t->decimal('importe_igv')->default(0); $t->decimal('importe_total')->default(0); $t->integer('created_by')->nullable();
        });
        foreach (['oportunidades', 'cotizaciones', 'ordenventa'] as $module) {
            $visible = $module === 'ordenventa' ? 'VEN-001' : 'Equipos de oficina';
            \Livewire\Livewire::test('modules.'.$module)->assertSee('ergo-table-modern', false)
                ->set('search', 'Equipos de oficina')->assertSee($visible)
                ->set('search', 'Sin coincidencias')->assertDontSee($visible)
                ->call('clearSearch')->assertSee($visible);
        }
        \Livewire\Livewire::test('modules.cotizaciones')->call('operate', 'POST', '/updateCotizacionProducto', [
            'cotizacionesproducto_id' => 1, 'cotizaciones_id' => 20,
            'stock' => 'STOCK', 'cantidad' => 2, 'costo' => 15, 'margen' => 20, 'proveedores_id' => 2,
        ]);
        $this->assertDatabaseHas('cotizaciones_productos', ['id' => 1, 'cantidad' => 2, 'costo' => 15, 'proveedores_id' => 2]);
    }

    private function payload($quantity = 4, $cost = 10, $supplier = 1): array
    {
        return ['proveedores_id' => $supplier, 'moneda_id' => 1, 'ejecutivo' => 'Contacto',
            'lineas' => [['id' => 1, 'cantidad' => $quantity, 'costo' => $cost]]];
    }

    private function customerPurchaseOrderPayload(): array
    {
        DB::table('cotizaciones')->insert(['id' => 21, 'oportunidades_id' => 10, 'estados_id' => 1]);
        DB::table('cotizaciones_productos')->insert(['id' => 2, 'cotizaciones_id' => 21, 'productos_id' => 1, 'cantidad' => 1, 'costo' => 10]);
        return ['cotizaciones_id' => 21, 'numero_orden_compra' => 'OC-PRUEBA', 'direccion_entrega' => 'Lima',
            'archivo_orden_compra' => \Illuminate\Http\UploadedFile::fake()->create('cliente.pdf', 10, 'application/pdf')];
    }

    public function test_sale_failure_returns_a_reference_and_rolls_back_when_the_server_schema_is_missing(): void
    {
        $data = $this->customerPurchaseOrderPayload();
        Schema::drop('orden_venta_productos');
        $response = $this->postJson('/storeOrdenVenta', $data)->assertUnprocessable()->assertJsonValidationErrors('orden_venta');
        $this->assertStringContainsString('Referencia:', $response->json('errors.orden_venta.0'));
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());
        $this->assertDatabaseCount('orden_venta', 1);
        $this->assertDatabaseHas('cotizaciones', ['id' => 21, 'estados_id' => 1]);
    }

    public function test_sale_file_failure_keeps_quotation_unapproved_and_does_not_leave_a_header(): void
    {
        $data = $this->customerPurchaseOrderPayload();
        \Illuminate\Support\Facades\File::partialMock()->shouldReceive('put')->once()->andReturn(false);
        $this->postJson('/storeOrdenVenta', $data)->assertUnprocessable()->assertJsonValidationErrors('orden_venta');
        $this->assertDatabaseCount('orden_venta', 1);
        $this->assertDatabaseCount('orden_venta_productos', 2);
        $this->assertDatabaseHas('cotizaciones', ['id' => 21, 'estados_id' => 1]);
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
        $this->get('/OrdenCompra/nueva?productos[]=1')->assertOk()->assertSee('purchase-initial-selection', false)->assertSee('VEN-001')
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
        if (getenv('ORDERS_BROWSER_FIXTURES')) {
            DB::table('orden_venta_productos')->insert(['id' => 2, 'orden_venta_id' => 1, 'productos_id' => 1, 'cantidad' => 5]);
            DB::table('proveedores_cuentas')->insert([
                ['id' => 501, 'proveedores_id' => 1, 'moneda_id' => 1, 'banco' => 'Banco Soles', 'numero_cuenta' => '001-123456', 'cci' => '00123456789012345678'],
                ['id' => 502, 'proveedores_id' => 1, 'moneda_id' => 2, 'banco' => 'Banco Dolares', 'numero_cuenta' => '002-654321', 'cci' => '00223456789012345678'],
                ['id' => 503, 'proveedores_id' => 1, 'moneda_id' => 1, 'banco' => 'Segundo Banco Soles', 'numero_cuenta' => '003-111111', 'cci' => '00323456789012345678'],
            ]);
            DB::table('personas')->insert(['empresas_id' => 1, 'nombres' => 'Ana', 'apellidos' => 'Perez']);
        }
        $create = $this->get('/OrdenCompra/nueva')->assertOk()->assertSee('purchaseOrderForm', false)->assertSee('Monitor');
        if (getenv('ORDERS_BROWSER_FIXTURES')) {
            $folder = sys_get_temp_dir().'/technologygv-orders-browser';
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            file_put_contents($folder.'/create.html', $create->getContent());
            file_put_contents($folder.'/pending.json', $this->getJson('/OrdenCompra/pendientes')->getContent());
            file_put_contents($folder.'/selected-create.html', $this->get('/OrdenCompra/nueva?productos[]=1')->assertOk()->getContent());
            file_put_contents($folder.'/pending-list.html', $this->get('/ProductosComprarProveedores')->assertOk()->getContent());
            file_put_contents($folder.'/suppliers.html', $this->get('/Proveedores')->assertOk()->getContent());
            file_put_contents($folder.'/currencies.json', DB::table('monedas')->get(['id', 'moneda'])->toJson());
            foreach ([1, 2] as $currency) {
                file_put_contents($folder.'/supplier-data-'.$currency.'.json', $this->getJson('/Proveedores/1/datos-compra?moneda_id='.$currency)->assertOk()->getContent());
            }
        }
        $orderData = $this->payload();
        if (getenv('ORDERS_BROWSER_FIXTURES')) $orderData['cuenta_bancaria_id'] = 501;
        $id = $this->postJson('/storeOrdenCompra', $orderData)->assertCreated()->json('id');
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
        Schema::create('formas_pago', function (Blueprint $table) {
            $table->id(); $table->string('forma_pago'); $table->string('abreviatura'); $table->integer('state')->default(1);
        });
        Schema::table('users', function (Blueprint $table) { $table->integer('tipos_usuarios_id')->nullable(); $table->integer('state')->default(1); });
        Schema::table('oportunidades', function (Blueprint $table) {
            $table->integer('contactos_id')->nullable(); $table->integer('formas_pago_id')->nullable(); $table->integer('ejecutiva_ventas_id')->nullable();
        });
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
