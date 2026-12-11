<?php

namespace Tests\Feature;

use App\Http\Controllers\CotizacionesProductosController;
use App\Http\Controllers\CotizacionesController;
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
            $table->integer('productos_id')->nullable();
            $table->integer('state')->default(1);
            $table->string('descripcion_producto')->nullable();
            $table->string('stock')->nullable();
            $table->integer('cantidad')->default(1);
            foreach (['precio', 'importe_subtotal', 'importe_igv', 'importe_total'] as $column) {
                $table->decimal($column)->default(0);
            }
        });
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('tipos_usuarios_id')->nullable();
            $table->integer('state')->default(1);
        });
        foreach (['empresas', 'personas', 'monedas', 'formas_pago', 'productos', 'estados'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->integer('state')->default(1);
                $table->integer('tipos_empresas_id')->nullable();
                $table->integer('empresas_id')->nullable();
            });
        }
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

    public function test_editor_and_both_pdf_paths_use_only_the_active_lines_of_the_same_quotation(): void
    {
        DB::table('cotizaciones')->insert(['id' => 17609, 'oportunidades_id' => 999]);
        DB::table('cotizaciones_productos')->insert([
            ['id' => 1, 'cotizaciones_id' => 18001, 'state' => 1, 'descripcion_producto' => 'PRODUCTO CORRECTO', 'importe_subtotal' => 100, 'importe_igv' => 18, 'importe_total' => 118],
            ['id' => 2, 'cotizaciones_id' => 18001, 'state' => 0, 'descripcion_producto' => 'PRODUCTO INACTIVO', 'importe_subtotal' => 200, 'importe_igv' => 36, 'importe_total' => 236],
            ['id' => 3, 'cotizaciones_id' => 17609, 'state' => 1, 'descripcion_producto' => 'PRODUCTO DE OTRA COTIZACION', 'importe_subtotal' => 300, 'importe_igv' => 54, 'importe_total' => 354],
        ]);
        // Opportunity totals may refer to a different quotation and must not overwrite the PDF sums.
        DB::table('oportunidades')->where('id', 17609)->update(['monto_subtotal' => 999, 'monto_igv' => 999]);
        $this->actingAs(new User(['name' => 'Prueba', 'email' => 'test@example.test']));
        $editor = (new CotizacionesController)->show(17609, Request::create('/detalleCotizacion/17609'))->getData();
        $this->assertSame(18001, $editor['cotizacion']->id);
        $this->assertSame([1], $editor['cotizacionproductos']->modelKeys());

        $pdf = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $dompdf = \Mockery::mock(\Dompdf\Dompdf::class);
        $dompdf->shouldReceive('set_option')->once()->with('enable_php', true);
        $pdf->shouldReceive('getDomPDF')->once()->andReturn($dompdf);
        $pdf->shouldReceive('stream')->once()->andReturn(response('PDF'));
        \PDF::shouldReceive('loadView')->twice()->andReturnUsing(function ($view, $data) use ($pdf) {
            $this->assertSame(18001, $data['cotizacion']->id);
            $this->assertSame([1], $data['productos']->modelKeys());
            $html = view($view, $data)->render();
            $this->assertStringContainsString('PRODUCTO CORRECTO', $html);
            $this->assertStringNotContainsString('PRODUCTO INACTIVO', $html);
            $this->assertStringNotContainsString('PRODUCTO DE OTRA COTIZACION', $html);
            $this->assertStringContainsString('118.00', $html);
            $this->assertStringNotContainsString('999.00', $html);
            return $pdf;
        });
        (new CotizacionesProductosController)->preview(17609, 18001, Request::create('/'));
        (new CotizacionesController)->preview(17609, 18001);
    }
}
