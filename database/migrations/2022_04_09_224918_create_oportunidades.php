<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOportunidades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('oportunidades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('clientes_id')->unsigned()->index();
            $table->bigInteger('contactos_id')->unsigned()->index();
            $table->string('descripcion');
            $table->bigInteger('monedas_id')->unsigned()->index();
            $table->bigInteger('formas_pago_id')->unsigned()->index();
            $table->integer('numero');
            $table->bigInteger('estados_id')->unsigned()->index();
            $table->integer('secuencia');
            $table->boolean('state')->default(true);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('clientes_id')->references('id')->on('empresas')->onDelete('cascade');
            $table->foreign('contactos_id')->references('id')->on('personas')->onDelete('cascade');
            $table->foreign('monedas_id')->references('id')->on('monedas')->onDelete('cascade');
            $table->foreign('formas_pago_id')->references('id')->on('formas_pago')->onDelete('cascade');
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
        Schema::dropIfExists('oportunidades');
    }
}
