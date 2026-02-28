<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCargosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->bigInteger('empresa_id')->unsigned();
            $table->bigInteger('herramienta_id')->default(0);
            
            $table->string('nombre_cargo');
            $table->string('nivel_cargo');
            $table->string('area_cargo');            
            $table->string('cargo_supervisor')->nullable();
            $table->string('cargo_par')->nullable();
            $table->integer('num_roles_similares')->default(0);
            $table->string('tiempo_proceso')->nullable();            
            $table->string('perspectiva')->default('B4L');
            $table->bigInteger('evaluador_supervisor');
            $table->bigInteger('evaluador_par');


            $table->integer('cuadrante_a')->default(0);
            $table->integer('cuadrante_b')->default(0);
            $table->integer('cuadrante_c')->default(0);
            $table->integer('cuadrante_d')->default(0);
            $table->integer('num_funciones')->default(0);

            $table->integer('pond_th')->default(0);
            $table->integer('pond_supervisor')->default(0);
            $table->integer('pond_par')->default(0);

            $table->string('b4L_lineal_lateralA',20)->nullable;
            $table->string('b4L_frontal_basalB',20)->nullable;

            $table->integer('res_cuadrantea')->default(0);
            $table->integer('res_cuadranteb')->default(0);
            $table->integer('res_cuadrantec')->default(0);
            $table->integer('res_cuadranted')->default(0);
            


            $table->enum('estado', ['PROCESO','EVALUACION' ,'FINALIZADO'])->default('PROCESO');            
            $table->bigInteger('usuario_crea')->nullable();
            $table->bigInteger('usuario_actualiza')->nullable();
            $table->dateTime('f_creación')->nullable();
            $table->dateTime('f_actualizacion')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cargos');
    }
}
