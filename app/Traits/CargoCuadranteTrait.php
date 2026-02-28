<?php
namespace App\Traits;


use App\Campana;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use Illuminate\Support\Str;
use Auth;


trait CargoCuadranteTrait
{
    use EmpateEvaluacionTrait;
    use CarreraEvaluacionTrait;

    public function cuadrante($cargo_id,$tipoEvaluador,$cuadrante)
    {
        //dd($tipoEvaluador,'tipoEvaluador');
        $CONS = 219;
        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$cargo_id)
        ->first();

        //dd($cargo);

        $idEvaluador = 0;
        $pondEvaluador = 0;
        switch ($tipoEvaluador)
        {
            case 'SUPERVISOR':
                $idEvaluador = $cargo->evaluador_supervisor;
                $pondEvaluador = $cargo->pond_supervisor;
                break;
            case 'PAR':
                $idEvaluador = $cargo->evaluador_par;
                $pondEvaluador = $cargo->pond_par;
                break;
            case 'TH':
                $idEvaluador = $cargo->evaluador_th;
                $pondEvaluador = $cargo->pond_th;
                break;
        }

        //dd($pondEvaluador);

        if ($idEvaluador > 0)
        {
            $C7 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C37','F35','I38','L37'])
            ->sum('valor');

            $E7 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C49','F48','I50','L48'])
            ->sum('valor');

            $C12 = $C7 + $E7;

            //---$C11
            $C6 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C38','F36','I36','L35'])
            ->sum('valor');

            $E6 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C50','F49','I49','L49'])
            ->sum('valor');

            $C11 = $C6 + $E6;

            //---$C10
            $C5 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C36','F38','I35','L36'])
            ->sum('valor');

            $E5 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C51','F50','I48','L51'])
            ->sum('valor');

            $C10 = $C5 + $E5;

            //---$C9P
            $C4 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C35','F37','I37','L38'])
            ->sum('valor');

            $E4 = DB::table('preguntas_b4l')
            ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
            ->where('evaluaciones_b4l.persona_id',$idEvaluador)
            ->where('evaluaciones_b4l.cargo_id',$cargo_id)
            ->where('evaluaciones_b4l.estado','FINALIZADA')
            ->whereIn('color',['C48','F51','I51','L50'])
            ->sum('valor');

            $C9 = $C4 + $E4;
            $C13 = $C9 + $C10 + $C11 + $C12;
            $C15 = 0;

            switch ($cuadrante)
            {
                    case 'A':
                        $C15 = ($C13 == 0) ? 0 : (($C9 * $CONS) / $C13);
                        break;

                    case 'B':
                        $C15 = ($C13 == 0) ? 0 : (($C10 * $CONS) / $C13);
                        break;

                    case 'C':
                        $C15 = ($C13 == 0) ? 0 : (($C11 * $CONS) / $C13);
                        break;

                    case 'D':
                        $C15 = ($C13 == 0) ? 0 : (($C12 * $CONS) / $C13);
                        break;
            }

        return round(($C15 * $pondEvaluador / 100 ),0);
        }

        return 0;
    }


}
