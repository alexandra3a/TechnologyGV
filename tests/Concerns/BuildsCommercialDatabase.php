<?php

namespace Tests\Concerns;

use App\Models\{User, TipoUsuario};
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

trait BuildsCommercialDatabase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => getenv('REACTIVE_BROWSER_DB') ?: ':memory:', 'jetstream.features' => []]);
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
            $t->text('descripcion')->nullable(); $t->integer('marcas_id')->nullable(); $t->integer('unidades_medidas_id')->nullable();
            $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
        });
        Schema::create('oportunidades', function (Blueprint $t) {
            $t->id(); $t->integer('monedas_id'); $t->integer('clientes_id'); $t->string('descripcion')->nullable(); $t->integer('estados_id')->default(5); $t->timestamps();
            foreach (['formas_pago_id','contactos_id','ejecutiva_ventas_id','secuencia','created_by','updated_by'] as $field) $t->integer($field)->nullable();
            $t->integer('state')->default(1); $t->string('numero')->nullable();
            $t->decimal('monto_subtotal')->default(0); $t->decimal('monto_igv')->default(0); $t->decimal('monto_total')->default(0);
        });
        Schema::create('cotizaciones', function (Blueprint $t) {
            $t->id(); $t->integer('oportunidades_id'); $t->integer('estados_id')->default(5); $t->integer('state')->default(1); $t->timestamps();
            $t->string('descripcion')->nullable(); $t->string('numero')->nullable();
            foreach (['tiempos_validez_id','secuencia','created_by','updated_by'] as $field) $t->integer($field)->nullable();
        });
        Schema::create('cotizaciones_productos', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->integer('productos_id')->nullable(); $t->integer('proveedores_id')->nullable();
            $t->string('descripcion_producto')->nullable(); $t->string('stock')->nullable(); $t->decimal('cantidad')->default(1);
            foreach (['costo', 'margen_ganancia', 'precio', 'importe_subtotal'] as $field) $t->decimal($field)->default(0);
            $t->integer('state')->default(1); $t->timestamps();
            $t->string('comentario')->nullable(); $t->decimal('importe_igv')->nullable(); $t->decimal('importe_total')->nullable();
            $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable();
        });
        Schema::create('orden_venta', function (Blueprint $t) {
            $t->id(); $t->integer('cotizaciones_id'); $t->string('numero_orden_compra')->nullable();
            $t->string('direccion_entrega')->nullable(); $t->string('numero')->nullable(); $t->string('archivo_orden_compra')->nullable();
            $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->integer('estados_id')->default(1); $t->integer('state')->default(1); $t->timestamps();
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
        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('email'); $t->integer('state')->default(1); $t->integer('tipos_usuarios_id')->default(2); });
        Schema::create('marcas', function (Blueprint $t) { $t->id(); $t->string('marca'); $t->string('descripcion')->nullable(); $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps(); });
        Schema::create('unidades_medidas', function (Blueprint $t) { $t->id(); $t->string('unidad_medida'); $t->string('abreviatura'); $t->integer('state')->default(1); $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps(); });
        Schema::create('formas_pago', function (Blueprint $t) { $t->id(); $t->string('forma_pago'); $t->string('abreviatura'); $t->integer('state')->default(1); });
        Schema::create('tiempos_validez', function (Blueprint $t) { $t->id(); $t->string('tiempo_validez')->nullable(); });
        DB::table('tiempos_validez')->insert(['id'=>1,'tiempo_validez'=>'5 días']);
        Schema::create('secuencia', function (Blueprint $t) { $t->id(); $t->integer('secuencia'); $t->timestamps(); });
        DB::table('formas_pago')->insert(['id'=>1,'forma_pago'=>'Factura a 30 días','abreviatura'=>'F30']);
        DB::table('secuencia')->insert(['id'=>1,'secuencia'=>100]);
        Schema::create('personas', function (Blueprint $t) {
            $t->id(); $t->integer('empresas_id'); $t->string('nombres'); $t->string('apellidos')->nullable(); $t->integer('state')->default(1);
            foreach(['cargo','correo','celular','telefono'] as $field) $t->string($field)->nullable();
            $t->integer('created_by')->nullable(); $t->integer('updated_by')->nullable(); $t->timestamps();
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

}
