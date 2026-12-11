<?php

namespace Tests\Feature;

use App\Http\Controllers\CotizacionesProductosController;
use App\Models\Cotizaciones;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class QuotationPreviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('oportunidades', function (Blueprint $table) {
            $table->id();
            foreach (['clientes_id', 'contactos_id', 'monedas_id', 'formas_pago_id', 'ejecutiva_ventas_id'] as $column) {
                $table->integer($column)->nullable();
            }
            $table->string('descripcion')->default('Cotización de prueba');
            $table->decimal('monto_subtotal')->default(0);
            $table->decimal('monto_igv')->default(0);
        });
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->integer('oportunidades_id');
            $table->integer('tiempos_validez_id')->nullable();
            $table->integer('state')->default(1);
            $table->timestamps();
        });
        Schema::create('cotizaciones_productos', function (Blueprint $table) {
            $table->id();
            $table->integer('cotizaciones_id');
        });
        Schema::create('users', function (Blueprint $table) {
            $table->id();
        });
        DB::table('oportunidades')->insert(['id' => 17609]);
        DB::table('cotizaciones')->insert([
            'id' => 18001, 'oportunidades_id' => 17609, 'created_at' => '2026-12-11 10:00:00',
        ]);
    }

    public function test_legacy_url_resolves_the_related_quotation_instead_of_assuming_equal_ids(): void
    {
        DB::table('cotizaciones')->insert([
            ['id' => 17609, 'oportunidades_id' => 999, 'state' => 1],
            ['id' => 19000, 'oportunidades_id' => 17609, 'state' => 0],
        ]);
        $quotation = Cotizaciones::resolveForPreview(17609, 17609);
        $this->assertSame(18001, $quotation->id);
        $this->assertSame(17609, $quotation->Oportunidades->id);
    }

    public function test_explicit_quotation_id_is_preserved(): void
    {
        $this->assertSame(18001, Cotizaciones::resolveForPreview(17609, 18001)->id);
    }

    public function test_missing_quotation_returns_404_instead_of_reading_a_null_date(): void
    {
        try {
            Cotizaciones::resolveForPreview(17609, 99999);
            $this->fail('A missing quotation must not render.');
        } catch (HttpException $error) {
            $this->assertSame(404, $error->getStatusCode());
        }
    }

    public function test_a_quotation_from_another_opportunity_cannot_be_rendered(): void
    {
        DB::table('cotizaciones')->insert(['id' => 19000, 'oportunidades_id' => 999]);
        $this->expectException(HttpException::class);
        Cotizaciones::resolveForPreview(17609, 19000);
    }

    public function test_preview_generates_a_pdf_with_missing_optional_contact_and_salesperson(): void
    {
        $this->actingAs(new User(['name' => 'Prueba', 'email' => 'test@example.test']));
        $response = (new CotizacionesProductosController)->preview(17609, 17609, Request::create('/'));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringContainsString('18001', $response->headers->get('Content-Disposition'));
    }
}
