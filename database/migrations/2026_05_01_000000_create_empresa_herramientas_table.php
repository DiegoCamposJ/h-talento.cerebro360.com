<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresaHerramientasTable extends Migration
{
    public function up()
    {
        Schema::create('empresa_herramientas', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('empresa_id')->unsigned();
            $table->bigInteger('herramienta_id')->unsigned();
            $table->enum('estado', ['ACTIVO','INACTIVO'])->default('ACTIVO');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('empresa_herramientas');
    }
}
