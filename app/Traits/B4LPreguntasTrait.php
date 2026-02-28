<?php
namespace App\Traits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\PreguntaB4L;
use App\Log;
use Auth;


trait B4LPreguntasTrait
{
    public function reiniciarEvaluacionCargoId($idEvaluacion)
    {
        DB::table('evaluaciones_b4l')
            ->where('id', $idEvaluacion)
            ->update([  'estado' => 'PENDIENTE',
                        'ruta' => '/',
                        'fecha_inicio' => null,
                        'fecha_fin' => null,
                        'cliente' => '',
                        'v1' => 0,
                        'v2' => 0,
                        'v3' => 0,
                        'v4' => 0,
                        'v5' => 0,
                        'v6' => 0,
                        'v7' => 0,
                        'v8' => 0
                    ]);

                    $result=PreguntaB4L::where('evaluacionB4L_id','=',$idEvaluacion)->delete();

                    $evaluacion = DB::table('evaluaciones_b4l')
                    ->join('personas', 'evaluaciones_b4l.persona_id', '=', 'personas.id')
                    ->select('evaluaciones_b4l.id','evaluaciones_b4l.slug','evaluaciones_b4l.estado',
                             'personas.nombre','personas.apellido','personas.email')
                    ->where('evaluaciones_b4l.id',$idEvaluacion)
                    ->first();


        $descripcion = 'La evaluacion para definr el Cargo'. $idEvaluacion .' de ' .$evaluacion->nombre .' '. $evaluacion->apellido . ' fue reiniciada correctamente';
        Log::create(['tipo' => 'Evaluación', 'descripcion' => $descripcion, 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id ]);


    }


    public function minutosTranscurridos($fecha_i)
    {
        $minutos = (strtotime($fecha_i)-strtotime(Carbon::now()))/60;
        $minutos = abs($minutos); $minutos = floor($minutos);
        return $minutos;
    }

    public function ActividadesLaboralesB4L($evaluacion_id,$trasncurrido)
    {


        $preguntas = DB::table('preguntas_b4l')
            ->where('evaluacionB4L_id', $evaluacion_id)
            ->where('estado', 'ACTIVO')
            ->where('tipo', 'LABORAL')
            ->select('preguntas_b4l.*')
            ->get();


        return view('clienteB4L.form1_actividades_laborales',
                 ['preguntas' => $preguntas,
                  'trasncurrido' => $trasncurrido,
                  'evaluacion_id' => $evaluacion_id
                 ]);

    }

    public function DescriptoresImportatesB4L($evaluacion_id,$trasncurrido)
    {
        $preguntas = DB::table('preguntas_b4l')
            ->where('evaluacionB4L_id', $evaluacion_id)
            ->where('estado', 'ACTIVO')
            ->where('tipo', 'DESCRIPTOR')
            ->select('preguntas_b4l.*')
            ->get();

        $selecionados = DB::table('preguntas_b4l')
            ->where('evaluacionB4L_id', $evaluacion_id)
            ->where('estado', 'INACTIVO')
            ->where('tipo', 'DESCRIPTOR')
            ->count();


        return view('clienteB4L.form2_descriptores_importantes',
                 ['preguntas'       => $preguntas,
                  'trasncurrido'    => $trasncurrido,
                  'evaluacion_id'   => $evaluacion_id,
                  'selecionados'    => $selecionados
                 ]);

    }


}
