<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNacimientoToPersonasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('personas', function (Blueprint $table) {

            $table->integer('edad')->default(0)->after('f_nacimiento');
            $table->enum('lider', ['SI', 'NO'])->default('NO')->after('edad');
            $table->bigInteger('id_departamento')->default(0)->after('lider');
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
            $table->dropColumn('edad');
            $table->dropColumn('lider');
            $table->dropColumn('id_departamento');
        });
    }
}
