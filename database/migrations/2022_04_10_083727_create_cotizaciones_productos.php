<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCotizacionesProductos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cotizaciones_productos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('cotizaciones_id')->unsigned()->index();
            $table->bigInteger('productos_id')->unsigned()->index()->nullable();
            $table->string('descripcion_producto');
            $table->bigInteger('proveedores_id')->unsigned()->index();
            $table->string('stock')->nullable();
            $table->integer('cantidad')->nullable();
            $table->double('costo')->nullable();
            $table->double('margen_ganancia')->nullable();
            $table->double('precio')->nullable();
            $table->double('importe_subtotal')->nullable();
            $table->double('importe_igv')->nullable();
            $table->double('importe_total')->nullable();
            $table->boolean('state')->default(true);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('cotizaciones_id')->references('id')->on('cotizaciones')->onDelete('cascade');
            $table->foreign('productos_id')->references('id')->on('productos')->onDelete('cascade');
            $table->foreign('proveedores_id')->references('id')->on('empresas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cotizaciones_productos');
    }
}
