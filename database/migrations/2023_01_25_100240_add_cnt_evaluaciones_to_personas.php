<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCntEvaluacionesToPersonas extends Migration
{
	public function __construct()
	{
	}
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->integer('cnt_evaluaciones_quad')->default(0)->after('estado');
            $table->char('colaborador', 2)->default('SI')->after('cnt_evaluaciones_quad');            
        });
    }

    public function down()
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropColumn('cnt_evaluaciones_quad');
            $table->dropColumn('colaborador');
        });
    }
}
