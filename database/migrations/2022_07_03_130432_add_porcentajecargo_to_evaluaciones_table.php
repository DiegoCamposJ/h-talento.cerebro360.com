<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPorcentajecargoToEvaluacionesTable extends Migration
{
    
    public function up()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->double('porcentaje_cargo', 8, 2)->default(0)->after('carrera_preferida');
            
        });
    }

    
    public function down()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->dropColumn('porcentaje_cargo');
        });
    }
}
