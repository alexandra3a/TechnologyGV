<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCotizaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('oportunidades_id')->unsigned()->index();
            $table->string('descripcion');
            $table->bigInteger('tiempos_validez_id')->unsigned()->index();
            $table->integer('numero');
            $table->bigInteger('estados_id')->unsigned()->index();
            $table->integer('secuencia');
            $table->boolean('state')->default(true);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('oportunidades_id')->references('id')->on('oportunidades')->onDelete('cascade');
            $table->foreign('tiempos_validez_id')->references('id')->on('tiempos_validez')->onDelete('cascade');
            $table->foreign('estados_id')->references('id')->on('estados')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cotizaciones');
    }
}
