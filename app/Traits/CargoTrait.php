<?php
namespace App\Traits;


use App\Campana;
use App\Persona;
use App\EvaluacionB4L;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use App\Traits\PersonaTrait;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use Auth;
use App\Traits\CargoCuadranteTrait;


trait CargoTrait
{
    use EmpateEvaluacionTrait;
    use CarreraEvaluacionTrait;
    use CargoCuadranteTrait;
    use PersonaTrait;


    public function cuadranteA($cargo_id)
    {
        $CONS = 295;
        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$cargo_id)
        ->first();

        //----------------EVALUADOR SUPERVISOR------------------------
        $C7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12S = $C7S + $E7S;

        //---$C11S
        $C6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');


        $E6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11S = $C6S + $E6S;

        //---$C10S
        $C5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10S = $C5S + $E5S;


        //---$C9S
        $C4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9S = $C4S + $E4S;
        $C13S = $C9S + $C10S + $C11S + $C12S;



        $C15S = ($C9S * $CONS) / $C13S;
        $C3S = $C15S;
        $K3S = $C3S * ($cargo->pond_supervisor/100);

        //----------------EVALUADOR PAR------------------------

        //---$C12P

        $C7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12P = $C7P + $E7P;

        //---$C11P
        $C6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11P = $C6P + $E6P;

        //---$C10P
        $C5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10P = $C5P + $E5P;

        //---$C9P
        $C4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9P = $C4P + $E4P;
        //---------------
        $C13P = $C9P + $C10P + $C11P + $C12P;
        $C15P = ($C13P == 0) ? 0 : (($C9P * $CONS) / $C13P);
        $C18P = $C15P;
        $K18P = ($C18P * $cargo->pond_par / 100 );

        //TALENTO HUMANO

        //----k30
        $k30T = $cargo->num_funciones * 10;
        $k33T = $cargo->cuadrante_a;
        $L33T = ($k30T == 0) ? 0 : ($k33T / $k30T);
        //$L33T = $k33T / $k30T;
        $M33T = $L33T * $CONS;
        $N33T = ($M33T * $cargo->pond_th / 100);

