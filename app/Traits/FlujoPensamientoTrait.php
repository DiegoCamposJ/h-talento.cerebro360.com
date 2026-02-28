<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use App\Traits\PorcentajeCargoTrait;
use Illuminate\Support\Str;

trait FlujoPensamientoTrait
{
    public function tipoFlujoPensamiento($FCOLOR1, $FCOLOR2,  $FCOLOR3,  $FCOLOR4)
    {
        //dd($FCOLOR1, $FCOLOR2,  $FCOLOR3,  $FCOLOR4);

        $flujo = "";

        //CONTINUO AZ
        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "VE")
            $flujo = "CONTINUO";

        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "AM")
            $flujo = "CONTINUO";

        //CONTINUO AM
        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "AZ")
            $flujo = "CONTINUO";

        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "RO")
            $flujo = "CONTINUO";

        //CONTINUO RO
        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "AM")
            $flujo = "CONTINUO";

        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "VE")
            $flujo = "CONTINUO";

        //CONTINUO VE
        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "RO")
            $flujo = "CONTINUO";

        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "AZ")
            $flujo = "CONTINUO";



        //SEMICRUZADO AZ
        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "RO")
            $flujo = "SEMICRUZADO";

        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "RO")
            $flujo = "SEMICRUZADO";

        //SEMICRUZADO AM
        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "VE")
            $flujo = "SEMICRUZADO";

        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "VE")
            $flujo = "SEMICRUZADO";

        //SEMICRUZADO RO
        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "AZ")
            $flujo = "SEMICRUZADO";

        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "AZ")
            $flujo = "SEMICRUZADO";

        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "VE")
            $flujo = "SEMICRUZADO";



        //SEMICRUZADO VE
        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "AM")
            $flujo = "SEMICRUZADO";

        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "AM")
            $flujo = "SEMICRUZADO";


        //CRUZADO AZ
        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "VE")
            $flujo = "CRUZADO";

        IF ($FCOLOR1 == "AZ"  && $FCOLOR2 == "RO" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "AM")
            $flujo = "CRUZADO";


        //CRUZADO AM
        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "AZ")
            $flujo = "CRUZADO";

        IF ($FCOLOR1 == "AM"  && $FCOLOR2 == "VE" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "RO")
            $flujo = "CRUZADO";

        //CRUZADO RO
        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "AM" && $FCOLOR4 == "VE")
            $flujo = "CRUZADO";

        IF ($FCOLOR1 == "RO"  && $FCOLOR2 == "AZ" &&  $FCOLOR3 == "VE" && $FCOLOR4 == "AM")
            $flujo = "CRUZADO";

        //CRUZADO VE
        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "AZ" && $FCOLOR4 == "RO")
            $flujo = "CRUZADO";

        IF ($FCOLOR1 == "VE"  && $FCOLOR2 == "AM" &&  $FCOLOR3 == "RO" && $FCOLOR4 == "AZ")
            $flujo = "CRUZADO";


        return $flujo;
    }

}
