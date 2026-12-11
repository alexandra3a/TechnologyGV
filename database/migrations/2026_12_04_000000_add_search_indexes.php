<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
        DB::statement('CREATE INDEX IF NOT EXISTS oportunidades_state_id_idx ON oportunidades (state, id DESC)');
        DB::statement('CREATE INDEX IF NOT EXISTS oportunidades_descripcion_trgm_idx ON oportunidades USING gin (descripcion gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS oportunidades_clientes_state_idx ON oportunidades (clientes_id, state)');
        DB::statement('CREATE INDEX IF NOT EXISTS cotizaciones_oportunidad_state_idx ON cotizaciones (oportunidades_id, state, id DESC)');
        DB::statement('CREATE INDEX IF NOT EXISTS empresas_razon_social_trgm_idx ON empresas USING gin (razon_social gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS empresas_ruc_dni_idx ON empresas (ruc_dni)');
        DB::statement('CREATE INDEX IF NOT EXISTS orden_venta_state_id_idx ON orden_venta (state, id DESC)');
        DB::statement('CREATE INDEX IF NOT EXISTS orden_venta_cotizacion_idx ON orden_venta (cotizaciones_id, state)');
        DB::statement('CREATE INDEX IF NOT EXISTS orden_venta_numero_trgm_idx ON orden_venta USING gin (numero_orden_compra gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS cotizaciones_productos_cotizacion_state_idx ON cotizaciones_productos (cotizaciones_id, state)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $indexes = [
            'oportunidades_state_id_idx',
            'oportunidades_descripcion_trgm_idx',
            'oportunidades_clientes_state_idx',
            'cotizaciones_oportunidad_state_idx',
            'empresas_razon_social_trgm_idx',
            'empresas_ruc_dni_idx',
            'orden_venta_state_id_idx',
            'orden_venta_cotizacion_idx',
            'orden_venta_numero_trgm_idx',
            'cotizaciones_productos_cotizacion_state_idx',
        ];

        foreach ($indexes as $index) {
            DB::statement("DROP INDEX IF EXISTS {$index}");
        }
    }
};
