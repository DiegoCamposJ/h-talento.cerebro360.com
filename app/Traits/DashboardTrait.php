<?php
namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateDashTrait;
use Illuminate\Support\Str;
use Auth;



trait DashboardTrait
{

    use EmpateDashTrait;


    public function textoDesplazamiento($color,$tipo)
    {
        $texto='';
        $imagen='';
        //CRECIMIENTO
        //DECRECIMIENTO
        switch ($color)
            {
                case 'AZUL':
                    if($tipo == 'CRECIMIENTO')
                    {
                        $imagen="asset('img/dash/azul_a.png')";
                        $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia AZUL, lo que podría manifestar un enfoque de uso excesivo de la razón, cierta hostilidad en el lenguaje y la priorización del resultado  sobre los enfoques de los otros cuadrantes.';
                    }
                    else
                    {
                        $imagen="asset('img/dash/azul_d.png')";
                        $texto='En la gráfica podemos mirar una reducción colectiva de la cuadrancia AZUL, lo que podría manifestar una pérdida de objetividad en la toma de decisiones.';
                    }
                    break;

                case 'VERDE':
                    if($tipo == 'CRECIMIENTO')
                    {
                        $imagen="asset('img/dash/verde_a.png')";
                        $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia VERDE, lo que podría manifestar un enfoque de uso excesivo del proceso, cierta reprensión ante el error y la priorización del cumplimiento sobre los enfoques de los otros cuadrantes.
                        ';
                    }
                    else
                    {
                        $imagen="asset('img/dash/verde_d.png')";
                        $texto='En la gráfica podemos mirar una reducción colectiva de la cuadrancia VERDE, lo que podría manifestar una pérdida del rastro de los procesos en la toma de decisiones.';
                    }
                    break;

                case 'ROJO':
                    if($tipo == 'CRECIMIENTO')
                    {
                        $imagen="asset('img/dash/rojo_a.png')";
                        $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia ROJO, lo que podría manifestar un enfoque de uso excesivo de la empatía, hasta llegar a la complicidad y la priorización del sentir del equipo y el reconocimiento social sobre los enfoques de los otros cuadrantes.';
                    }
                    else
                    {
                        $imagen="asset('img/dash/rojo_d.png')";
                        $texto='En la gráfica podemos mirar una reducción colectiva de la cuadrancia ROJA, lo que podría manifestar una pérdida de empatía en la toma de decisiones.';
                    }
                    break;

                case 'AMARILLO':
                    if($tipo == 'CRECIMIENTO')
                    {
                        $imagen="asset('img/dash/amarillo_a.png')";
                        $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia AMARILLA, lo que podría manifestar un enfoque de uso excesivo de la creatividad lo que puede llevar a la informalidad, importante nivel de dispersión y la manifestación del caos que desconfigura el aporte de los otros cuadrantes.';
                    }
                    else
                    {
                        $imagen="amarillo_d";
                        $texto='En la gráfica podemos mirar una reducción colectiva de la cuadrancia AMARILLA, lo que podría manifestar una pérdida de recursividad y amplitud de pensamiento en la toma de decisiones.';
                    }
                    break;

            }

            $a_desplazamiento = [$texto,$imagen];

        return $a_desplazamiento;
    }

    public function textoPuntajeNucleo($color)
    {
        $texto='';
        switch ($color)
            {
                case 'AZUL':
                    $texto='En la gráfica podemos mirar un equipo de dominancia mayoritaria AZUL, esto quiere decir que la impronta colectiva se basa en el uso de la lógica, la orientación al logro y el ejercicio de la resolución como aspecto clave y rasgo predominante.';
                    break;

                case 'VERDE':
                    $texto='En la gráfica podemos mirar un equipo de dominancia mayoritaria VERDE, esto quiere decir que la impronta colectiva se basa en el uso del proceso, la orientación al cumplimiento y el ejercicio de la revisión de detalles y mitigación de riesgos como aspecto clave y rasgo predominante.';
                    break;

                case 'ROJO':
                    $texto='En la gráfica podemos mirar un equipo de dominancia mayoritaria ROJA, esto quiere decir que la impronta colectiva se basa en el uso de la empatía, la orientación hacia la comunicación y y el impulso emotivo y el ejercicio del consenso y el sentido de equipo como aspecto clave y rasgo predominante.';
                    break;

                case 'AMARILLO':
                    $texto='En la gráfica podemos mirar un equipo de dominancia mayoritaria AMARILLO, esto quiere decir que la impronta colectiva se basa en el uso de la creatividad, la orientación a la innovación y el ejercicio del pensamiento estratégico y disruptivo como aspecto clave y rasgo predominante.';
                    break;

            }

        return $texto;
    }

