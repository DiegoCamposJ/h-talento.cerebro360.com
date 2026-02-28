<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfesionesToEvaluacionesTable extends Migration
{

    public function up()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->integer('carrera_preferida2')->default(0)->after('carrera_preferida');
            $table->integer('carrera_preferida3')->default(0)->after('carrera_preferida2');
            $table->integer('carrera_preferida4')->default(0)->after('carrera_preferida3');
        });
    }

    public function down()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->dropColumn('carrera_preferida2');
            $table->dropColumn('carrera_preferida3');
            $table->dropColumn('carrera_preferida4');
        });
    }
}
