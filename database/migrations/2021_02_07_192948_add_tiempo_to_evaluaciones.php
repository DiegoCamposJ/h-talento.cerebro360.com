<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTiempoToEvaluaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->integer('tiempo')->default(0)->after('ruta');
            $table->dateTime('f_inicio')->nullable()->after('tiempo');;
            $table->dateTime('f_fin')->nullable()->after('f_inicio');;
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
            $table->dropColumn('tiempo');
            $table->dropColumn('f_inicio');
            $table->dropColumn('f_fin');
        });
    }
}
