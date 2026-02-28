<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPagoToEmpresasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->double('tarifa1', 4, 2)->default(0);
            $table->double('tarifa2', 4, 2)->default(0);
            $table->double('tarifa3', 4, 2)->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn('tarifa1');
            $table->dropColumn('tarifa2');
            $table->dropColumn('tarifa3');
        });
    }
}
