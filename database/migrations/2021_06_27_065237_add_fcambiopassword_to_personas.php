<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFcambiopasswordToPersonas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('personas', function (Blueprint $table) {            
            $table->date('f_cambio_password')->after('pass')->nullable();
            $table->integer('acceso_capacitacion')->default(0)->after('notificado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropColumn('f_cambio_password');
            $table->dropColumn('acceso_capacitacion');
        });
    }
}
