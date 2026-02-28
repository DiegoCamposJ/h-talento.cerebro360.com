<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use App\Traits\PorcentajeCargoTrait;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;


trait EvaluacionTrait
{
    use EmpateEvaluacionTrait;
    use CarreraEvaluacionTrait;
    use PorcentajeCargoTrait;

    public function validarBatch($idCampana)
    {
        $personas = DB::table('personas_cargas')
        ->where('id_campana','=',$idCampana)
        ->get();

        foreach($personas as $persona)
            {
                $mensajeError = "";
                $cnt = 0;
                //------------VALIDAR IDENTIFICACION ---------------------------
                $cntIdentificacion = DB::table('personas')
                ->where('identificacion', $persona->identificacion)
                ->count();

                if ($cntIdentificacion > 0)
                {
                    $cnt++;
                    $mensajeError = "Identificación ya existe -";
                }

                //------------VALIDAR EMAIL ---------------------------
                //PARTE 1-----------
                $validator = Validator::make(['email' => $persona->email], [
                    'email' => 'required|email',
                ]);

                if ($validator->fails()) {
                    $cnt++;
                    $mensajeError = $mensajeError . "Email no tiene el formato correcto -";
                }

                //PARTE 2-----------
                $cntEmail = DB::table('personas')
                ->where('email', $persona->email)
                ->count();

                if ($cntEmail > 0)
                {
                    $cnt++;
                    $mensajeError = $mensajeError . "Email ya existe -";
                }


                //------------VALIDAR GENERO ---------------------------
                if ($persona->sexo != 'M' && $persona->sexo != 'F')
                {
                    $cnt++;
                    $mensajeError = $mensajeError . "Genero no especificado";
                }


                if ($cnt == 0)
                {
                    DB::table('personas_cargas')
                    ->where('id', $persona->id)
                    ->update([
                      'estado' => 'OK']);
                }
                else
                {
                    DB::table('personas_cargas')
                    ->where('id', $persona->id)
                    ->update(['observacion' => $mensajeError,
                      'estado' => 'ERROR']);

                }
            }
    }


    public function preguntaC($codPregunta,$id,$evaluacion)
    {

        $pregunta = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','PREGUNTA')
        ->where('color',$codPregunta)
        ->first();

        $valorPregunta=0;

        if($evaluacion == "NORMAL")
        {
            switch ($pregunta->pareja) {

                case 1:
                    $valorPregunta = -3;
                    break;
                case 2:
                    $valorPregunta=-2;
                    break;
                case 3:
                    $valorPregunta=1;
                    break;
                case 4:
                    $valorPregunta=2;
                    break;
                case 5:
                    $valorPregunta=3;
                    break;
            }

        }
        else
        {

            switch ($pregunta->pareja) {
                case 1:
                    $valorPregunta=3;
                    break;
                case 2:
                    $valorPregunta=2;
                    break;
                case 3:
                    $valorPregunta=1;
                    break;
                case 4:
                    $valorPregunta=-2;
                    break;
                case 5:
                    $valorPregunta=-3;
                    break;
            }
        }

        return $valorPregunta;
    }


