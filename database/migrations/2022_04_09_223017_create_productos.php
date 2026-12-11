<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('numero_parte')->unique();
            $table->string('producto');
            $table->string('descripcion')->nullable();
            $table->bigInteger('unidades_medidas_id')->unsigned()->index();
            $table->bigInteger('marcas_id')->unsigned()->index();
            $table->boolean('state')->default(true);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('unidades_medidas_id')->references('id')->on('unidades_medidas')->onDelete('cascade');
            $table->foreign('marcas_id')->references('id')->on('marcas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productos');
    }
}
