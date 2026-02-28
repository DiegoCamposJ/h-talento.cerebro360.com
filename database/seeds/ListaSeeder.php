<?php

use Illuminate\Database\Seeder;

class ListaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //----NIVEL_CARGO
        DB::table('listas')->insert([
            'descripcion'=>'Operativo',            
            'valor'=>'OPER',
            'tipo'=>'NIVEL_CARGO',
            'estado'=>'ACTIVO',            
        ]);
        
        DB::table('listas')->insert([
            'descripcion'=>'Responsabilidad Media',
            'valor'=>'RESP-MEDIA',
            'tipo'=>'NIVEL_CARGO',
            'estado'=>'ACTIVO',
        ]);
        DB::table('listas')->insert([
            'descripcion'=>'Responsabilidad Alta',
            'valor'=>'RESP-ALTA',
            'tipo'=>'NIVEL_CARGO',
            'estado'=>'ACTIVO',
        ]);

        //-----AREA_CARGO
        DB::table('listas')->insert([
            'descripcion'=>'Gestión de Ventas o Marketing',
            'valor'=>'VENTAS',
            'tipo'=>'AREA_CARGO',
            'estado'=>'ACTIVO',
        ]);

        DB::table('listas')->insert([
            'descripcion'=>'Producción (Bienes o Servicios)',
            'valor'=>'PRODUCCION',
            'tipo'=>'AREA_CARGO',
            'estado'=>'ACTIVO',
        ]);

        DB::table('listas')->insert([
            'descripcion'=>'Administración de Contabilidad y Finanzas',
            'valor'=>'FINANZAS',
            'tipo'=>'AREA_CARGO',
            'estado'=>'ACTIVO',
        ]);

        DB::table('listas')->insert([
            'descripcion'=>'Talento Humano',
            'valor'=>'RECURSOSH',
            'tipo'=>'AREA_CARGO',
            'estado'=>'ACTIVO',
        ]);

        DB::table('listas')->insert([
            'descripcion'=>'Otros',
            'valor'=>'OTROS',
            'tipo'=>'AREA_CARGO',
            'estado'=>'ACTIVO',
        ]);

    }
}
