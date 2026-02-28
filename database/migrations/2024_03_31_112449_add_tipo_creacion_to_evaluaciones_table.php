<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoCreacionToEvaluacionesTable extends Migration
{

    public function up()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {

            $table->enum('tipo_creacion', ['INDIVUAL', 'BATCH'])->nullable()->after('cliente');
            $table->enum('preguntas_creadas', ['SI', 'NO'])->nullable()->after('tipo_creacion');

        });
    }

    public function down()
    {
        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->dropColumn('tipo_creacion');
            $table->dropColumn('preguntas_creadas');

        });
    }
}
