<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampanasBatchTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campanas_batch', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('campana_id')->default(0);
            $table->enum('estado', ['CREADA','PROCESO','FINALIZADA'])->default('CREADA');
            $table->integer('total_evaluaciones')->default(0);
            $table->integer('total_creadas')->default(0);
            $table->date('fecha_creacion')->nullable();
            $table->date('fecha_finalizacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campanas_batch');
    }
}
