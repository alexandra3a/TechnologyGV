<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orden_venta_productos', 'cotizacion_producto_id')) {
            Schema::table('orden_venta_productos', fn (Blueprint $table) =>
                $table->unsignedBigInteger('cotizacion_producto_id')->nullable()->index());
        }
        DB::statement('CREATE INDEX IF NOT EXISTS cotizaciones_productos_cotizacion_producto_state_idx ON cotizaciones_productos (cotizaciones_id, productos_id, state)');
        // Only link historical rows when there is exactly one matching quotation line.
        DB::statement('UPDATE orden_venta_productos SET cotizacion_producto_id = (
            SELECT MIN(cp.id) FROM cotizaciones_productos cp
            JOIN orden_venta ov ON ov.cotizaciones_id = cp.cotizaciones_id
            WHERE ov.id = orden_venta_productos.orden_venta_id
              AND cp.productos_id = orden_venta_productos.productos_id AND cp.state = 1
            HAVING COUNT(*) = 1
        ) WHERE cotizacion_producto_id IS NULL');
    }

    public function down(): void
    {
        // Preserve the origin of historical purchases.
    }
};
