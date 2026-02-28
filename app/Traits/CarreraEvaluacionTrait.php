<?php
namespace App\Traits;

use App\Pregunta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


trait CarreraEvaluacionTrait
{

    //Empate Nucleo QUAD
    public function BuscarCarrera($IdEvaluacion,$CarreraPreferida, $AZ, $VE, $RO, $AM)
    {
        //$constante=295;
        $constante = 295;

        $cntCarreras = DB::table('carreras_analisis')
        ->where('evaluacion_id', $IdEvaluacion)
        ->count();

        if ($cntCarreras == 0)
        {
            $carreras = DB::table('carreras')
            ->where('estado','ACTIVO')
            ->get();


            foreach($carreras as $carrera)
            {
                $tmpEvaluacion = 100 - ( ( ( abs($AZ - $carrera->azul) +  abs($VE - $carrera->verde) + abs($RO - $carrera->rojo) + abs($AM - $carrera->amarillo)) / $constante) * 100);

                DB::table('carreras_analisis')->insert([
                    'evaluacion_id' =>$IdEvaluacion,
                    'carrera_id'    =>$carrera->id,
                    'carrera'       =>$carrera->carrera,
                    'azul'          =>$carrera->azul,
                    'verde'         =>$carrera->verde,
                    'rojo'          =>$carrera->rojo,
                    'amarillo'      =>$carrera->amarillo,
                    'evaluacion'    => $tmpEvaluacion
                ]);

            }


            for ($i = 1; $i <= 5; $i++)
            {
                $maxEvaluacion = DB::table('carreras_analisis')
                 ->where('evaluacion_id',$IdEvaluacion)
                 ->where('tipo', 'PROCESO')
                 ->max('evaluacion');

                $carreraMax = DB::table('carreras_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('evaluacion',$maxEvaluacion)
                ->where('tipo', 'PROCESO')
                ->first();

                // DB::table('carreras_analisis')
                //     ->where('id', $carreraMax->id)
                //     ->update(['tipo' => 'RECOMENDADA', 'orden'=>$i]);

                DB::table('carreras_analisis')
                ->where('id', $carreraMax->id)
                ->update(['tipo' => 'TMP', 'orden'=>$i]);


            }

            DB::table('carreras_analisis')
            ->where('tipo','PROCESO')
            ->where('evaluacion_id',$IdEvaluacion)
            ->where('carrera_id','!=',$CarreraPreferida)
            ->delete();

            $MO_VALOR1   = max( abs($AZ), abs($VE), abs($RO), abs($AM));
            switch ($MO_VALOR1)
            {
                case $AZ:
                    $MO_VALOR2 = max( abs($VE), abs($RO), abs($AM));
                    $MO_VALOR2_2 = max( $VE, $RO, $AM);
                    $MO_VALOR2_3 = min( $VE, $RO, $AM);
                    $MOV_CUAD1='AZUL';
                    break;

                case $VE:
                    $MO_VALOR2 = max( abs($AZ), abs($RO), abs($AM));
                    $MO_VALOR2_2 = max( $AZ, $RO, $AM);
                    $MO_VALOR2_3 = min( $AZ, $RO, $AM);
                    $MOV_CUAD1='VERDE';
                    break;

                case $RO:
                    $MO_VALOR2 = max( abs($AZ), abs($VE), abs($AM));
                    $MO_VALOR2_2 = max( $AZ, $VE, $AM);
                    $MO_VALOR2_3 = min( $AZ, $VE, $AM);
                    $MOV_CUAD1='ROJO';
                    break;

                case $AM:
                    $MO_VALOR2 = max( abs($AZ), abs($VE), abs($RO));
                    $MO_VALOR2_2 = max( $AZ, $VE, $RO);
                    $MO_VALOR2_3 = min( $AZ, $VE, $RO);
                    $MOV_CUAD1='AMARILLO';
                    break;

            }

            if ($MO_VALOR2 == $AZ && $MOV_CUAD1 != 'AZUL')
                $MOV_CUAD2='AZUL';


            if ($MO_VALOR2 == $VE && $MOV_CUAD1 != 'VERDE')
                $MOV_CUAD2='VERDE';

            if ($MO_VALOR2 == $RO && $MOV_CUAD1 != 'ROJO')
                 $MOV_CUAD2='ROJO';


            if ($MO_VALOR2 == $AM && $MOV_CUAD1 != 'AMARILLO')
                $MOV_CUAD2='AMARILLO';


            switch ($MOV_CUAD1)
            {
                case 'AZUL':
                    $max1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('azul');

                    $cMax1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('azul',$max1)
                    ->where('tipo', 'TMP')
                    ->first();
                    DB::table('carreras_analisis')->where('id', $cMax1->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>1]);
                    break;

                case 'VERDE':
                    $max1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('verde');

                    $cMax1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('verde',$max1)
                    ->where('tipo', 'TMP')
                    ->first();
                    DB::table('carreras_analisis')->where('id', $cMax1->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>1]);
                    break;

                case 'ROJO':
                    $max1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('rojo');

                    $cMax1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('rojo',$max1)
                    ->where('tipo', 'TMP')
                    ->first();
                    DB::table('carreras_analisis')->where('id', $cMax1->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>1]);
                    break;

                case 'AMARILLO':
                    $max1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('amarillo');

                    $cMax1 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('amarillo',$max1)
                    ->where('tipo', 'TMP')
                    ->first();
                    DB::table('carreras_analisis')->where('id', $cMax1->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>1]);
                    break;

            }

            switch ($MOV_CUAD2)
            {
                case 'AZUL':
                    $max2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('azul');

                    $cMax2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('azul',$max2)
                    ->where('tipo', 'TMP')
                    ->first();

                    DB::table('carreras_analisis')->where('id', $cMax2->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>2]);
                    break;

                case 'VERDE':
                    $max2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('verde');

                    $cMax2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('verde',$max2)
                    ->where('tipo', 'TMP')
                    ->first();

                    DB::table('carreras_analisis')->where('id', $cMax2->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>2]);
                    break;

                case 'ROJO':
                    $max2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('rojo');

                    $cMax2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('rojo',$max2)
                    ->where('tipo', 'TMP')
                    ->first();

                    DB::table('carreras_analisis')->where('id', $cMax2->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>2]);
                    break;

                case 'AMARILLO':
                    $max2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('tipo', 'TMP')
                    ->max('amarillo');

                    $cMax2 = DB::table('carreras_analisis')
                    ->where('evaluacion_id',$IdEvaluacion)
                    ->where('amarillo',$max2)
                    ->where('tipo', 'TMP')
                    ->first();

                    DB::table('carreras_analisis')->where('id', $cMax2->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>2]);
                    break;

            }

            // DB::table('carreras_analisis')
            // ->where('id', $cMax2->id)
            // ->where('tipo', 'TMP')
            // ->update(['orden'=>4]);

            $max3 = DB::table('carreras_analisis')
                 ->where('evaluacion_id',$IdEvaluacion)
                 ->where('tipo', 'TMP')
                 ->max('evaluacion');

            $cMax3 = DB::table('carreras_analisis')
            ->where('evaluacion_id',$IdEvaluacion)
            ->where('evaluacion',$max3)
            ->where('tipo', 'TMP')
            ->first();

            DB::table('carreras_analisis')->where('id', $cMax3->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>3]);


            $max4 = DB::table('carreras_analisis')
                 ->where('evaluacion_id',$IdEvaluacion)
                 ->where('tipo', 'TMP')
                 ->max('evaluacion');

            $cMax4 = DB::table('carreras_analisis')
            ->where('evaluacion_id',$IdEvaluacion)
            ->where('evaluacion',$max4)
            ->where('tipo', 'TMP')
            ->first();

            DB::table('carreras_analisis')->where('id', $cMax4->id)->update(['tipo' => 'RECOMENDADA', 'orden'=>4]);

            DB::table('carreras_analisis')
            ->where('evaluacion_id',$IdEvaluacion)
            ->where('tipo', 'TMP')
            ->update(['tipo' => 'RECOMENDADA', 'orden'=>5]);


        }





    }

}
