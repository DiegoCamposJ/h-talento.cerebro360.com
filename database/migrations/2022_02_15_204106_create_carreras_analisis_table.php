<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarrerasAnalisisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carreras_analisis', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('evaluacion_id')->unsigned();
            $table->bigInteger('carrera_id')->unsigned();
            $table->string('carrera');
            $table->double('azul', 8, 2)->default(0);
            $table->double('verde', 8, 2)->default(0);
            $table->double('rojo', 8, 2)->default(0);
            $table->double('amarillo', 8, 2)->default(0);
            $table->double('evaluacion', 8, 2)->default(0);
            $table->string('tipo')->default('PROCESO');
            $table->integer('orden')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carreras_analisis');
    }
}
