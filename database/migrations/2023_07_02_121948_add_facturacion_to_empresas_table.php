<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFacturacionToEmpresasTable extends Migration
{
    
    public function up()
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->char('factura_individual', 2)->default('NO');
            $table->char('consultor', 2)->default('NO');
            $table->integer('empresa_padre')->default(0);
            $table->char('recibir_notificaciones', 2)->default('NO');
        });
    }

    
    public function down()
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn('factura_individual');
            $table->dropColumn('consultor');
            $table->dropColumn('empresa_padre');
            $table->dropColumn('recibir_notificaciones');
        });
    }
}
