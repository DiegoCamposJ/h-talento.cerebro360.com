<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoToCampanas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campanas', function (Blueprint $table) {            
            $table->enum('tipo', ['EMPRESA','PERSONALIZADA','OTRA'])->after('estado')->nullable();            
            $table->integer('capacitacion')->default(0)->after('tipo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('campanas', function (Blueprint $table) {
            $table->dropColumn('tipo');
            $table->dropColumn('capacitacion');
        });
    }
}
