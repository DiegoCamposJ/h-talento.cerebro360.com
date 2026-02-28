<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfesionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profesiones', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion');
            $table->double('azul', 8, 2);
            $table->double('verde', 8, 2);
            $table->double('rojo', 8, 2);
            $table->double('amarillo', 8, 2);
            $table->string('tipo')->default('PROFESION');
            $table->enum('estado', ['ACTIVO', 'INACTIVO'])->default('ACTIVO');
            $table->string('usuario_registra',100);
            $table->string('usuario_actualiza',100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('profesiones');
    }
}
