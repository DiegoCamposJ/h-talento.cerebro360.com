<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Traits\EmpateEvaluacionTrait;
use App\Traits\CarreraEvaluacionTrait;
use App\Traits\PorcentajeCargoTrait;
use App\Traits\FlujoPensamientoTrait;
use Illuminate\Support\Str;

trait ReporteQuadLEPTrait
{
    use FlujoPensamientoTrait;

    public function lepQUAD($id)
    {
        //dd($id);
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

        $evaluacionLider = DB::table('evaluaciones')
        ->where('campana_id', $evaluacion->campana_id)
        ->where('lider', 'SI')
        ->where('estado','!=', 'CANCELADA')
        ->pluck('id');

        $textTipoUsuario = "Miembro del equipo";

        if($evaluacionLider[0] == $id)
            $textTipoUsuario = "Lider del equipo";


        $evaluacionesCampana = DB::table('evaluaciones')
        ->where('campana_id', $evaluacion->campana_id)
        ->where('lider', NULL)
        ->pluck('id');

        //dd($evaluacionesCampana);

        //PREGUNTAS
        $preguntasUsuario =
            DB::table('preguntas')
                ->select('descripcion', 'valor', 'tipo')
                ->where('evaluacion_id', $id)
                ->orderBy('tipo')
                ->get();

        // $preguntasEquipo =
        //     DB::table('preguntas')
        //         ->select('descripcion', 'valor', 'tipo')
        //         ->whereIn('evaluacion_id', $evaluacionesCampana)
        //         ->orderBy('tipo')
        //         ->get();

        //         dd($preguntasEquipo);




        //DIMENSIONES
        //SATISFACCION PERSONAL
        $satisfaccionPersonalUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'SATISFACCION PERSONAL')
                ->avg('valor'),
            1);

        $satisfaccionPersonalLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'SATISFACCION PERSONAL')
                ->avg('valor'),
            1);

        $satisfaccionPersonalEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'SATISFACCION PERSONAL')
                ->avg('valor'),
            1);

        //ADMINISTRACION
        $adminstracionUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'ADMINISTRACION')
                ->avg('valor'),
            1);

        $adminstracionLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'ADMINISTRACION')
                ->avg('valor'),
            1);

        $adminstracionEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'ADMINISTRACION')
                ->avg('valor'),
            1);

        //CULTURA ORGANIZACIONAL
        $culturaUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'CULTURA ORGANIZACIONAL')
                ->avg('valor'),
            1);

        $culturaLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'CULTURA ORGANIZACIONAL')
                ->avg('valor'),
            1);

        $culturaEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'CULTURA ORGANIZACIONAL')
                ->avg('valor'),
            1);


        //ESTRATEGIA Y PLANIFICACION
        $estrategiaUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'ESTRATEGIA Y PLANIFICACION')
                ->avg('valor'),
            1);

        $estrategiaLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'ESTRATEGIA Y PLANIFICACION')
                ->avg('valor'),
            1);

        $estrategiaEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'ESTRATEGIA Y PLANIFICACION')
                ->avg('valor'),
            1);

        //LIDERAZGO
        $liderazgoUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'LIDERAZGO')
                ->avg('valor'),
            1);

        $liderazgoLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'LIDERAZGO')
                ->avg('valor'),
            1);

        $liderazgoEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'LIDERAZGO')
                ->avg('valor'),
            1);


        //MOTIVACION
        $motivacionUsuario = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $id)
                ->where('tipo', 'MOTIVACION')
                ->avg('valor'),
            1);

        $motivacionLider = round(
            DB::table('preguntas')
                ->where('evaluacion_id', $evaluacionLider)
                ->where('tipo', 'MOTIVACION')
                ->avg('valor'),
            1);

        $motivacionEquipo = round(
            DB::table('preguntas')
                ->whereIn('evaluacion_id', $evaluacionesCampana)
                ->where('tipo', 'MOTIVACION')
                ->avg('valor'),
            1);




        // Valores 0–5 (pueden ser decimales). Orden = mismo orden que $labels
        $valuesUsuario  = [$satisfaccionPersonalUsuario, $adminstracionUsuario, $culturaUsuario, $estrategiaUsuario, $liderazgoUsuario, $motivacionUsuario];
        $valuesLider    = [$satisfaccionPersonalLider,   $adminstracionLider,   $culturaLider,   $estrategiaLider,   $liderazgoLider,   $motivacionLider];
        $valuesEquipo   = [$satisfaccionPersonalEquipo,  $adminstracionEquipo,  $culturaEquipo,  $estrategiaEquipo,  $liderazgoEquipo,  $motivacionEquipo];


        $datos = [
            'fechareporte'      => $fecha,
            'nombre'            => $evaluacion->nombre,
            'nombreCompleto'    => $evaluacion->nombre . ' ' .$evaluacion->apellido,
        ];

         $labels = [
            'Satisfacción personal',
            'Administración',
            'Cultura Organizacional',
            'Estrategia y Planificación',
            'Liderazgo',
            'Motivación',
        ];



            return view('quad.reporte_quadlep',  // 'quad.quadawak',
                ['datos' => $datos,
                 'evaluacion'=>$evaluacion,
                 'campana'     => $campana,
                 'fecha' => $fecha,
                 'labels' => $labels,
                 'valuesUsuario' => $valuesUsuario,
                 'valuesLider' => $valuesLider,
                 'valuesEquipo' => $valuesEquipo,
                 'preguntasUsuario' => $preguntasUsuario,
                'textTipoUsuario' => $textTipoUsuario




                ]);


    }


}