    public function variablesNucleoQUAD($id)
    {
        $CONS_QUAD = 295;

        //dd($CONS_QUAD);

        //------------------NUCLEO--------------------------------------
        //AZUL
        $azN1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','LABORAL')
        ->whereIn('color',['C22','C28','G24','G29'])
        ->sum('valor');

        $azN2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','DESCRIPTOR')
        ->whereIn('color',['C41','C48','G43','G46','G48'])
        ->sum('valor');

        $azN3 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('tipo',['ESCRITURA','ESCRITURA2'])
        ->whereIn('color',['E10','I10'])
        ->sum('valor');

        $azN4 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','AFICION')
        ->whereIn('color',['C64','C69','C70','G64','G67'])
        ->sum('valor');

        $azConsolidadoNucleo = $azN1 + $azN2 + $azN3 + $azN4;

        //VERDE
        $veN1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','LABORAL')
        ->whereIn('color',['C23','C29','G22','G27'])
        ->sum('valor');

        $veN2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','DESCRIPTOR')
        ->whereIn('color',['C44','C47','C49','G47'])
        ->sum('valor');

        $veN3 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('tipo',['ESCRITURA','ESCRITURA2'])
        ->whereIn('color',['E14','I14'])
        ->sum('valor');

        $veN4 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','AFICION')
        ->whereIn('color',['C62','C65','G63','G65','G71'])
        ->sum('valor');

        $veConsolidadoNucleo = $veN1 + $veN2 + $veN3 + $veN4;


        //ROJO
        $roN1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','LABORAL')
        ->whereIn('color',['C25','C27','G23','G26'])
        ->sum('valor');

        $roN2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','DESCRIPTOR')
        ->whereIn('color',['C43','C46','G41','G45'])
        ->sum('valor');

        $roN3 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('tipo',['ESCRITURA','ESCRITURA2'])
        ->whereIn('color',['E14','I14'])
        ->sum('valor');

        $roN4 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','AFICION')
        ->whereIn('color',['C63','C66','C67','C71','G68'])
        ->sum('valor');

        $roConsolidadoNucleo = $roN1 + $roN2 + $roN3 + $roN4;

        //AMARILLO
        $amN1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','LABORAL')
        ->whereIn('color',['C24','C26','G25','G28'])
        ->sum('valor');

        $amN2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','DESCRIPTOR')
        ->whereIn('color',['C42','C45','G42','G44'])
        ->sum('valor');

        $amN3 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('tipo',['ESCRITURA','ESCRITURA2'])
        ->whereIn('color',['E10','I10'])
        ->sum('valor');

        $amN4 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','AFICION')
        ->whereIn('color',['C61','G61','G62','G66','G70'])
        ->sum('valor');

        $amConsolidadoNucleo = $amN1 + $amN2 + $amN3 + $amN4;

        $sumaConsolidadoNucleo = ($azConsolidadoNucleo + $veConsolidadoNucleo + $roConsolidadoNucleo + $amConsolidadoNucleo);
        //dd($sumaConsolidadoNucleo);


        $v1 = round(((($azConsolidadoNucleo * $CONS_QUAD) / $sumaConsolidadoNucleo)),0);
        $v2 = round(((($veConsolidadoNucleo * $CONS_QUAD) / $sumaConsolidadoNucleo)),0);
        $v3 = round(((($roConsolidadoNucleo * $CONS_QUAD) / $sumaConsolidadoNucleo)),0);
        $v4 = round(((($amConsolidadoNucleo * $CONS_QUAD) / $sumaConsolidadoNucleo)),0);

        $sumaValores = $v1 + $v2 + $v3 + $v4;
        //dd($v1 , $v2 , $v3 , $v4);

        if ($sumaValores < $CONS_QUAD )
        {
            $difValores = $CONS_QUAD - $sumaValores;

            $maxValor   = max( abs($v1), abs($v2), abs($v3), abs($v4));
            $ajuste = false;
            //dd($maxValor);

            if (abs($v1) == abs($maxValor) && $ajuste == false)
            {
                $v1 = $v1 + $difValores;
                $ajuste = true;

            }

            if (abs($v2) == abs($maxValor) && $ajuste == false)
            {
                $v2 = $v2 + $difValores;
                $ajuste = true;

            }

            if (abs($v3) == abs($maxValor) && $ajuste == false)
            {
                $v3 = $v3 + $difValores;
                $ajuste = true;

            }

            if (abs($v4) == abs($maxValor) && $ajuste == false)
            {
                $v4 = $v4 + $difValores;
                $ajuste = true;
            }
        }



        DB::table('evaluaciones')
            ->where('id', $id)
            ->update([  'v1' => $v1,
                        'v2' => $v2,
                        'v3' => $v3,
                        'v4' => $v4
                    ]);


    }

    public function variablesCircustancialQUAD($id)
    {
        //----------------------PARTE 1

        //AZUL
        $azCP1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['C12','C14','C16','E22','E30','E32','K14','I22','I24','K26','K30','I32'])
        ->sum('valor');

        $azCP1 = $azCP1 * 2;

