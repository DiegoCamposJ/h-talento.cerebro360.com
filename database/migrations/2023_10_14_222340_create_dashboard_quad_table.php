<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDashboardQuadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dashboard_quad', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('dashboard_id')->unsigned();
            $table->bigInteger('persona_id')->unsigned();
            $table->bigInteger('evaluacion_id')->unsigned();
            $table->integer('v1')->default(0);
            $table->integer('v2')->default(0);
            $table->integer('v3')->default(0);
            $table->integer('v4')->default(0);
            $table->integer('v5')->default(0);
            $table->integer('v6')->default(0);
            $table->integer('v7')->default(0);
            $table->integer('v8')->default(0);
            $table->double('h_izqquierdo', 4, 2);
            $table->double('h_derecho', 4, 2);
            $table->double('neocortex', 4, 2);
            $table->double('limbica', 4, 2);
            $table->string('flujo');
            $table->string('colorn');
            $table->string('colorc');
            $table->string('codigo');

            $table->integer('f1x')->default(0);
            $table->integer('f1y')->default(0);
            $table->integer('f2x')->default(0);
            $table->integer('f2y')->default(0);
            $table->integer('f3x')->default(0);
            $table->integer('f3y')->default(0);
            $table->integer('f4x')->default(0);
            $table->integer('f4y')->default(0);
            $table->integer('puntaje1')->default(0);
            $table->integer('puntaje2')->default(0);
            $table->integer('puntaje3')->default(0);
            $table->integer('puntaje4')->default(0);
            $table->integer('puntaje1c')->default(0);
            $table->enum('sexo', ['F', 'M'])->default('M');
            $table->date('f_nacimiento')->nullable();
            $table->integer('edad')->default(0);
            $table->string('lider')->default('NO');
            $table->string('color_diagrama')->default('#000000');
            $table->double('porcentaje_compatibilidad', 4, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dashboard_quad');
    }
}
