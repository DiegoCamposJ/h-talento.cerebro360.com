<?php
namespace App\Traits;

use App\Log;
use App\Pregunta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Auth;


trait AdminEvaluacionTrait
{



    public function reiniciarEvaluacionId($idEvaluacion)
    {

        //dd($idEvaluacion,'evaluaciones');
        DB::table('evaluaciones')
            ->where('id', $idEvaluacion)
            ->update([  'estado' => 'PENDIENTE',
                        'ruta' => '/',
                        'f_inicio' => null,
                        'f_fin' => null,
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

                    $result=Pregunta::where('evaluacion_id','=',$idEvaluacion)->delete();

                    $evaluacion = DB::table('evaluaciones')
                    ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
                    ->select('evaluaciones.id','evaluaciones.slug','evaluaciones.estado','personas.nombre','personas.apellido','personas.email')
                    ->where('evaluaciones.id',$idEvaluacion)
                    ->first();


        $descripcion = 'La evaluacion '. $idEvaluacion .' de ' .$evaluacion->nombre .' '. $evaluacion->apellido . ' fue reiniciada correctamente';

        Log::create(['tipo' => 'Evaluación', 'descripcion' => $descripcion, 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id ]);
        //Log::create(['tipo' => 'Evaluacion', 'descripcion' => 'Evaluacion '. $idEvaluacion .' reiniciada correctamente', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id ]);

    }


    public function evaluacionesCampania($slugCampana)
    {

        DB::table('campanas')
        ->where('slug',$slugCampana)
        ->where('estado','NUEVA')
        ->update(['estado' => 'PROCESO']);

        $campana = DB::table('campanas')
        ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
        ->where('campanas.slug','=',$slugCampana)
        ->select('campanas.*',
                'herramientas.nombre as herramienta', 'herramientas.slug as herramienta_slug', 'campanas.lider_definido as lider_definido')
        ->first();

        $empresa = DB::table('empresas')
        ->where('id','=',$campana->empresa_id)
        ->select('id','ruc','nombre','ciudad','representante','telefono','slug','estado')
        ->first();

        $evaluaciones = DB::table('evaluaciones')
        ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
        ->select('evaluaciones.id','evaluaciones.slug','evaluaciones.estado','evaluaciones.cliente',
                'evaluaciones.f_inicio','evaluaciones.f_fin','evaluaciones.cnt_email','evaluaciones.lider',
                'personas.identificacion','personas.nombre','personas.apellido','personas.email')
        ->where('campana_id',$campana->id)
        ->get();

        if(auth()->user()->can('crear-campana'))
        {
            return view('quad.listar_quad',['evaluaciones' => $evaluaciones,
                                        'campana' => $campana,
                                        'empresa' => $empresa]);
        }

        if( auth()->user()->can('revisar-campanas'))
        {
            return view('quad.listar_quad_revisor',['evaluaciones' => $evaluaciones,
                                                    'campana' => $campana,
                                                    'empresa' => $empresa]);
        }


    }

    public function vincularCampania($slugCampana)
    {
        // DB::table('campanas')
        // ->where('slug',$slugCampana)
        // ->where('estado','NUEVA')
        // ->update(['estado' => 'PROCESO']);

        $campana = DB::table('campanas')
        ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
        ->where('campanas.slug','=',$slugCampana)
        ->select('campanas.*','herramientas.nombre as herramienta')
        ->first();

        $campanas_empresa = DB::table('campanas')
                      ->orderBy('descripcion')
                      ->select('descripcion','id')
                      ->where('empresa_id',$campana->empresa_id)
                      ->where('campanas.slug','!=',$slugCampana)
                      ->get();

        $campanas_empresa = $campanas_empresa->pluck('descripcion', 'id')->toArray();


        $empresa = DB::table('empresas')
        ->where('id','=',$campana->empresa_id)
        ->select('id','ruc','nombre','ciudad','representante','telefono','slug','estado')
        ->first();

        // $evaluaciones = DB::table('evaluaciones')
        // ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
        // ->select('evaluaciones.id','evaluaciones.slug','evaluaciones.estado','evaluaciones.cliente','evaluaciones.f_inicio','evaluaciones.f_fin',
        // 'evaluaciones.cnt_email','personas.identificacion','personas.nombre','personas.apellido','personas.email')
        // ->where('campana_id',$campana->id)
        // ->get();


        return view('campanas.vincular',['campana' => $campana,
                                        'empresa' => $empresa,
                                        'campanas_empresa' => $campanas_empresa]);


    }



}
