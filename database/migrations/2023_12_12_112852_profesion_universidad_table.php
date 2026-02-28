<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProfesionUniversidadTable extends Migration
{

    public function up()
    {
        Schema::create('profesiones_universidad', function (Blueprint $table) {
            $table->id();
            $table->integer('id_profesion');
            $table->integer('id_universidad');
        });
    }

    public function down()
    {
        Schema::dropIfExists('profesiones_universidad');
    }
}
