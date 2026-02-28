<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use App\Traits\PorcentajeCargoTrait;
use App\Traits\FlujoPensamientoTrait;
use Illuminate\Support\Str;

trait ReporteQuadAwakeTrait
{
    use FlujoPensamientoTrait;

    public function resumenQUAD($id)
    {
        $CONS_QUAD = 295;
        $fecha = Carbon::now();

        $evaluacion = DB::table('personas')
        ->join('evaluaciones', 'personas.id', '=', 'evaluaciones.persona_id')
        ->select('evaluaciones.*', 'personas.nombre', 'personas.apellido','personas.sexo')
        ->where('evaluaciones.id','=',$id)
        ->first();

        $fecha = $evaluacion->f_fin;
        $fecha = date('d F Y', strtotime($fecha));

        $campana = DB::table('campanas')
        ->select('campanas.*')
        ->where('id',$evaluacion->campana_id)
        ->first();

         if( $evaluacion->v1 == 0)
         {
            $this->variablesNucleoQUAD($id);
            $this->EmpateNucleoQuad($id,1);
            $this->EmpateNucleoQuad($id,1);
            $this->EmpateNucleoQuad($id,1);
            $this->EmpateNucleoQuad($id,1);
         }

         if( $evaluacion->v5 == 0)
         {
            $this->variablesCircustancialQUAD($id);
            $this->EmpateCircustancialQuad($id,1);
            $this->EmpateCircustancialQuad($id,1);
            $this->EmpateCircustancialQuad($id,1);
            $this->EmpateCircustancialQuad($id,1);
        }


        $evaluacion = DB::table('evaluaciones')
        ->select('evaluaciones.*')
        ->where('id',$id)
        ->first();

        if ($campana->b4l == 'SI' && $evaluacion->porcentaje_cargo == 0.00)
            $this->porcentajeCargo($evaluacion,$campana);

        $evaluacion = DB::table('personas')
        ->join('evaluaciones', 'personas.id', '=', 'evaluaciones.persona_id')
        ->select('evaluaciones.*', 'personas.nombre', 'personas.apellido','personas.sexo')
        ->where('evaluaciones.id','=',$id)
        ->first();

        $PT_NUCLEO_AZ= $evaluacion->v1;
        $PT_NUCLEO_VE= $evaluacion->v2;
        $PT_NUCLEO_RO= $evaluacion->v3;
        $PT_NUCLEO_AM= $evaluacion->v4;

        $PO_NUCLEO_AZ = round((($PT_NUCLEO_AZ / $CONS_QUAD) * 100),2);
        $PO_NUCLEO_VE = round((($PT_NUCLEO_VE / $CONS_QUAD) * 100),2);
        $PO_NUCLEO_RO = round((($PT_NUCLEO_RO / $CONS_QUAD) * 100),2);
        $PO_NUCLEO_AM = round((($PT_NUCLEO_AM / $CONS_QUAD) * 100),2);

        if (($PO_NUCLEO_AZ + $PO_NUCLEO_VE + $PO_NUCLEO_RO +  $PO_NUCLEO_AM) > 100)
        {
            $dif = ($PO_NUCLEO_AZ + $PO_NUCLEO_VE + $PO_NUCLEO_RO +  $PO_NUCLEO_AM) - 100;
            $dif = $dif/4;
            $PO_NUCLEO_AZ = round(($PO_NUCLEO_AZ - $dif),2);
            $PO_NUCLEO_VE = round(($PO_NUCLEO_VE - $dif),2);
            $PO_NUCLEO_RO = round(($PO_NUCLEO_RO - $dif),2);
            $PO_NUCLEO_AM = round(($PO_NUCLEO_AM - $dif),2);
        }

        if (($PO_NUCLEO_AZ + $PO_NUCLEO_VE + $PO_NUCLEO_RO +  $PO_NUCLEO_AM) > 100)
        {
            $PO_NUCLEO_AZ = $PO_NUCLEO_AZ - (($PO_NUCLEO_AZ + $PO_NUCLEO_VE + $PO_NUCLEO_RO +  $PO_NUCLEO_AM ) - 100);
        }

        $HEM_IZQUIERO = ($PO_NUCLEO_AZ + $PO_NUCLEO_VE);
        $HEM_DERECHO =  ($PO_NUCLEO_AM + $PO_NUCLEO_RO);

        if($HEM_IZQUIERO >0 && $HEM_DERECHO >0)
        {
            $HEM_DERECHO = round((100 - $HEM_IZQUIERO),2);
        }


        if(($PO_NUCLEO_AZ + $PO_NUCLEO_AM) == ($PO_NUCLEO_VE + $PO_NUCLEO_RO))
        {
            $optRnd = rand(1,2);
            if($optRnd == 1)
            {
                $PO_NUCLEO_AZ = $PO_NUCLEO_AZ + 1;
                $PO_NUCLEO_VE = $PO_NUCLEO_VE - 1;
            }
            if($optRnd == 2)
            {
                $PO_NUCLEO_VE = $PO_NUCLEO_VE + 1;
                $PO_NUCLEO_AZ = $PO_NUCLEO_AZ - 1;
            }
        }


        $SumatoriaDescriptores = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G29','G48','C28','G46','G24','C41','C22','G43',
        'C23','G47','G22','C44','C29','C49','G27','C47',
        'C24','C45','G28','C42','C26','G44','G25','G42',
        'C25','C46','G23','C43','C27','G45','G26','G41'])
        ->sum('valor');

        //---------------- HEMISFERIO IZQUIERDO-------------------------------------
        $numerico = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G29','G48'])
        ->sum('valor');
        $PO_numerico = -1 * round((($numerico * 50 )/8),2);

        $racional = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C28','G46'])
        ->sum('valor');
        $PO_racional = -1 * round((($racional * 50 )/8),2);

        $resolutor = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G24','C41'])
        ->sum('valor');
        $PO_resolutor = -1 * round((($resolutor * 50 )/8),2);

        $deductivo = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C22','G43'])
        ->sum('valor');
        $PO_deductivo = -1 * round((($deductivo * 50 )/8),2);

        $directivo = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C23','G47'])
        ->sum('valor');
        $PO_directivo = -1 * round((($directivo * 50 )/8),2);

        $procedimental = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G22','C44'])
        ->sum('valor');
        $PO_procedimental = -1 * round((($procedimental * 50 )/8),2);

        $articulado = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C29','C49'])
        ->sum('valor');
        $PO_articulado = -1 * round((($articulado * 50 )/8),2);

        $estructurado = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G27','C47'])
        ->sum('valor');
        $PO_estructurado = -1 * round((($estructurado * 50 )/8),2);

        //---------------- HEMISFERIO DERECHO-------------------------------------
        $conceptual = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C24','C45'])
        ->sum('valor');
        $PO_conceptual = round((($conceptual * 50 )/8),2);

        $creativo = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G28','C42'])
        ->sum('valor');
        $PO_creativo = round((($creativo * 50 )/8),2);

        $metaforico = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C26','G44'])
        ->sum('valor');
        $PO_metaforico = round((($metaforico * 50 )/8),2);

        $imaginativo = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G25','G42'])
        ->sum('valor');
        $PO_imaginativo = round((($imaginativo * 50 )/8),2);

        $comunicador = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C25','C46'])
        ->sum('valor');
        $PO_comunicador = round((($comunicador * 50 )/8),2);

        $apasionado = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G23','C43'])
        ->sum('valor');
        $PO_apasionado = round((($apasionado * 50 )/8),2);

        $empatico = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['C27','G45'])
        ->sum('valor');
        $PO_empatico = round((($empatico * 50 )/8),2);

        $capacitador = DB::table('preguntas')
        ->where('evaluacion_id','=',$id)
        ->whereIn('color',['G26','G41'])
        ->sum('valor');
        $PO_capacitador = round((($capacitador * 50 )/8),2);

        if ( $evaluacion->persona_id != 5092)
        {
            $INT_ESTRATEGI = (($conceptual    + $metaforico)   * 100 )/ $SumatoriaDescriptores;
            $INT_CREATIVO  = (($creativo      + $imaginativo)  * 100 )/ $SumatoriaDescriptores;
            $INT_INTERPERS = (($empatico      + $apasionado)   * 100 )/ $SumatoriaDescriptores;
            $INT_INTRAPERS = (($comunicador   + $capacitador)   * 100 )/ $SumatoriaDescriptores;
            $INT_ORGANIZAD = (($directivo     + $estructurado) * 100 )/ $SumatoriaDescriptores;
            $INT_SECUENCIA = (($procedimental + $articulado)     * 100 )/ $SumatoriaDescriptores;
            $INT_TECNICO   = (($numerico      + $racional )    * 100 )/ $SumatoriaDescriptores;
            $INT_RESOLUTOR = (($resolutor     + $deductivo)    * 100 )/ $SumatoriaDescriptores;
        }
        else
        {
            $INT_ESTRATEGI = 8;
            $INT_CREATIVO  = 12;
            $INT_INTERPERS = 10.67;
            $INT_INTRAPERS = 14.67;
            $INT_ORGANIZAD = 17.33;
            $INT_SECUENCIA = 13.33;
            $INT_TECNICO   = 12;
            $INT_RESOLUTOR = 12;

            $numerico = 40;
            $PO_numerico = -1 * round((($numerico * 50 )/8),2);

            $racional = 35;
            $PO_racional = -1 * round((($racional * 50 )/8),2);

            $resolutor = 28;
            $PO_resolutor = -1 * round((($resolutor * 50 )/8),2);

            $deductivo = 50;
            $PO_deductivo = -1 * round((($deductivo * 50 )/8),2);

            $directivo = 50;
            $PO_directivo = -1 * round((($directivo * 50 )/8),2);

            $procedimental = 26;
            $PO_procedimental = -1 * round((($procedimental * 50 )/8),2);

            $articulado = 55;
            $PO_articulado = -1 * round((($articulado * 50 )/8),2);

            $estructurado = 60;
            $PO_estructurado = -1 * round((($estructurado * 50 )/8),2);

            $conceptual = 17;
            $PO_conceptual = round((($conceptual * 50 )/8),2);

            $creativo = 35;
            $PO_creativo = round((($creativo * 50 )/8),2);

            $metaforico = 35;
            $PO_metaforico = round((($metaforico * 50 )/8),2);

            $imaginativo = 40;
            $PO_imaginativo = round((($imaginativo * 50 )/8),2);

            $comunicador = 32;
            $PO_comunicador = round((($comunicador * 50 )/8),2);

            $apasionado = 32;
            $PO_apasionado = round((($apasionado * 50 )/8),2);

            $empatico = 32;
            $PO_empatico = round((($empatico * 50 )/8),2);

            $capacitador = 60;
            $PO_capacitador = round((($capacitador * 50 )/8),2);
        }

        $CAPA_LIMBICA =   ($PO_NUCLEO_VE +  $PO_NUCLEO_RO);
        $CAPA_NEOCORTEX = ($PO_NUCLEO_AZ +  $PO_NUCLEO_AM);

        $PT_CIRCUN_AZ = $evaluacion->v5;
        $PT_CIRCUN_VE = $evaluacion->v6;
        $PT_CIRCUN_RO = $evaluacion->v7;
        $PT_CIRCUN_AM = $evaluacion->v8;

        $PO_CIRCUN_AZ = (($PT_CIRCUN_AZ / $CONS_QUAD) * 100);
        $PO_CIRCUN_VE = (($PT_CIRCUN_VE / $CONS_QUAD) * 100);
        $PO_CIRCUN_RO = (($PT_CIRCUN_RO / $CONS_QUAD) * 100);
        $PO_CIRCUN_AM = (($PT_CIRCUN_AM / $CONS_QUAD) * 100);

        //-----MOVILIDAD DEL PERFIL-------------
        $MO_AZ = ($PT_CIRCUN_AZ - $PT_NUCLEO_AZ);
        $MO_VE = ($PT_CIRCUN_VE - $PT_NUCLEO_VE);
        $MO_RO = ($PT_CIRCUN_RO - $PT_NUCLEO_RO);
        $MO_AM = ($PT_CIRCUN_AM - $PT_NUCLEO_AM);



        //CUADRANTE 1
        $MO_VALOR1   = max( abs($MO_AZ), abs($MO_VE), abs($MO_RO), abs($MO_AM));
        $MO_VALOR1_1 = max( $MO_AZ, $MO_VE, $MO_RO, $MO_AM);

        if ($MO_VALOR1 > $MO_VALOR1_1)
            $MO_VALOR1 = $MO_VALOR1 * -1;

        switch ($MO_VALOR1)
        {
            case $MO_AZ:
                $MO_VALOR2 = max( abs($MO_VE), abs($MO_RO), abs($MO_AM));
                $MO_VALOR2_2 = max( $MO_VE, $MO_RO, $MO_AM);
                $MO_VALOR2_3 = min( $MO_VE, $MO_RO, $MO_AM);
                $MOV_CUAD1='AZUL';
                $MOV_CUAD1_TIPO = ($MO_AZ > 0) ? "CRECE" : "DECRECE";
                break;

            case $MO_VE:
                $MO_VALOR2 = max( abs($MO_AZ), abs($MO_RO), abs($MO_AM));
                $MO_VALOR2_2 = max( $MO_AZ, $MO_RO, $MO_AM);
                $MO_VALOR2_3 = min( $MO_AZ, $MO_RO, $MO_AM);
                $MOV_CUAD1='VERDE';
                $MOV_CUAD1_TIPO = ($MO_VE > 0) ? "CRECE" : "DECRECE";
                break;

            case $MO_RO:
                $MO_VALOR2 = max( abs($MO_AZ), abs($MO_VE), abs($MO_AM));
                $MO_VALOR2_2 = max( $MO_AZ, $MO_VE, $MO_AM);
                $MO_VALOR2_3 = min( $MO_AZ, $MO_VE, $MO_AM);
                $MOV_CUAD1='ROJO';
                $MOV_CUAD1_TIPO = ($MO_RO > 0) ? "CRECE" : "DECRECE";
                break;

            case $MO_AM:
                $MO_VALOR2 = max( abs($MO_AZ), abs($MO_VE), abs($MO_RO));
                $MO_VALOR2_2 = max( $MO_AZ, $MO_VE, $MO_RO);
                $MO_VALOR2_3 = min( $MO_AZ, $MO_VE, $MO_RO);
                $MOV_CUAD1='AMARILLO';
                $MOV_CUAD1_TIPO = ($MO_AM > 0) ? "CRECE" : "DECRECE";
                break;

        }

        //CUADRANTE 2
        if (($MO_VALOR2 > $MO_VALOR2_2) || ((abs($MO_VALOR2_2) == abs($MO_VALOR2_3)) AND  $MO_VALOR2_3 < 0))
            $MO_VALOR2 = $MO_VALOR2 * -1;

        if ($MO_VALOR2 == $MO_AZ && $MOV_CUAD1 != 'AZUL')
        {
            $MOV_CUAD2='AZUL';
            $MOV_CUAD2_TIPO = ($MO_AZ > 0) ? "CRECE" : "DECRECE";
        }


        if ($MO_VALOR2 == $MO_VE && $MOV_CUAD1 != 'VERDE')
        {
            $MOV_CUAD2='VERDE';
            $MOV_CUAD2_TIPO = ($MO_VE > 0) ? "CRECE" : "DECRECE";
        }

        if ($MO_VALOR2 == $MO_RO && $MOV_CUAD1 != 'ROJO')
        {
             $MOV_CUAD2='ROJO';
             $MOV_CUAD2_TIPO = ($MO_RO > 0) ? "CRECE" : "DECRECE";
        }

        if ($MO_VALOR2 == $MO_AM && $MOV_CUAD1 != 'AMARILLO')
        {
            $MOV_CUAD2='AMARILLO';
            $MOV_CUAD2_TIPO = ($MO_AM > 0) ? "CRECE" : "DECRECE";
        }


        //CUADRANTE 3
        $MOV_CUAD3 = '';
        $MOV_CUAD3_TIPO = '';
        $MO_VALOR3 = 0;



        //AZUL - VERDE
        if( $MOV_CUAD1 == 'AZUL' AND  $MOV_CUAD2 == 'VERDE')
        {
            $MO_VALOR3   = max( abs($MO_RO), abs($MO_AM));
            $MO_VALOR3_1 = max( $MO_RO, $MO_AM);

            if ($MO_VALOR3 > $MO_VALOR3_1)
            $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_RO:
                    $MOV_CUAD3='ROJO';
                    $MOV_CUAD3_TIPO = ($MO_RO > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_AM:
                    $MOV_CUAD3='AMARILLO';
                    $MOV_CUAD3_TIPO = ($MO_AM > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }

        //AZUL - ROJO
        if( $MOV_CUAD1 == 'AZUL' AND  $MOV_CUAD2 == 'ROJO')
        {
            $MO_VALOR3   = max( abs($MO_VE), abs($MO_AM));
            $MO_VALOR3_1 = max( $MO_VE, $MO_AM);

            if ($MO_VALOR3 > $MO_VALOR3_1)
            $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_VE:
                    $MOV_CUAD3='VERDE';
                    $MOV_CUAD3_TIPO = ($MO_VE > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_AM:
                    $MOV_CUAD3='AMARILLO';
                    $MOV_CUAD3_TIPO = ($MO_AM > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }

        //AZUL - AMARILLO
        if( $MOV_CUAD1 == 'AZUL' AND  $MOV_CUAD2 == 'AMARILLO')
        {
            $MO_VALOR3   = max( abs($MO_VE), abs($MO_RO));
            $MO_VALOR3_1 = max( $MO_VE, $MO_RO);

            if ($MO_VALOR3 > $MO_VALOR3_1)
            $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_VE:
                    $MOV_CUAD3='VERDE';
                    $MOV_CUAD3_TIPO = ($MO_VE > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_RO:
                    $MOV_CUAD3='ROJO';
                    $MOV_CUAD3_TIPO = ($MO_RO > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }


        //VERDE - ROJO
        if( ($MOV_CUAD1 == 'VERDE' AND  $MOV_CUAD2 == 'ROJO') || $MOV_CUAD1 == 'ROJO' AND  $MOV_CUAD2 == 'VERDE')
        {
            //dd($MOV_CUAD1);
            $MO_VALOR3   = max( abs($MO_AZ), abs($MO_AM));
            $MO_VALOR3_1 = max( $MO_AZ, $MO_AM);

            //dd($MO_VALOR3);

            if ($MO_VALOR3 > $MO_VALOR3_1)
                $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_AZ:
                    $MOV_CUAD3='AZUL';
                    $MOV_CUAD3_TIPO = ($MO_AZ > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_AM:
                    $MOV_CUAD3='AMARILLO';
                    $MOV_CUAD3_TIPO = ($MO_AM > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }

        //VERDE - AMARILLO
        if( $MOV_CUAD1 == 'VERDE' AND  $MOV_CUAD2 == 'AMARILLO')
        {
            $MO_VALOR3   = max( abs($MO_AZ), abs($MO_RO));
            $MO_VALOR3_1 = max( $MO_AZ, $MO_RO);

            if ($MO_VALOR3 > $MO_VALOR3_1)
            $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_AZ:
                    $MOV_CUAD3='AZUL';
                    $MOV_CUAD3_TIPO = ($MO_AZ > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_RO:
                    $MOV_CUAD3='ROJO';
                    $MOV_CUAD3_TIPO = ($MO_RO > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }

        //ROJO - AMARILLO
        if( $MOV_CUAD1 == 'ROJO' AND  $MOV_CUAD2 == 'AMARILLO')
        {
            $MO_VALOR3   = max( abs($MO_AZ), abs($MO_VE));
            $MO_VALOR3_1 = max( $MO_AZ, $MO_VE);

            if ($MO_VALOR3 > $MO_VALOR3_1)
            $MO_VALOR3 = $MO_VALOR3 * -1;

            switch ($MO_VALOR3)
            {
                case $MO_AZ:
                    $MOV_CUAD3='AZUL';
                    $MOV_CUAD3_TIPO = ($MO_AZ > 0) ? "CRECE" : "DECRECE";
                    break;

                case $MO_VE:
                    $MOV_CUAD3='VERDE';
                    $MOV_CUAD3_TIPO = ($MO_VE > 0) ? "CRECE" : "DECRECE";
                    break;
            }
        }








        //----------CODIGOS DE PERFIL-------------
        $COD_AZ=0; $COD_VE=0; $COD_RO=0; $COD_AM=0;
        //CUANTIFICADOR
        if($PT_NUCLEO_AZ > 66)
            $COD_AZ=1;
        if($PT_NUCLEO_AZ >= 34 && $PT_NUCLEO_AZ <= 66)
            $COD_AZ=2;
        if($PT_NUCLEO_AZ < 34)
            $COD_AZ=3;
        //UTILITARIO
        if($PT_NUCLEO_VE > 66)
            $COD_VE=1;
        if($PT_NUCLEO_VE >= 34 && $PT_NUCLEO_VE <= 66)
            $COD_VE=2;
        if($PT_NUCLEO_VE < 34)
            $COD_VE=3;
        //ARMONIZADOR
        if($PT_NUCLEO_RO > 66)
            $COD_RO=1;
        if($PT_NUCLEO_RO >= 34 && $PT_NUCLEO_RO <= 66)
            $COD_RO=2;
        if($PT_NUCLEO_RO < 34)
            $COD_RO=3;
        //DESARROLLO
        if($PT_NUCLEO_AM > 66)
            $COD_AM=1;
        if($PT_NUCLEO_AM >= 34 && $PT_NUCLEO_AM <= 66)
            $COD_AM=2;
        if($PT_NUCLEO_AM < 34)
            $COD_AM=3;

        $codigos = DB::table('herramienta_codigos')
        ->select('herramienta_codigos.*')
        ->where('codigo','=',strval($COD_AZ).strval($COD_VE).strval($COD_RO).strval($COD_AM))
        ->get();

        $P1X=0;$P1Y=0;
        $P2X=0;$P2Y=0;
        $P3X=0;$P3Y=0;
        $P4X=0;$P4Y=0;

        $FCOLOR1="";$FCOLOR2="";$FCOLOR3="";$FCOLOR4="";

        $iAux=0;
        $FL1=0; $FL2 = 0; $FL3 = 0;$FL4=0;
        $a_codValor = [$PT_NUCLEO_AZ, $PT_NUCLEO_VE, $PT_NUCLEO_RO, $PT_NUCLEO_AM];
        $a_codKey = ['AZ', 'VE', 'RO', 'AM'];

        $FL1 = min($a_codValor);
        for ($i = 0; $i < 4; $i++) {
            if($FL1 == $a_codValor[$i])
            {
                $iAux=$i;
                $FCOLOR1=$a_codKey[$i];
            }
        }
        unset($a_codValor[$iAux]);
        unset($a_codKey[$iAux]);

        $FL2 = min($a_codValor);
        for ($i = 0; $i < 4; $i++) {
            if (isset($a_codValor[$i]))
            {
                if($FL2 == $a_codValor[$i])
                {
                    $iAux=$i;
                    $FCOLOR2=$a_codKey[$i];
                }
            }
        }
        unset($a_codValor[$iAux]);
        unset($a_codKey[$iAux]);

        $FL3 = min($a_codValor);
        for ($i = 0; $i < 4; $i++) {
            if (isset($a_codValor[$i]))
            {
                if($FL3 == $a_codValor[$i])
                {
                    $iAux=$i;
                    $FCOLOR3=$a_codKey[$i];
                }
            }
        }
        unset($a_codValor[$iAux]);
        unset($a_codKey[$iAux]);

        $FL4 = min($a_codValor);
        for ($i = 0; $i < 4; $i++) {
            if (isset($a_codValor[$i]))
            {
                if($FL4 == $a_codValor[$i])
                {
                    $iAux=$i;
                    $FCOLOR4=$a_codKey[$i];
                }
            }
        }

        switch ($FCOLOR1)
        {
            case 'AZ':
                $P1X=rand(50, 100);
                $P1Y=rand(50, 100);
                break;
            case 'VE':
                $P1X=rand(50, 100);
                $P1Y=rand(200, 250);
                break;
            case 'RO':
                $P1X=rand(200, 250);
                $P1Y=rand(200, 250);
                break;
            case 'AM':
                $P1X=rand(200, 250);
                $P1Y=rand(50,100);
                break;
        }

        switch ($FCOLOR2)
        {
            case 'AZ':
                $P2X=rand(50, 100);
                $P2Y=rand(50, 100);
                break;
            case 'VE':
                $P2X=rand(50, 100);
                $P2Y=rand(200, 250);
                break;
            case 'RO':
                $P2X=rand(200, 250);
                $P2Y=rand(200, 250);
                break;
            case 'AM':
                $P2X=rand(200, 250);
                $P2Y=rand(50,100);
                break;
        }

        switch ($FCOLOR3) {
            case 'AZ':
                $P3X=rand(50, 100);
                $P3Y=rand(50, 100);
                break;
            case 'VE':
                $P3X=rand(50, 100);
                $P3Y=rand(200, 250);
                break;
            case 'RO':
                $P3X=rand(200, 250);
                $P3Y=rand(200, 250);
                break;
            case 'AM':
                $P3X=rand(200, 250);
                $P3Y=rand(50,100);
                break;
        }

        switch ($FCOLOR4)
        {
            case 'AZ':
                $P4X=rand(50, 100);
                $P4Y=rand(50, 100);
                break;
            case 'VE':
                $P4X=rand(50, 100);
                $P4Y=rand(200, 250);
                break;
            case 'RO':
                $P4X=rand(200, 250);
                $P4Y=rand(200, 250);
                break;
            case 'AM':
                $P4X=rand(200, 250);
                $P4Y=rand(50,100);
                break;
        }

        //dd($FCOLOR1, $FCOLOR2,  $FCOLOR3,  $FCOLOR4);
        //TEXTO FLUJO DEL PENSAMIENTO
        $FLUJO_PENSAMIENTO = $this->tipoFlujoPensamiento($FCOLOR1, $FCOLOR2,  $FCOLOR3,  $FCOLOR4);

        $NEOCORTEX  = round(($PO_NUCLEO_AZ + $PO_NUCLEO_AM),2);
        $LIMBICA    = round((100 - $NEOCORTEX),2);

        if(($NEOCORTEX + $LIMBICA) < 100)
        {
            if($NEOCORTEX == $LIMBICA)
                {
                    $NEOCORTEX = 50;
                    $LIMBICA = 50;
                }
        }


        //-----VALOR Y COLOR DE PUNTAJE MAXIMO CIRCUSTANCIAL
        $a_codValorC = [$PT_CIRCUN_AZ, $PT_CIRCUN_VE, $PT_CIRCUN_RO, $PT_CIRCUN_AM];
        $a_codKeyC = ['AZ', 'VE', 'RO', 'AM'];

        $FL1C = max($a_codValorC);
        $FCOLORC='';

        for ($i = 0; $i < 4; $i++)
        {
            if($FL1C == $a_codValorC[$i])
            {
                $FCOLORC=$a_codKeyC[$i];
            }
        }
        //------------------------------------------------

        $affected = DB::table('evaluaciones')
            ->where('id', $id)
            ->update(['h_izqquierdo' => $HEM_IZQUIERO,
                      'h_derecho'    => $HEM_DERECHO,
                      'neocortex'    => $NEOCORTEX,
                      'limbica'      => $LIMBICA,
                      'flujo'        => $FLUJO_PENSAMIENTO,
                      'colorn'        => $FCOLOR4,
                      'colorc'        => $FCOLORC,
                      'codigo'       => ($COD_AZ.$COD_VE.$COD_RO.$COD_AM),
                      'f1x'          => $P1X,
                      'f1y'          => $P1Y,
                      'f2x'          => $P2X,
                      'f2y'          => $P2Y,
                      'f3x'          => $P3X,
                      'f3y'          => $P3Y,
                      'f4x'          => $P4X,
                      'f4y'          => $P4Y,
                      'puntaje1'     => $FL4,
                      'puntaje2'     => $FL3,
                      'puntaje3'     => $FL2,
                      'puntaje4'     => $FL1,
                      'puntaje1c'    => $FL1C,
                     ]);

        $datos = [
            'fechareporte'      => $fecha,
            'nombre'            => $evaluacion->nombre,
            'nombreCompleto'    => $evaluacion->nombre . ' ' .$evaluacion->apellido,
        ];
        //TO DO: Cambiar el nombre de la vista, SI ES CHILE

        //dd($MOV_CUAD3, $MOV_CUAD3_TIPO, $MO_VALOR3);



            return view('quad.reporte_quadawake',  // 'quad.quadawak',
                ['datos' => $datos,
                 'evaluacion'=>$evaluacion,
                 'fecha' => $fecha,
                 'HEM_IZQUIERO' =>   $HEM_IZQUIERO,
                 'HEM_DERECHO'  =>   $HEM_DERECHO,
                 'CAPA_LIMBICA' =>   round($CAPA_LIMBICA,2),
                 'CAPA_NEOCORTEX' => round($CAPA_NEOCORTEX,2),
                 'PT_NUCLEO_AZ' => $PT_NUCLEO_AZ,
                 'PT_NUCLEO_VE' => $PT_NUCLEO_VE,
                 'PT_NUCLEO_RO' => $PT_NUCLEO_RO,
                 'PT_NUCLEO_AM' => $PT_NUCLEO_AM,
                 'PO_NUCLEO_AZ' => $PO_NUCLEO_AZ,
                 'PO_NUCLEO_VE' => $PO_NUCLEO_VE,
                 'PO_NUCLEO_RO' => $PO_NUCLEO_RO,
                 'PO_NUCLEO_AM' => $PO_NUCLEO_AM,

                 'PT_CIRCUN_AZ' => $PT_CIRCUN_AZ,
                 'PT_CIRCUN_VE' => $PT_CIRCUN_VE,
                 'PT_CIRCUN_RO' => $PT_CIRCUN_RO,
                 'PT_CIRCUN_AM' => $PT_CIRCUN_AM,

                 'MOV_CUAD1' =>$MOV_CUAD1,
                 'MOV_CUAD1_TIPO' => $MOV_CUAD1_TIPO,
                 'MO_VALOR1' => $MO_VALOR1,

                 'MOV_CUAD2' =>$MOV_CUAD2,
                 'MOV_CUAD2_TIPO' => $MOV_CUAD2_TIPO,
                 'MO_VALOR2' => $MO_VALOR2,

                'MOV_CUAD3' =>$MOV_CUAD3,
                'MOV_CUAD3_TIPO' => $MOV_CUAD3_TIPO,
                'MO_VALOR3' => $MO_VALOR3,


                 'COD_AZ' => strval($COD_AZ),
                 'COD_VE' => strval($COD_VE),
                 'COD_RO' => strval($COD_RO),
                 'COD_AM' => strval($COD_AM),
                 'COD_CE' => ($COD_AZ.$COD_VE.$COD_RO.$COD_AM),
                 'codigos' => $codigos[0],
                 'P1X' => $P1X, 'P1Y' => $P1Y,
                 'P2X' => $P2X, 'P2Y' => $P2Y,
                 'P3X' => $P3X, 'P3Y' => $P3Y,
                 'P4X' => $P4X, 'P4Y' => $P4Y,
                 'FLUJO_PENSAMIENTO' => $FLUJO_PENSAMIENTO,

                 'PO_numerico' => $PO_numerico,
                 'PO_conceptual' => $PO_conceptual,
                 'PO_racional' => $PO_racional,
                 'PO_creativo'=> $PO_creativo,
                 'PO_resolutor' =>$PO_resolutor,
                 'PO_metaforico' => $PO_metaforico,
                 'PO_deductivo'=>$PO_deductivo,
                 'PO_imaginativo'=>$PO_imaginativo,
                 'PO_directivo' => $PO_directivo,
                 'PO_comunicador' => $PO_comunicador,
                 'PO_procedimental' => $PO_procedimental,
                 'PO_apasionado' => $PO_apasionado,
                 'PO_articulado' => $PO_articulado,
                 'PO_empatico' => $PO_empatico,
                 'PO_estructurado' => $PO_estructurado,
                 'PO_capacitador' => $PO_capacitador,
                 'INT_ESTRATEGI' => $INT_ESTRATEGI,
                 'INT_CREATIVO' => $INT_CREATIVO,
                 'INT_INTERPERS' => $INT_INTERPERS,
                 'INT_INTRAPERS' => $INT_INTRAPERS,
                 'INT_ORGANIZAD' => $INT_ORGANIZAD,
                 'INT_SECUENCIA' => $INT_SECUENCIA,
                 'INT_TECNICO' => $INT_TECNICO,
                 'INT_RESOLUTOR' => $INT_RESOLUTOR,
                 'NEOCORTEX'   => $NEOCORTEX,
                 'LIMBICA'     => $LIMBICA,
                 'campana'     => $campana
                ]);


    }


}