    public function textoPuntajeCircustancial($color)
    {
        $texto='';
        switch ($color)
            {
                case 'AZUL':
                    $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia de color AZUL, lo que podría manifestar un enfoque de uso excesivo de la razón, cierta hostilidad en el lenguaje y la priorización del resultado  sobre los enfoques de los otros cuadrantes.';
                    break;

                case 'VERDE':
                    $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia de color VERDE, lo que podría manifestar un enfoque de uso excesivo del proceso, cierta reprensión ante el error y la priorización del cumplimiento sobre los enfoques de los otros cuadrantes.';
                    break;

                case 'ROJO':
                    $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia de color ROJO, lo que podría manifestar un enfoque de uso excesivo de la empatía, hasta llegar a la complicidad y la priorización del sentir del equipo y el reconocimiento social sobre los enfoques de los otros cuadrantes.';
                    break;

                case 'AMARILLO':
                    $texto='En la gráfica podemos mirar un desplazamiento colectivo hacia la cuadrancia de color AMARILLA, lo que podría manifestar un enfoque de uso excesivo de la creatividad lo que puede llevar a la informalidad, importante nivel de dispersión y la manifestación del caos que desconfigura el aporte de los otros cuadrantes.';
                    break;

            }

        return $texto;
    }

    public function distribucion($cntAZc, $cntVEc, $cntROc, $cntAMc)
    {
        $conteos = [$cntAZc, $cntVEc, $cntROc, $cntAMc];
        $arr_colores = ['AZUL', 'VERDE', 'ROJO', 'AMARILLO'];
        $valMaximo = max($conteos);
        $numConteo = 0;
        $colores = [];


        for ($i = 0; $i < 4; $i++)
        {
           if($conteos[$i] == $valMaximo)
           {
            $numConteo++;
            $colores[] = $arr_colores[$i];
           }

        }

        if ($numConteo == 1)
        {
            $texto = 'Podemos ver una preponderancia de cuadrancia en el color ' . $colores[0];
        }

        if ($numConteo == 2)
        {
            $texto = 'Podemos ver una distribución de preponderancias entre los colores ' . $colores[0] .' - ' .$colores[1];
        }

        if ($numConteo == 3)
        {
            $texto = 'Podemos ver una distribución de preponderancias entre los colores ' . $colores[0] .' - ' .$colores[1] .' - ' .$colores[2];
        }

        if ($numConteo == 4)
        {
            $texto = 'Podemos ver una distribución de preponderancias entre los colores ' . $colores[0] .' - ' .$colores[1] .' - ' .$colores[2] .' - ' .$colores[3];
        }



        return $texto;
    }

