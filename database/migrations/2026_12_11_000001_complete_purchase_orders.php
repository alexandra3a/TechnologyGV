<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orden_compra', function (Blueprint $table) {
            if (!Schema::hasColumn('orden_compra', 'proveedores_id')) {
                $table->unsignedBigInteger('proveedores_id')->nullable()->index();
            }
            if (!Schema::hasColumn('orden_compra', 'comentario')) {
                $table->text('comentario')->nullable();
            }
        });
        if (!Schema::hasTable('orden_compra_detalles')) Schema::create('orden_compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('orden_compra_id')->index();
            $table->unsignedBigInteger('orden_venta_producto_id')->index();
            $table->unsignedBigInteger('productos_id')->index();
            $table->decimal('cantidad', 15, 3);
            $table->decimal('costo_compra', 18, 5);
            $table->decimal('importe_subtotal', 18, 2);
            $table->decimal('importe_igv', 18, 2);
            $table->decimal('importe_total', 18, 2);
            $table->timestamps();
            $table->unique(['orden_compra_id', 'orden_venta_producto_id'], 'compra_linea_unica');
        });
        if (!Schema::hasTable('orden_compra_eventos')) Schema::create('orden_compra_eventos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('orden_compra_id')->index();
            $table->unsignedBigInteger('usuarios_id')->nullable();
            $table->string('descripcion', 500);
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        // Deliberately preserve purchasing records and history on rollback.
        // Reversing this migration requires an explicit data retention plan.
    }
};