        $azCP2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['E12','E14','E16','C22','C30','C32','I14','K22','K24','I26','I30','K32'])
        ->sum('valor');

        $azCP2 = $azCP2 * -2;


        $azCIRCUN1 = $azCP1 + $azCP2;


        //VERDE
        $veCP1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['C10','E16','C18','E24','C28','K10','I16','K18','I26','I28','I30','K32'])
        ->sum('valor');

        $veCP1 = $veCP1 * 2;

        $veCP2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['E10','C16','E18','C24','E28','I10','K16','I18','K26','K28','K30','I32'])
        ->sum('valor');

        $veCP2 = $veCP2 * -2;

        $veCIRCUN1 =  $veCP1 + $veCP2;



        //ROJO
        $roCP1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['E10','E14','E20','C22','C24','C26','C32','K12','K16','I18','K20','K24'])
        ->sum('valor');

        $roCP1 = $roCP1 * 2;

        $roCP2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['C10','C14','C20','E22','E24','E26','E32','I12','I16','K18','I20','I24'])
        ->sum('valor');

        $roCP2 = $roCP2 * -2;

        $roCIRCUN1 =  $roCP1 + $roCP2;


        //AMARILLO
        $amCP1 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['E12','E18','C20','E26','E28','C30','I10','I12','I14','I20','K22','K28'])
        ->sum('valor');

        $amCP1 = $amCP1 * 2;

        $amCP2 = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->where('tipo','=','ATRIBUTO')
        ->whereIn('color',['C12','C18','E20','C26','C28','E30','K10','K12','K14','K20','I22','I28'])
        ->sum('valor');

        $amCP2 = $amCP2 * -2;
        $amCIRCUN1 =  $amCP1 + $amCP2;

        //----------------------PARTE 2

        //AZUL
        $azCIRP1 = $this->preguntaC("PRE_1",$id,"NORMAL");
        $azCIRP2 = $this->preguntaC("PRE_2",$id,"NORMAL");
        $azCIRP3 = $this->preguntaC("PRE_3",$id,"INV");
        $azCIRP4 = $this->preguntaC("PRE_5",$id,"NORMAL");
        $azCIRP5 = $this->preguntaC("PRE_6",$id,"NORMAL");
        $azCIRP6 = $this->preguntaC("PRE_11",$id,"INV");
        $azCIRP7 = $this->preguntaC("PRE_16",$id,"INV");
        $azCIRP8 = $this->preguntaC("PRE_17",$id,"NORMAL");
        $azCIRP9 = $this->preguntaC("PRE_18",$id,"NORMAL");
        $azCIRP10 = $this->preguntaC("PRE_19",$id,"NORMAL");

        $azCIRPT =  ($azCIRP1+ $azCIRP2+ $azCIRP3+ $azCIRP4+ $azCIRP5+ $azCIRP6 + $azCIRP7 +$azCIRP8+ $azCIRP9 + $azCIRP10 );

        //VERDE
        $veCIRP1 = $this->preguntaC("PRE_1",$id,"INV");
        $veCIRP2 = $this->preguntaC("PRE_7",$id,"NORMAL");
        $veCIRP3 = $this->preguntaC("PRE_8",$id,"NORMAL");
        $veCIRP4 = $this->preguntaC("PRE_10",$id,"NORMAL");
        $veCIRP5 = $this->preguntaC("PRE_13",$id,"INV");
        $veCIRP6 = $this->preguntaC("PRE_14",$id,"NORMAL");
        $veCIRP7 = $this->preguntaC("PRE_15",$id,"INV");
        $veCIRP8 = $this->preguntaC("PRE_16",$id,"NORMAL");
        $veCIRP9 = $this->preguntaC("PRE_17",$id,"INV");
        $veCIRP10 = $this->preguntaC("PRE_20",$id,"INV");

        $veCIRPT =  ($veCIRP1+ $veCIRP2+ $veCIRP3+ $veCIRP4+ $veCIRP5+ $veCIRP6 + $veCIRP7 +$veCIRP8+ $veCIRP9 + $veCIRP10 );

        //ROJO
        $roCIRP1 = $this->preguntaC("PRE_3",$id,"NORMAL");
        $roCIRP2 = $this->preguntaC("PRE_4",$id,"NORMAL");
        $roCIRP3 = $this->preguntaC("PRE_6",$id,"INV");
        $roCIRP4 = $this->preguntaC("PRE_8",$id,"INV");
        $roCIRP5 = $this->preguntaC("PRE_9",$id,"NORMAL");
        $roCIRP6 = $this->preguntaC("PRE_12",$id,"INV");
        $roCIRP7 = $this->preguntaC("PRE_14",$id,"INV");
        $roCIRP8 = $this->preguntaC("PRE_18",$id,"INV");
        $roCIRP9 = $this->preguntaC("PRE_19",$id,"INV");
        $roCIRP10 = $this->preguntaC("PRE_20",$id,"NORMAL");

        $roCIRPT =  ($roCIRP1+ $roCIRP2+ $roCIRP3+ $roCIRP4+ $roCIRP5+ $roCIRP6 + $roCIRP7 +$roCIRP8+ $roCIRP9 + $roCIRP10 );

        //AMARILLO
        $amCIRP1 = $this->preguntaC("PRE_2",$id,"INV");
        $amCIRP2 = $this->preguntaC("PRE_4",$id,"INV");
        $amCIRP3 = $this->preguntaC("PRE_5",$id,"INV");
        $amCIRP4 = $this->preguntaC("PRE_7",$id,"INV");
        $amCIRP5 = $this->preguntaC("PRE_9",$id,"INV");
        $amCIRP6 = $this->preguntaC("PRE_10",$id,"INV");
        $amCIRP7 = $this->preguntaC("PRE_11",$id,"NORMAL");
        $amCIRP8 = $this->preguntaC("PRE_12",$id,"NORMAL");
        $amCIRP9 = $this->preguntaC("PRE_13",$id,"NORMAL");
        $amCIRP10 = $this->preguntaC("PRE_15",$id,"NORMAL");

        $amCIRPT =  ($amCIRP1+ $amCIRP2+ $amCIRP3+ $amCIRP4+ $amCIRP5+ $amCIRP6 + $amCIRP7 +$amCIRP8+ $amCIRP9 + $amCIRP10 );

        $evaluacion = DB::table('evaluaciones')
            ->select('evaluaciones.*')
            ->where('id',$id)
            ->first();


        $v5 = $evaluacion->v1 + $azCIRCUN1 + $azCIRPT;
        $v6 = $evaluacion->v2 + $veCIRCUN1 + $veCIRPT;
        $v7 = $evaluacion->v3 + $roCIRCUN1 + $roCIRPT;
        $v8 = $evaluacion->v4 + $amCIRCUN1 + $amCIRPT;

        DB::table('evaluaciones')
        ->where('id', $id)
        ->update([  'v5' => $v5,
                    'v6' => $v6,
                    'v7' => $v7,
                    'v8' => $v8
                ]);


    }

}