    public function reporteDash($sexo,$edadInicio,$edadFin,$slugDash)
    {
        $a_nucleoColores = ['AZUL', 'VERDE', 'ROJO', 'AMARILLO'];
        $sexoAux = '';
        $edadAux = '';
        //dd($edadInicio,$edadFin);

        if ($edadInicio == 1 && $edadFin == 200)
            $edadAux = 'todos';
        else
            {
                if ($edadInicio == 60 && $edadFin == 200)
                    $edadAux = '> 60';
                else
                    $edadAux = (string)$edadInicio . ' a ' . (string)$edadFin;
            }


        if ($sexo == 'todos')
        {
            $participantes = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->join('personas', 'dashboard_quad.persona_id', '=', 'personas.id')
            ->where('dashboards.slug','=',$slugDash)
            ->whereBetween('dashboard_quad.edad', [$edadInicio, $edadFin])
            ->select('dashboard_quad.*', 'dashboards.descripcion','dashboards.detalle','personas.nombre','personas.apellido')
            ->get();
            $sexoAux = $sexo;
        }
        else
        {
            if ($sexo == 'M')
                $sexoAux='Masculino';
            else
                {$sexoAux = 'Femenino';}

            $participantes = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->join('personas', 'dashboard_quad.persona_id', '=', 'personas.id')
            ->where('dashboards.slug','=',$slugDash)
            ->where('dashboard_quad.sexo','=',$sexo)
            ->whereBetween('dashboard_quad.edad', [$edadInicio, $edadFin])
            ->select('dashboard_quad.*', 'dashboards.descripcion','dashboards.detalle','personas.nombre','personas.apellido')
            ->get();
        }

        $nparticipantes = sizeof($participantes);

        //dd($nparticipantes);
        if ($nparticipantes > 0)
        {
            //PROMEDIOS NUCLEO
            $sum_qn = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v1');
            $sum_un = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v2');
            $sum_an = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v3');
            $sum_dn = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v4');

            $pro_qn = round(($sum_qn / $nparticipantes),0);
            $pro_un = round(($sum_un / $nparticipantes),0);
            $pro_an = round(($sum_an / $nparticipantes),0);
            $pro_dn = round(($sum_dn / $nparticipantes),0);

            //-----------ELIMINO EMPATE Y TEXTO DEL PROMEDIO DE LOS PUNTAJES DEL NUCLEO--------
            $a_nucleoPromedios = $this->Empate($pro_qn,$pro_un,$pro_an,$pro_dn);
            //$a_nucleoPromedios = $this->Empate(90,99,198,93);

            $maxNucleoT = max($a_nucleoPromedios);
            $ColorNucleoT='';

            for ($i = 0; $i < 4; $i++) {
                if($maxNucleoT == $a_nucleoPromedios[$i])
                {
                    $ColorNucleoT=$a_nucleoColores[$i];

                }
            }
            $txtPuntaje = $this->textoPuntajeNucleo($ColorNucleoT);
            //-------------------------------------------------------------------------------

            //dd($txtPuntaje);

            //PROMEDIOS CIRCUSTANCIAL
            $sum_qc = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v5');
            $sum_uc = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v6');
            $sum_ac = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v7');
            $sum_dc = DB::table('dashboard_quad')
            ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            ->where('dashboards.slug','=',$slugDash)
            ->sum('v8');


            $pro_qc = round(($sum_qc / $nparticipantes),0);
            $pro_uc = round(($sum_uc / $nparticipantes),0);
            $pro_ac = round(($sum_ac / $nparticipantes),0);
            $pro_dc = round(($sum_dc / $nparticipantes),0);

            //-----------ELIMINO EMPATE Y TEXTO DEL PROMEDIO DE LOS PUNTAJES DEL CIRCUSTANCIAL--------
            $a_nucleoPromediosCir = $this->Empate($pro_qc,$pro_uc,$pro_ac,$pro_dc);
            //$a_nucleoColores = ['AZUL', 'VERDE', 'ROJO', 'AMARILLO'];


            $maxNucleoT_Cir = max($a_nucleoPromediosCir);
            $ColorCicustancialT='';

            for ($i = 0; $i < 4; $i++) {
                if($maxNucleoT_Cir == $a_nucleoPromediosCir[$i])
                {
                    $ColorCicustancialT=$a_nucleoColores[$i];
                }
            }
            $txtPuntajeC = $this->textoPuntajeCircustancial($ColorCicustancialT);
            //-------------------------------------------------------------------------------

            //CONTEO NUCLEO
            $cntAZn = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorn','=','AZ')
                ->count();
            $cntVEn = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorn','=','VE')
                ->count();
            $cntROn = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorn','=','RO')
                ->count();
            $cntAMn = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorn','=','AM')
                ->count();

            //CONTEO CIRCUSTANCIAL
            $cntAZc = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorc','=','AZ')
                ->count();
            $cntVEc = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorc','=','VE')
                ->count();
            $cntROc = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorc','=','RO')
                ->count();
            $cntAMc = DB::table('dashboard_quad')
                ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
                ->where('dashboards.slug','=',$slugDash)
                ->where('dashboard_quad.colorc','=','AM')
                ->count();


            //-----ANALISIS DEL COLOR DEL EQUIPO, PARA NUCLEO Y CIRCUSTANCIAL
            //NUCLEO
            $a_codValorN = [$cntAZn, $cntVEn, $cntROn, $cntAMn];
            $a_codKeyN = ['AZUL', 'VERDE', 'ROJO', 'AMARILLO'];
            $a_codClassN = ['bg-primary-300', 'bg-warning-400', 'bg-success-200', 'bg-info-200'];


            $FL1N = max($a_codValorN);
            $FCOLORN='';
            $CLASEN='';

            for ($i = 0; $i < 4; $i++) {
                if($FL1N == $a_codValorN[$i])
                {
                    $FCOLORN=$a_codKeyN[$i];
                    //
                    $CLASEN=$a_codClassN[$i];
                }
            }
            //CIRCUSTANCIAL
            $a_codValorC = [$cntAZc, $cntVEc, $cntROc, $cntAMc];
            $a_codKeyC = ['AZUL', 'VERDE', 'ROJO', 'AMARILLO'];
            $a_codClassC = ['bg-primary-300', 'bg-warning-400', 'bg-success-200', 'bg-info-200'];

            $FL1C = max($a_codValorN);
            $FCOLORC='';
            $CLASEC='';

            for ($i = 0; $i < 4; $i++) {
                if($FL1C == $a_codValorN[$i])
                {
                    $FCOLORC=$a_codKeyC[$i];
                    $CLASEC=$a_codClassC[$i];
                }
            }
            //------------------------------------------------



            // $equipos = DB::table('dashboard_quad')
            //     ->join('dashboards', 'dashboard_quad.dashboard_id', '=', 'dashboards.id')
            //     ->join('personas', 'dashboard_quad.persona_id', '=', 'personas.id')
            //     ->where('dashboards.slug','=',$slugDash)
            //     ->select('personas.nombre','personas.apellido')
            //     ->get();

                //-------------porcentajes nucleo y circustancial
                $PorColorN = 0.0;
                switch ($FCOLORN)
                {
                    case "AZUL":
                        $PorColorN = round(( $cntAZn * 100)/$nparticipantes ,0);
                            break;
                    case "VERDE":
                        $PorColorN = round(( $cntVEn * 100)/$nparticipantes ,0);
                            break;
                    case "ROJO":
                        $PorColorN = round(( $cntROn * 100)/$nparticipantes ,0);
                            break;
                    case "AMARILLO":
                        $PorColorN = round(( $cntAMn * 100)/$nparticipantes ,0);
                            break;

                }

                //-------------porcentajes nucleo y circustancial
                $PorColorC = 0.0;
                switch ($FCOLORC)
                {
                    case "AZUL":
                        $PorColorC = round(( $cntAZc * 100)/$nparticipantes ,0);
                            break;
                    case "VERDE":
                        $PorColorC = round(( $cntVEc * 100)/$nparticipantes ,0);
                            break;
                    case "ROJO":
                        $PorColorC = round(( $cntROc * 100)/$nparticipantes ,0);
                            break;
                    case "AMARILLO":
                        $PorColorC = round(( $cntAMc * 100)/$nparticipantes ,0);
                            break;

                }

                $PorAZ = round(( $cntAZn * 100)/$nparticipantes ,0);
                $PorVE = round(( $cntVEn * 100)/$nparticipantes ,0);
                $PorRO = round(( $cntROn * 100)/$nparticipantes ,0);
                $PorAM = round(( $cntAMn * 100)/$nparticipantes ,0);

                $PorAZc = round(( $cntAZc * 100)/$nparticipantes ,0);
                $PorVEc = round(( $cntVEc * 100)/$nparticipantes ,0);
                $PorROc = round(( $cntROc * 100)/$nparticipantes ,0);
                $PorAMc = round(( $cntAMc * 100)/$nparticipantes ,0);



            //------TEXTO DISTRIBUCION CEREBRAL --------------------------
            $txtDistribucion = $this->distribucion($cntAZn, $cntVEn,  $cntROn, $cntAMn);


            //--------ANALISIS DESPLAZAMIENTO----------------------------

            $tipoCrecimiento = '';

                $difAZ = ($pro_qc - $pro_qn );
                $difVE = ($pro_uc - $pro_un );
                $difRO = ($pro_ac - $pro_an );
                $difAM = ($pro_dc - $pro_dn );

            $a_difCrecimiento = [abs($difAZ), abs($difVE), abs($difRO), abs($difAM)];

            $maxDiferencia = max($a_difCrecimiento);
            $colorCrecimiento='';


            for ($i = 0; $i < 4; $i++)
            {
                if($maxDiferencia == $a_difCrecimiento[$i])
                {
                    $colorCrecimiento = $a_nucleoColores[$i];

                }
            }

            switch ($colorCrecimiento)
                {
                    case 'AZUL':
                        if ($difAZ >= 0)
                            {$tipoCrecimiento = 'CRECIMIENTO';}
                        else
                            {$tipoCrecimiento = 'DECRECIMIENTO';}
                        break;

                    case 'VERDE':
                        if ($difVE >= 0)
                            {$tipoCrecimiento = 'CRECIMIENTO';}
                        else
                            {$tipoCrecimiento = 'DECRECIMIENTO';}
                        break;

                    case 'ROJO':
                        if ($difRO >= 0)
                            {$tipoCrecimiento = 'CRECIMIENTO';}
                        else
                            {$tipoCrecimiento = 'DECRECIMIENTO';}
                        break;

                    case 'AMARILLO':
                        if ($difAM >= 0)
                            {$tipoCrecimiento = 'CRECIMIENTO';}
                        else
                            {$tipoCrecimiento = 'DECRECIMIENTO';}
                        break;

                }

            $a_desplazamiento = $this->textoDesplazamiento($colorCrecimiento,$tipoCrecimiento);

            //dd($a_desplazamiento);


            return view('dash.1grupo',['participantes' => $participantes,
                                            'pro_qn' => $pro_qn,
                                            'pro_un' => $pro_un,
                                            'pro_an' => $pro_an,
                                            'pro_dn' => $pro_dn,

                                            'pro_qc' => $pro_qc,
                                            'pro_uc' => $pro_uc,
                                            'pro_ac' => $pro_ac,
                                            'pro_dc' => $pro_dc,

                                            'cntAZn' => $cntAZn,
                                            'cntVEn' => $cntVEn,
                                            'cntROn' => $cntROn,
                                            'cntAMn' => $cntAMn,

                                            'cntAZc' => $cntAZc,
                                            'cntVEc' => $cntVEc,
                                            'cntROc' => $cntROc,
                                            'cntAMc' => $cntAMc,

                                            'FCOLORN' => $FCOLORN,
                                            'CLASEN' => $CLASEN,

                                            'FCOLORC' => $FCOLORC,
                                            'CLASEC' => $CLASEC,

                                            //'equipos' => $equipos,

                                            'PorColorN' => $PorColorN,
                                            'PorColorC' => $PorColorC,

                                            'PorAZ' => $PorAZ,
                                            'PorVE' => $PorVE,
                                            'PorRO' => $PorRO,
                                            'PorAM' => $PorAM,

                                            'PorAZc' => $PorAZc,
                                            'PorVEc' => $PorVEc,
                                            'PorROc' => $PorROc,
                                            'PorAMc' => $PorAMc,

                                            'txtDistribucion' => $txtDistribucion,
                                            'txtPuntaje' => $txtPuntaje,
                                            'txtPuntajeC' => $txtPuntajeC,

                                            'colorCrecimiento' => $colorCrecimiento,
                                            'tipoCrecimiento' => $tipoCrecimiento,
                                            'txtDesplazamiento' =>$a_desplazamiento[0],
                                            'txtImgDesplazamiento' =>$a_desplazamiento[1],
                                            'slugDash' => $slugDash,
                                            'sexo' => $sexo,
                                            'sexoAux' => $sexoAux,
                                            'edad' => $edadAux,
                                            'edadInicio' => $edadInicio,
                                            'edadFin' => $edadFin






                                    ]);

        }
        else
        {
            return view('dash.nodata');
        }
    }




}
