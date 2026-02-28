<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Auth;
use Illuminate\Support\Str;

trait PorcentajeCargoTrait
{
    public function porcentajeCargo($evaluacion,$campana)
    {
        $CONS_QUAD = 295;
        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$campana->cargo_id)
        ->first();

        $tmpEvaluacion = 100 - ( ( ( abs($evaluacion->v1 - $cargo->res_cuadrantea) +  abs($evaluacion->v2 - $cargo->res_cuadranteb) + abs($evaluacion->v3 - $cargo->res_cuadrantec) + abs($evaluacion->v4 - $cargo->res_cuadranted)) / $CONS_QUAD) * 100);

        DB::table('evaluaciones')
            ->where('id', $evaluacion->id)
            ->update([  'porcentaje_cargo' => $tmpEvaluacion]);

    }



}