        return round($K3S + $K18P + $N33T,0);
    }

    public function cuadranteB($cargo_id)
    {

        $CONS = 295;
        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$cargo_id)
        ->first();
        //----------------EVALUADOR SUPERVISOR------------------------
        $C7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12S = $C7S + $E7S;

        //---$C11S
        $C6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11S = $C6S + $E6S;

        //---$C10S
        $C5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10S = $C5S + $E5S;


        //---$C9S
        $C4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9S = $C4S + $E4S;

        $C13S = $C9S + $C10S + $C11S + $C12S;
        $C16S = ($C10S * $CONS) / $C13S;

        $C4S = $C16S;
        $K4S = $C4S * ($cargo->pond_supervisor/100);

        //----------------EVALUADOR PAR------------------------

        //---$C12P

        $C7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12P = $C7P + $E7P;

        //---$C11P
        $C6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11P = $C6P + $E6P;

        //---$C10P
        $C5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10P = $C5P + $E5P;

        //---$C9P
        $C4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9P = $C4P + $E4P;
        //---------------

        $C13P = $C9P + $C10P + $C11P + $C12P;

        $C16P = ($C13P == 0) ? 0 : (($C10P * $CONS) / $C13P);

        // if ($C13P == 0)
        //     $C16P = 0;
        // else
        //     $C16P = ($C10P * $CONS) / $C13P;

        $C19P = $C16P;
        $K19P = ($C19P * $cargo->pond_par / 100 );

        //----k30
        $k30T = $cargo->num_funciones * 10;
        $k34T = $cargo->cuadrante_b;
        $L34T = ($k30T == 0) ? 0 : ($k34T / $k30T);
        //$L34T = $k34T / $k30T;
        $M34T = $L34T * $CONS;
        $N34T = ($M34T * $cargo->pond_th / 100);
        return round($K4S + $K19P + $N34T,0);
    }

    public function cuadranteC($cargo_id)
    {
        $CONS = 295;

        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$cargo_id)
        ->first();

        //----------------EVALUADOR SUPERVISOR------------------------

        $C7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');


        $E7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12S = $C7S + $E7S;

        //---$C11S
        $C6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');


        $C11S = $C6S + $E6S;

        //---$C10S
        $C5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10S = $C5S + $E5S;

        //---$C9S
        $C4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9S = $C4S + $E4S;

        $C13S = $C9S + $C10S + $C11S + $C12S;
        $C17S = ($C11S * $CONS) / $C13S;

        $C5S = $C17S;
        $K5S = $C5S * ($cargo->pond_supervisor/100);


        //----------------EVALUADOR PAR------------------------

        //---$C12P

        $C7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12P = $C7P + $E7P;

        //---$C11P
        $C6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11P = $C6P + $E6P;

        //---$C10P
        $C5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10P = $C5P + $E5P;

        //---$C9P
        $C4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9P = $C4P + $E4P;
        //---------------
        $C13P = $C9P + $C10P + $C11P + $C12P;
        $C17P = ($C13P == 0) ? 0 : (($C11P * $CONS) / $C13P);
        // if ($C13P == 0)
        //     $C17P = 0;
        // else
        //     $C17P = ($C11P * $CONS) / $C13P;

        $C20P = $C17P;
        $K20P = ($C20P * $cargo->pond_par / 100 );

        //----
        $k30T = $cargo->num_funciones * 10;
        $k35T = $cargo->cuadrante_c;
        $L35T = ($k30T == 0) ? 0 : ($k35T / $k30T);
        //$L35T = $k35T / $k30T;

        $M35T = $L35T * $CONS;
        $N35T = ($M35T * $cargo->pond_th / 100);
        return round($K5S + $K20P + $N35T,0);
    }

    public function cuadranteD($cargo_id)
    {
        $CONS = 295;

        $cargo = DB::table('cargos')
        ->select('cargos.*')
        ->where('id',$cargo_id)
        ->first();

        //----------------EVALUADOR SUPERVISOR------------------------

        $C7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');


        $E7S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12S = $C7S + $E7S;

        //---$C11S
        $C6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');


        $C11S = $C6S + $E6S;

        //---$C10S
        $C5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10S = $C5S + $E5S;

        //---$C9S
        $C4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4S = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_supervisor)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9S = $C4S + $E4S;

        $C13S = $C9S + $C10S + $C11S + $C12S;
        $C18S = ($C12S * $CONS) / $C13S;

        $C6S = $C18S;
        $K6S = $C6S * ($cargo->pond_supervisor/100);
        //----------------EVALUADOR PAR------------------------

        //---$C12P

        $C7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C37','F35','I38','L37'])
        ->sum('valor');

        $E7P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C49','F48','I50','L48'])
        ->sum('valor');

        $C12P = $C7P + $E7P;

        //---$C11P
        $C6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C38','F36','I36','L35'])
        ->sum('valor');

        $E6P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C50','F49','I49','L49'])
        ->sum('valor');

        $C11P = $C6P + $E6P;

        //---$C10P
        $C5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C36','F38','I35','L36'])
        ->sum('valor');

        $E5P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C51','F50','I48','L51'])
        ->sum('valor');

        $C10P = $C5P + $E5P;

        //---$C9P
        $C4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C35','F37','I37','L38'])
        ->sum('valor');

        $E4P = DB::table('preguntas_b4l')
        ->join('evaluaciones_b4l', 'preguntas_b4l.evaluacionB4L_id', '=', 'evaluaciones_b4l.id')
        ->where('evaluaciones_b4l.persona_id','=',$cargo->evaluador_par)
        ->where('evaluaciones_b4l.cargo_id',$cargo_id)
        ->where('evaluaciones_b4l.estado','FINALIZADA')
        ->whereIn('color',['C48','F51','I51','L50'])
        ->sum('valor');

        $C9P = $C4P + $E4P;
        //---------------
        $C13P = $C9P + $C10P + $C11P + $C12P;
        $C18P = ($C13P == 0) ? 0 : (($C12P * $CONS) / $C13P);

        // if ($C13P == 0)
        //     $C18P = 0;
        // else
        //     $C18P = ($C12P * $CONS) / $C13P;
        $C21P = $C18P;
        $K21P = ($C21P * $cargo->pond_par / 100 );

        //----
        $k30T = $cargo->num_funciones * 10;
        $k36T = $cargo->cuadrante_d;

        $L36T = ($k30T == 0) ? 0 : ($k36T / $k30T);
        //$L36T = $k36T / $k30T;

        $M36T = $L36T * $CONS;
        $N36T = ($M36T * $cargo->pond_th / 100);
        return round($K6S + $K21P + $N36T,0);
    }

    public function cuadranciasCargo($idCargo, $resultados)
    {


        $cargo = DB::table('cargos')
            ->join('listas', 'cargos.nivel_cargo', '=', 'listas.valor')
            ->select('cargos.*','listas.descripcion as nivel')
            ->where('cargos.id',$idCargo)
            ->where('listas.tipo','NIVEL_CARGO')
            ->first();

        $departamento = DB::table('departamentos')
        ->select('nombre')
        ->where('id',$cargo->area_cargo)
        ->first();



        //Crear Campaña para definir QUAD de los postulantes al cargo
        if ($cargo->res_cuadrantea == 0 && $cargo->res_cuadranteb == 0 && $cargo->res_cuadrantec == 0 && $cargo->res_cuadranted == 0 )
        {
            $CONS_QUAD  = 295;
            $CONS_CARGO = 219;

            $dt = Carbon::now();
            $fecha = Carbon::now();
            $A_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'A');
            $A_PAR   = $this->cuadrante($idCargo,'PAR', 'A');
            $A_RH    = $this->cuadrante($idCargo,'TH', 'A');
            $CA = round($A_SUPER + $A_PAR + $A_RH,0); //K3+K18+N33

            $B_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'B');
            $B_PAR   = $this->cuadrante($idCargo,'PAR', 'B');
            $B_RH    = $this->cuadrante($idCargo,'TH', 'B');
            $CB = round($B_SUPER + $B_PAR + $B_RH,0);

            $C_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'C');
            $C_PAR   = $this->cuadrante($idCargo,'PAR', 'C');
            $C_RH    = $this->cuadrante($idCargo,'TH', 'C');
            $CC = round($C_SUPER + $C_PAR + $C_RH,0);

            $D_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'D');
            $D_PAR   = $this->cuadrante($idCargo,'PAR', 'D');
            $D_RH    = $this->cuadrante($idCargo,'TH', 'D');
            $CD = round($D_SUPER + $D_PAR + $D_RH,0);



            // $CA  = ($CONS_CARGO * $CA)/$CONS_QUAD;
            // $CB  = ($CONS_CARGO * $CB)/$CONS_QUAD;
            // $CC  = ($CONS_CARGO * $CC)/$CONS_QUAD;
            // $CD  = ($CONS_CARGO * $CD)/$CONS_QUAD;


            $CA  = ($CONS_QUAD * $CA)/$CONS_CARGO;
            $CB  = ($CONS_QUAD * $CB)/$CONS_CARGO;
            $CC  = ($CONS_QUAD * $CC)/$CONS_CARGO;
            $CD  = ($CONS_QUAD * $CD)/$CONS_CARGO;

            //dd($CA);


            DB::table('cargos')
            ->where('id', $idCargo)
            ->update([  'res_cuadrantea' => $CA,
                        'res_cuadranteb' => $CB,
                        'res_cuadrantec' => $CC,
                        'res_cuadranted' => $CD
                    ]);

            $cargo = DB::table('cargos')
            ->join('listas', 'cargos.nivel_cargo', '=', 'listas.valor')
            ->select('cargos.*','listas.descripcion as nivel')
            ->where('cargos.id',$idCargo)
            ->where('listas.tipo','NIVEL_CARGO')
            ->first();

             Campana::create([
            'slug'              => 'Cr'.$dt->timestamp,
            'empresa_id'        => $cargo->empresa_id,
            'herramienta_id'    => 1,
            'descripcion'       => 'CARGO ' . strtoupper($cargo->nombre_cargo),
            'f_creación'        => Carbon::now(),
            'usuario_crea'      => Auth::user()->email,
            'estado'            => 'NUEVA',
            'tipo'              => 'PERSONALIZADA',
            'capacitacion'      => 0,
            'carreras'          => 0,
            'demo'              => 'NO',
            'b4l'               => 'SI',
            'cargo_id'          => $idCargo
             ]);

        }

        return view('b4l.cargo',
                [   'PT_NUCLEO_AZ' => $cargo->res_cuadrantea,
                    'PT_NUCLEO_VE' => $cargo->res_cuadranteb,
                    'PT_NUCLEO_RO' => $cargo->res_cuadrantec,
                    'PT_NUCLEO_AM' => $cargo->res_cuadranted,
                    'PO_NUCLEO_AZ' => round(($cargo->res_cuadrantea * 100/295),2),
                    'PO_NUCLEO_VE' => round(($cargo->res_cuadranteb * 100/295),2),
                    'PO_NUCLEO_RO' => round(($cargo->res_cuadrantec * 100/295),2),
                    'PO_NUCLEO_AM' => round(($cargo->res_cuadranted * 100/295),2),
                    'nombreCargo'  => $cargo->nombre_cargo,
                    'nivel'        => $cargo->nivel,
                    'departamento' => $departamento->nombre,
                    'resultados' => $resultados
                ]);

    }

    public function cuadranciasCargov2($idCargo, $resultados)
    {
        $cargo = DB::table('cargos')
            ->join('listas', 'cargos.nivel_cargo', '=', 'listas.valor')
            ->select('cargos.*','listas.descripcion as nivel')
            ->where('cargos.id',$idCargo)
            ->where('listas.tipo','NIVEL_CARGO')
            ->first();

        $departamento = DB::table('departamentos')
        ->select('nombre')
        ->where('id',$cargo->area_cargo)
        ->first();

        //Crear Campaña para definir QUAD de los postulantes al cargo
        if ($cargo->res_cuadrantea == 0 && $cargo->res_cuadranteb == 0 && $cargo->res_cuadrantec == 0 && $cargo->res_cuadranted == 0 )
        {
            $CONS_QUAD  = 295;
            $CONS_CARGO = 222;
            $dt = Carbon::now();
            $fecha = Carbon::now();






            $A_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'A');
            $A_PAR   = $this->cuadrante($idCargo,'PAR', 'A');
            $A_RH    = $this->cuadrante($idCargo,'TH', 'A');
            $CA = round($A_SUPER + $A_PAR + $A_RH,0); //K3+K18+N33

            $B_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'B');
            $B_PAR   = $this->cuadrante($idCargo,'PAR', 'B');
            $B_RH    = $this->cuadrante($idCargo,'TH', 'B');
            $CB = round($B_SUPER + $B_PAR + $B_RH,0);

            $C_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'C');
            $C_PAR   = $this->cuadrante($idCargo,'PAR', 'C');
            $C_RH    = $this->cuadrante($idCargo,'TH', 'C');
            $CC = round($C_SUPER + $C_PAR + $C_RH,0);

            $D_SUPER = $this->cuadrante($idCargo,'SUPERVISOR', 'D');
            $D_PAR   = $this->cuadrante($idCargo,'PAR', 'D');
            $D_RH    = $this->cuadrante($idCargo,'TH', 'D');
            $CD = round($D_SUPER + $D_PAR + $D_RH,0);

            $CA  = ($CONS_CARGO * $CA)/$CONS_QUAD;
            $CB  = ($CONS_CARGO * $CB)/$CONS_QUAD;
            $CC  = ($CONS_CARGO * $CC)/$CONS_QUAD;
            $CD  = ($CONS_CARGO * $CD)/$CONS_QUAD;


            DB::table('cargos')
            ->where('id', $idCargo)
            ->update([  'res_cuadrantea' => $CA,
                        'res_cuadranteb' => $CB,
                        'res_cuadrantec' => $CC,
                        'res_cuadranted' => $CD
                    ]);

            $cargo = DB::table('cargos')
            ->join('listas', 'cargos.nivel_cargo', '=', 'listas.valor')
            ->select('cargos.*','listas.descripcion as nivel')
            ->where('cargos.id',$idCargo)
            ->where('listas.tipo','NIVEL_CARGO')
            ->first();

             Campana::create([
            'slug'              => 'Cr'.$dt->timestamp,
            'empresa_id'        => $cargo->empresa_id,
            'herramienta_id'    => 1,
            'descripcion'       => 'CARGO ' . strtoupper($cargo->nombre_cargo),
            'f_creación'        => Carbon::now(),
            'usuario_crea'      => Auth::user()->email,
            'estado'            => 'NUEVA',
            'tipo'              => 'PERSONALIZADA',
            'capacitacion'      => 0,
            'carreras'          => 0,
            'demo'              => 'NO',
            'b4l'               => 'SI',
            'cargo_id'          => $idCargo
             ]);

        }

        return view('b4l.cargo',
                [   'PT_NUCLEO_AZ' => $cargo->res_cuadrantea,
                    'PT_NUCLEO_VE' => $cargo->res_cuadranteb,
                    'PT_NUCLEO_RO' => $cargo->res_cuadrantec,
                    'PT_NUCLEO_AM' => $cargo->res_cuadranted,
                    'PO_NUCLEO_AZ' => round(($cargo->res_cuadrantea * 100/295),2),
                    'PO_NUCLEO_VE' => round(($cargo->res_cuadranteb * 100/295),2),
                    'PO_NUCLEO_RO' => round(($cargo->res_cuadrantec * 100/295),2),
                    'PO_NUCLEO_AM' => round(($cargo->res_cuadranted * 100/295),2),
                    'nombreCargo'  => $cargo->nombre_cargo,
                    'nivel'        => $cargo->nivel,
                    'departamento' => $departamento->nombre,
                    'resultados' => $resultados
                ]);

    }

    public function convertirAdministrador_a_Usuario($idAdministrador, $idEmpresa)
    {
        //TODO AGREGAR SUPERADMINISTRADORES
        $Persona = DB::table('personas')
            ->select('personas.*')
            ->where('id',$idAdministrador)
            ->first();

        // $Persona = [];
        // $cntUsuario = DB::table('users')->where('id','=',$idAdministrador)->count();
        // $cntPersona = DB::table('personas')->where('id','=',$idAdministrador)->count();

        // if ($cntUsuario == 0)
        // {
        //     $evaluador = DB::table('users')
        //             ->select('users.*')
        //             ->where('id',$idAdministrador)
        //             ->first();

        //     if ($cntPersona == 0)
        //     {

        //     }

        //     $Persona = Persona::create([
        //         'identificacion'        => $evaluador->identificacion,
        //         'slug'                  => Str::random(4).$dt->timestamp,
        //         'id_empresa'            => $idEmpresa,
        //         'nombre'                => '',
        //         'apellido'              => $evaluador->name,
        //         'sexo'                  => $evaluador->genero,
        //         'email'                 => $evaluador->email,
        //         'password'              => $evaluador->password,
        //         'estado'                => 'ACTIVO',
        //         'acceso_capacitacion'   => 0
        //     ]);
        // }
        // else
        // {
        //     $Persona = DB::table('personas')
        //     ->select('personas.*')
        //     ->where('id',$idAdministrador)
        //     ->first();
        // }



        return $Persona;

    }

    public function crearEvaluacionEnviarEmail($idEvaluador,$idCargo,$tipoEvaluador,$cargoNombre)
    {
        $dt = Carbon::now();
        $passTmp = $this->generarClave();

        $Persona = DB::table('personas')
            ->select('personas.*')
            ->where('id',$idEvaluador)
            ->first();

        $actualizacion = DB::table('personas')
            ->where('id', $Persona->id)
            ->update(['password'            => Hash::make($passTmp),
                      'pass'                => $passTmp,
                      'f_cambio_password'   => Carbon::now()]);

        EvaluacionB4L::create([
            'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
            'cargo_id'          => $idCargo,
            'persona_id'        => $Persona->id,
            'herramienta_id'    => 5,
            'estado'            => 'PENDIENTE',
            'ruta'              => '/',
            'evaluador'         => $tipoEvaluador
            ]);

        $details = [
            'nombre'    => $Persona->nombre,
            'password'  => $passTmp,
            'email'     => $Persona->email,
            'cargo'     => $cargoNombre
        ];

        \Mail::to($Persona->email)->send(new \App\Mail\BFLNotificacion($details));
    }


}
