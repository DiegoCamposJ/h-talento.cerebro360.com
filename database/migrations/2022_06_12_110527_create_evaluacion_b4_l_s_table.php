<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluacionB4LSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evaluaciones_b4l', function (Blueprint $table) {
            $table->id();            
            $table->string('slug');
            $table->bigInteger('cargo_id')->unsigned();
            $table->bigInteger('persona_id')->unsigned();
            $table->integer('v1')->default(0);
            $table->integer('v2')->default(0);
            $table->integer('v3')->default(0);
            $table->integer('v4')->default(0);
            $table->integer('v5')->default(0);
            $table->integer('v6')->default(0);
            $table->integer('v7')->default(0);
            $table->integer('v8')->default(0);
            $table->enum('estado', ['PENDIENTE','PROCESO', 'FINALIZADA', 'ABANDONADA']);
            $table->string('ruta')->default('B4LIntro');
            $table->string('cliente')->nullable();
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->enum('evaluador', ['SUPERVISOR','PAR']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evaluaciones_b4l');
    }
}
