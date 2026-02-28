<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonasCargasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personas_cargas', function (Blueprint $table) {
            $table->id();
            $table->string('identificacion');
            $table->integer('id_campana');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('sexo');
            //$table->enum('sexo', ['M', 'F']);
            $table->string('email');
            $table->string('estado')->nullable();
            $table->string('observacion')->nullable();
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
        Schema::dropIfExists('personas_cargas');
    }
}
