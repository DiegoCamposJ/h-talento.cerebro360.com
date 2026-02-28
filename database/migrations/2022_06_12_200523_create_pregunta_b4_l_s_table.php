<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreguntaB4LSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('preguntas_b4l', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->bigInteger('evaluacionB4L_id')->unsigned();
            $table->bigInteger('variable_id')->unsigned();
            $table->String('descripcion');
            $table->integer('valor');
            $table->string('estado');
            $table->string('color')->nullable();
            $table->string('tipo')->nullable();
            $table->integer('pareja');
            $table->string('usuario_actualiza',100)->nullable();
            $table->date('f_respuesta')->nullable();            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('preguntas_b4l');
    }
}
