<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescriptoresToEvaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->double('h_izqquierdo', 4, 2)->default(0)->after('v12');
            $table->double('h_derecho', 4, 2)->default(0)->after('h_izqquierdo');
            $table->double('neocortex', 4, 2)->default(0)->after('h_derecho');
            $table->double('limbica', 4, 2)->default(0)->after('neocortex');

            $table->string('flujo')->default('')->after('limbica');
            $table->string('colorn')->default('')->after('flujo');
            $table->string('colorc')->default('')->after('colorn');
            $table->string('codigo')->default('')->after('colorc');

            $table->integer('f1x')->default(0)->after('codigo');
            $table->integer('f1y')->default(0)->after('f1x');

            $table->integer('f2x')->default(0)->after('f1y');
            $table->integer('f2y')->default(0)->after('f2x');

            $table->integer('f3x')->default(0)->after('f2y');
            $table->integer('f3y')->default(0)->after('f3x');

            $table->integer('f4x')->default(0)->after('f3y');
            $table->integer('f4y')->default(0)->after('f4x');

            $table->integer('puntaje1')->default(0)->after('f4y');
            $table->integer('puntaje2')->default(0)->after('puntaje1');
            $table->integer('puntaje3')->default(0)->after('puntaje2');
            $table->integer('puntaje4')->default(0)->after('puntaje3');
            $table->integer('puntaje1c')->default(0)->after('puntaje4');
            $table->integer('puntaje2c')->default(0)->after('puntaje1c');
            $table->integer('puntaje3c')->default(0)->after('puntaje2c');
            $table->integer('puntaje4c')->default(0)->after('puntaje3c');


            $table->enum('estado_pago', ['PENDIENTE', 'PAGADO'])->default('PENDIENTE')->after('puntaje4c');
            $table->double('valor_pago', 4, 2)->default(0)->after('estado_pago');
            $table->bigInteger('usuario_registra_pago')->nullable()->after('valor_pago');
            $table->dateTime('fecha_pago')->nullable()->after('usuario_registra_pago');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->dropColumn('h_izqquierdo');
            $table->dropColumn('h_derecho');
            $table->dropColumn('neocortex');
            $table->dropColumn('limbica');
            $table->dropColumn('flujo');
            $table->dropColumn('colorn');
            $table->dropColumn('colorc');
            $table->dropColumn('codigo');
            $table->dropColumn('f1x');
            $table->dropColumn('f1y');
            $table->dropColumn('f2x');
            $table->dropColumn('f2y');
            $table->dropColumn('f3x');
            $table->dropColumn('f3y');
            $table->dropColumn('f4x');
            $table->dropColumn('f4y');
            $table->dropColumn('puntaje1');
            $table->dropColumn('puntaje2');
            $table->dropColumn('puntaje3');
            $table->dropColumn('puntaje4');
            $table->dropColumn('puntaje1c');
            $table->dropColumn('puntaje2c');
            $table->dropColumn('puntaje3c');
            $table->dropColumn('puntaje4c');

            $table->dropColumn('estado_pago');
            $table->dropColumn('valor_pago');
            $table->dropColumn('usuario_registra_pago');
            $table->dropColumn('fecha_pago');
        });
    }
}
