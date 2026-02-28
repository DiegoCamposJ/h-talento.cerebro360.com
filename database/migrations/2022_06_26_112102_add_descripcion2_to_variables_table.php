<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescripcion2ToVariablesTable extends Migration
{
    
    public function up()
    {
        Schema::table('variables', function (Blueprint $table) {            
            $table->string('descripcion2',1000)->nullable()->after('descripcion');
            $table->string('descripcion3',1000)->nullable()->after('descripcion2');
        });
    }

    
    public function down()
    {
        Schema::table('variables', function (Blueprint $table) {
            $table->dropColumn('descripcion2');
            $table->dropColumn('descripcion3');
        });
    }
}
