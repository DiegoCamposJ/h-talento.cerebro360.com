<?php
namespace App\Traits;

use App\Pregunta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


trait ProfesionTrait
{

    public function MovilidadProfesion($tipo_profesion,$IdEvaluacion,$AZ, $VE, $RO, $AM, $CarreraPreferida, $CarreraPreferida2, $CarreraPreferida3, $CarreraPreferida4)
    {
        $MO_VALOR1   = max( abs($AZ), abs($VE), abs($RO), abs($AM));
        //---- MOVILIDAD 1--------------
        switch ($MO_VALOR1)
        {
            case abs($AZ):
                $MO_VALOR2 = max( abs($VE), abs($RO), abs($AM));
                $MOV_CUAD1='AZUL';
                break;
            case abs($VE):
                $MO_VALOR2 = max( abs($AZ), abs($RO), abs($AM));
                $MOV_CUAD1='VERDE';
                break;
            case abs($RO):
                $MO_VALOR2 = max( abs($AZ), abs($VE), abs($AM));
                $MOV_CUAD1='ROJO';
                break;
            case abs($AM):
                $MO_VALOR2 = max( abs($AZ), abs($VE), abs($RO));
                $MOV_CUAD1='AMARILLO';
                break;
        }

        $carreras = [];

        switch ($MOV_CUAD1)
        {
            case 'AZUL':

                $carreras = DB::table('profesiones_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('tipo', 'TMP')
                ->where('tipo_profesion', $tipo_profesion)
                ->orderBy('azul', 'DESC')
                ->get();

                break;

            case 'VERDE':
                $carreras = DB::table('profesiones_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('tipo', 'TMP')
                ->where('tipo_profesion', $tipo_profesion)
                ->orderBy('verde', 'DESC')
                ->get();

                break;

            case 'ROJO':
                $carreras = DB::table('profesiones_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('tipo', 'TMP')
                ->where('tipo_profesion', $tipo_profesion)
                ->orderBy('rojo', 'DESC')
                ->get();

                break;

            case 'AMARILLO':
                $carreras = DB::table('profesiones_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('tipo', 'TMP')
                ->where('tipo_profesion', $tipo_profesion)
                ->orderBy('amarillo', 'DESC')
                ->get();

        }

        //dd($carreras);

        for ($i = 0; $i < 4; $i++)
        {
            DB::table('profesiones_analisis')
                ->where('id', $carreras[$i]->id)
                ->where('tipo', 'TMP')
                ->where('tipo_profesion', $tipo_profesion)
                ->where('profesion_id','!=',$CarreraPreferida)
                ->where('profesion_id','!=',$CarreraPreferida2)
                ->where('profesion_id','!=',$CarreraPreferida3)
                ->where('profesion_id','!=',$CarreraPreferida4)
                ->update(['tipo' => 'RECOMENDADA', 'orden'=>($i+1)]);
        }

    }



    public function BuscarProfesion($tipo_profesion, $IdEvaluacion, $AZ, $VE, $RO, $AM, $CarreraPreferida, $CarreraPreferida2, $CarreraPreferida3, $CarreraPreferida4)
    {


        $constante = 295;

        $cntCarreras = DB::table('profesiones_analisis')
        ->where('evaluacion_id', $IdEvaluacion)
        ->where('tipo_profesion', $tipo_profesion)
        ->count();

        //dd($cntCarreras);

        if ($cntCarreras == 0)
        {
            $profesiones = DB::table('profesiones')
            ->where('tipo',$tipo_profesion)
            ->where('estado','ACTIVO')
            ->get();

            foreach($profesiones as $profesion)
            {
                $tmpEvaluacion = 100 - ( ( ( abs($AZ - $profesion->azul) +  abs($VE - $profesion->verde) + abs($RO - $profesion->rojo) + abs($AM - $profesion->amarillo)) / $constante) * 100);

                DB::table('profesiones_analisis')->insert([
                    'evaluacion_id'     => $IdEvaluacion,
                    'profesion_id'      => $profesion->id,
                    'profesion'         => $profesion->descripcion,
                    'azul'              => $profesion->azul,
                    'verde'             => $profesion->verde,
                    'rojo'              => $profesion->rojo,
                    'amarillo'          => $profesion->amarillo,
                    'evaluacion'        => $tmpEvaluacion,
                    'tipo_profesion'    => $tipo_profesion
                ]);
            }
            //dd('inserto carreras v1');

            for ($i = 1; $i < 5; $i++)
            {
                $maxEvaluacion = DB::table('profesiones_analisis')
                 ->where('evaluacion_id',$IdEvaluacion)
                 ->where('tipo', 'PROCESO')
                 ->where('tipo_profesion',$tipo_profesion)
                 ->where('profesion_id','!=',$CarreraPreferida)
                 ->where('profesion_id','!=',$CarreraPreferida2)
                 ->where('profesion_id','!=',$CarreraPreferida3)
                 ->where('profesion_id','!=',$CarreraPreferida4)
                 ->max('evaluacion');

                $carreraMax = DB::table('profesiones_analisis')
                ->where('evaluacion_id',$IdEvaluacion)
                ->where('tipo', 'PROCESO')
                ->where('tipo_profesion',$tipo_profesion)
                ->where('profesion_id','!=',$CarreraPreferida)
                ->where('profesion_id','!=',$CarreraPreferida2)
                ->where('profesion_id','!=',$CarreraPreferida3)
                ->where('profesion_id','!=',$CarreraPreferida4)
                ->where('evaluacion',$maxEvaluacion)
                ->first();

                DB::table('profesiones_analisis')
                ->where('id', $carreraMax->id)
                ->where('tipo_profesion',$tipo_profesion)
                ->update(['tipo' => 'TMP', 'orden'=>$i]);
            }



            DB::table('profesiones_analisis')
            ->where('tipo','PROCESO')
            ->where('evaluacion_id',$IdEvaluacion)
            ->where('tipo_profesion',$tipo_profesion)
            ->where('profesion_id','!=',$CarreraPreferida)
            ->where('profesion_id','!=',$CarreraPreferida2)
            ->where('profesion_id','!=',$CarreraPreferida3)
            ->where('profesion_id','!=',$CarreraPreferida4)
            ->delete();

            //dd('inserto carreras v3');

            $this->MovilidadProfesion($tipo_profesion,$IdEvaluacion,$AZ, $VE, $RO, $AM, $CarreraPreferida, $CarreraPreferida2, $CarreraPreferida3, $CarreraPreferida4);

        }

    }

}
