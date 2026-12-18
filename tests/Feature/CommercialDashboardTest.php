<?php

namespace Tests\Feature;

use App\Http\Livewire\CommercialDashboard as Panel;
use App\Models\User;
use App\Services\CommercialDashboard;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
use Livewire\Livewire;
use Tests\TestCase;

class CommercialDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $fixture = getenv('DASHBOARD_BROWSER_DB') ?: ':memory:';
        if ($fixture !== ':memory:') touch($fixture);
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => $fixture, 'jetstream.features' => []]);
        DB::purge('sqlite');
        Carbon::setTestNow(Carbon::parse('2026-12-17 12:00:00'));
        Schema::create('users', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('email'); });
        Schema::create('monedas', function (Blueprint $t) { $t->id(); $t->string('moneda'); $t->string('simbolo'); $t->integer('state')->default(1); });
        Schema::create('estados', function (Blueprint $t) { $t->id(); $t->string('estado'); });
        Schema::create('empresas', function (Blueprint $t) { $t->id(); $t->string('razon_social'); $t->integer('tipos_empresas_id')->default(2); $t->integer('state')->default(1); $t->timestamps(); });
        Schema::create('oportunidades', function (Blueprint $t) { $t->id(); $t->integer('clientes_id'); $t->integer('monedas_id'); $t->integer('ejecutiva_ventas_id'); $t->integer('state')->default(1); });
        Schema::create('cotizaciones', function (Blueprint $t) { $t->id(); $t->integer('oportunidades_id'); $t->integer('estados_id'); $t->string('numero'); $t->integer('state')->default(1); $t->timestamps(); });
        Schema::create('cotizaciones_productos', function (Blueprint $t) { $t->id(); $t->integer('cotizaciones_id'); $t->decimal('importe_total', 18, 2); $t->integer('state')->default(1); });
        Schema::create('orden_venta', function (Blueprint $t) { $t->id(); $t->integer('cotizaciones_id'); $t->integer('estados_id'); $t->string('numero'); $t->integer('state')->default(1); $t->timestamps(); });
        DB::table('users')->insert(['id' => 1, 'name' => 'Alexandra', 'email' => 'dashboard@example.test']);
        DB::table('monedas')->insert([['id' => 1, 'moneda' => 'Soles', 'simbolo' => 'S/'], ['id' => 2, 'moneda' => 'Dólares', 'simbolo' => '$']]);
        DB::table('estados')->insert([['id' => 1, 'estado' => 'Pendiente'], ['id' => 2, 'estado' => 'Aprobado'], ['id' => 3, 'estado' => 'Anulado']]);
        DB::table('empresas')->insert(['id' => 1, 'razon_social' => 'Cliente de prueba', 'created_at' => '2026-12-01']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function quote(int $id, int $owner = 1, int $currency = 1, int $status = 1, string $date = '2026-12-10'): void
    {
        DB::table('oportunidades')->insert(['id' => $id, 'clientes_id' => 1, 'monedas_id' => $currency, 'ejecutiva_ventas_id' => $owner]);
        DB::table('cotizaciones')->insert(['id' => $id, 'numero' => 'CT-'.$id, 'oportunidades_id' => $id, 'estados_id' => $status, 'created_at' => $date.' 09:00:00']);
        DB::table('cotizaciones_productos')->insert(['cotizaciones_id' => $id, 'importe_total' => 118]);
    }

    private function order(int $id, int $quote, int $status = 2, string $date = '2026-12-12'): void
    {
        DB::table('orden_venta')->insert(['id' => $id, 'numero' => 'OV-'.$id, 'cotizaciones_id' => $quote, 'estados_id' => $status, 'created_at' => $date.' 10:00:00']);
    }

    public function test_metrics_isolate_executive_currency_and_confirmed_sales(): void
    {
        $this->quote(1, status: 2); $this->order(1, 1);
        $this->quote(2); // Pending, seven days old.
        $this->quote(3, owner: 2, status: 2); $this->order(3, 3);
        $this->quote(4, currency: 2, status: 2); $this->order(4, 4);
        $this->quote(5, status: 3); $this->order(5, 5, 3);
        DB::table('cotizaciones_productos')->insert(['cotizaciones_id' => 1, 'importe_total' => 9999, 'state' => 0]);
        $stats = app(CommercialDashboard::class)->summary(1, 1, now()->startOfMonth(), now()->endOfDay());
        $this->assertEquals(118, $stats['amount']);
        $this->assertSame(3, $stats['count']);
        $this->assertSame(1, $stats['pending']);
        $this->assertSame(1, $stats['follow']);
        $this->assertSame(1, $stats['urgent']);
        $this->assertSame(1, $stats['converted']);
        $this->assertEquals(33.3, $stats['conversion']);
        $this->assertSame(1, $stats['activeClients']);
    }

    public function test_follow_up_includes_older_open_quotes_and_conversion_counts_quotes_once(): void
    {
        $this->quote(1, status: 2); $this->order(1, 1); $this->order(2, 1);
        $this->quote(2, date: '2026-11-01');
        $stats = app(CommercialDashboard::class)->summary(1, 1, now()->startOfMonth(), now()->endOfDay());
        $this->assertSame(1, $stats['count']);
        $this->assertSame(1, $stats['converted']);
        $this->assertEquals(100, $stats['conversion']);
        $this->assertSame(1, $stats['follow']);
        $this->assertSame(0, $stats['pending']);
    }

    public function test_dashboard_renders_filters_details_empty_states_and_missing_target(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->quote(1); $this->quote(2, owner: 2);
        Livewire::test(Panel::class)->assertSee('Mi panel comercial')->assertSee('Sin meta configurada')
            ->assertSee('CT-1')->assertDontSee('CT-2')->call('showDetail', 'pending')->assertSee('CT-1')
            ->set('currency', 2)->assertSee('No hay documentos para estos filtros.')
            ->set('period', 'custom')->set('to', '2026-01-01')->assertSee('La fecha final debe ser igual o posterior');
    }

    public function test_monthly_target_is_scoped_by_user_month_and_currency(): void
    {
        $this->actingAs(User::find(1));
        config(['commercial.targets' => [1 => ['2026-12' => [1 => 1000]]]]);
        $this->quote(1, status: 2); $this->order(1, 1);
        Livewire::test(Panel::class)->assertSee('11.8%')->set('currency', 2)->assertSee('Sin meta configurada');
    }

    public function test_populated_dashboard_renders(): void
    {
        $this->actingAs(User::find(1));
        for ($i = 1; $i <= 12; $i++) {
            $this->quote($i, status: $i <= 7 ? 2 : 1, date: '2026-12-'.str_pad($i, 2, '0', STR_PAD_LEFT));
            if ($i <= 7) $this->order($i, $i, date: '2026-12-'.str_pad($i, 2, '0', STR_PAD_LEFT));
        }
        Livewire::test(Panel::class)->assertSee('S/ 826.00')->call('showDetail', 'orders')->assertSee('OV-7');
    }
}
