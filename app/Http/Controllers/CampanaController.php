<?php

namespace App\Http\Controllers;

use App\Campana;
use App\Evaluacion;
use App\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Carbon;

use Illuminate\Support\Str;

class CampanaController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return redirect('/home');
    }

    public function store(Request $request)
    {
        if (auth()->user()->can('crear-campana'))
        {
                $validatedData = $request->validate([
                    'descripción'       => 'required|max:200',
                    'herramienta_id'    => 'required',
                    'tipo'              => 'required',
                ]);

            $carrera = 0;
            if($request->input('herramienta_id') == "4" || $request->input('herramienta_id') == "6")
                $carrera = 1;

            $capacitacion = 0;
            if(is_null($request->input('capacitacion')))
                $capacitacion = 0;
            else
                $capacitacion = (int)$request->input('capacitacion');

            $demo = "NO";
            if(is_null($request->input('demo')))
                $demo = "NO";
            else
                $demo = $request->input('demo');

            $visualiza = "NO";
            if(is_null($request->input('visualiza')))
                $visualiza = "NO";
            else
                $visualiza = $request->input('visualiza');

            $notifica = "NO";
            if(is_null($request->input('notificacion')))
                $notifica = "NO";
            else
                $notifica = $request->input('notificacion');


            $empresa = DB::table('empresas')
                      ->select('id','slug')
                      ->where('slug',session('slugEmpresa'))
                      ->first();

            $dt = Carbon::now();
            $passTmp = Str::random(10);
            $lider_definido = "NO_APLICA";

            if ($request->input('herramienta_id') == "7" )
                $lider_definido = "NO";

                $campana = Campana::create([
                'slug'                  => $dt->timestamp,
                'empresa_id'            => $empresa->id,
                'herramienta_id'        => $request->input('herramienta_id'),
                'descripcion'           => strtoupper($request->input('descripción')),
                'f_creación'            => Carbon::now(),
                'usuario_crea'          => Auth::user()->email,
                'estado'                => 'NUEVA',
                'tipo'                  => $request->input('tipo'),
                'capacitacion'          => $capacitacion,
                'carreras'              => $carrera,
                'demo'                  => $demo,
                'resultado_visible'     => $visualiza,
                'notificar_resultados'  => $notifica,
                'lider_definido'        => $lider_definido,
                 ]);


                if ($campana->estado == "NUEVA" && $campana->tipo == "EMPRESA" && $campana->demo == "NO")
                {

                    $personasEmpresa = DB::table('personas')
                        ->where('id_empresa',$empresa->id)
                        ->where('estado','ACTIVO')
                        ->select('personas.*')
                        ->get();

                        foreach($personasEmpresa as $persona)
                        {
                            $dt = Carbon::now();
                            Evaluacion::create([
                                'slug'              => 'e'.Str::random(4).$dt->timestamp,
                                'persona_id'        => $persona->id,
                                'herramienta_id'    => $campana->herramienta_id,
                                'campana_id'        => $campana->id,
                                'estado'            => 'PENDIENTE',
                                'ruta'              => '/',
                                ]);
                        }

                        $cntEvaluaciones = DB::table('evaluaciones')
                        ->where('campana_id','=',$campana->id)
                        ->count();

                        DB::table('campanas')
                        ->where('slug', $campana->slug)
                        ->update(['participantes' => $cntEvaluaciones,
                                'estado' => 'PROCESO']);
                    }

            Log::create(['tipo' => 'Campana','descripcion'   => 'Campaña registrada correctamente','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => $empresa->id ]);
            Session::flash('message','Campaña registrada correctamente');
            return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);
        }
        return redirect('/home');
    }

    public function copiarCampana($slugCampana)
    {
        if (auth()->user()->can('crear-campana'))
        {


            $campanaCopia = DB::table('campanas')
                      ->select('campanas.*')
                      ->where('slug',$slugCampana)
                      ->first();

            $empresa = DB::table('empresas')
            ->select('slug')
            ->where('id',$campanaCopia->empresa_id)
            ->first();

            $dt = Carbon::now();
            $passTmp = Str::random(10);

            $campana = Campana::create([
                'slug'              => 'cpc'. $dt->timestamp,
                'empresa_id'        => $campanaCopia->empresa_id,
                'herramienta_id'    => $campanaCopia->herramienta_id,
                'descripcion'       => $campanaCopia->descripcion . '(copia)',
                'f_creación'        => Carbon::now(),
                'usuario_crea'      => Auth::user()->email,
                'estado'            => 'PROCESO',
                'tipo'              => $campanaCopia->tipo,
                'capacitacion'      => $campanaCopia->capacitacion
                 ]);

                if ($campana->id > 0);
                {
                    $personasCampana = DB::table('personas')
                    ->join('evaluaciones','personas.id', '=' ,'evaluaciones.persona_id' )
                    ->where('evaluaciones.campana_id',$campanaCopia->id)
                    ->select('personas.id')
                    ->get();

                    foreach($personasCampana as $persona)
                    {
                        $dt = Carbon::now();
                        Evaluacion::create([
                            'slug'              => 'evc'.Str::random(5).$dt->timestamp,
                            'persona_id'        => $persona->id,
                            'herramienta_id'    => $campana->herramienta_id,
                            'campana_id'        => $campana->id,
                            'estado'            => 'PENDIENTE',
                            'ruta'              => '/',
                            ]);
                    }

                    $cntEvaluaciones = DB::table('evaluaciones')
                    ->where('campana_id','=',$campana->id)
                    ->count();

                    DB::table('campanas')
                    ->where('slug', $campana->slug)
                    ->update(['participantes' => $cntEvaluaciones,
                    'estado' => 'PROCESO']);
                }


            Log::create(['tipo' => 'Campana', 'descripcion' => 'Campaña copiada correctamente', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
            Session::flash('message','Campaña copiada correctamente');
            return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);
        }
        return redirect('/empresa');


    }

    public function crearCampanas($slugEmpresa)
    {
        if (auth()->user()->can('crear-campana'))
        {

            $herramientas = DB::table('herramientas')
                      ->orderBy('nombre')
                      ->select('nombre','id')
                      ->where('estado','ACTIVO')
                      ->get();

            $herramientas = $herramientas->pluck('nombre', 'id')->toArray();

            session(['slugEmpresa' => $slugEmpresa]);

            return view('campanas.crear',['slugEmpresa' => $slugEmpresa,
                                           'herramientas' => $herramientas,
                                           'rol' => Auth::user()->rol
                                        ]);
        }
        return redirect('/home');
    }

    public function eliminarCampana($slugCampana)
    {
        $campana = DB::table('campanas')
                      ->select('campanas.*')
                      ->where('slug',$slugCampana)
                      ->first();

        $empresa = DB::table('empresas')
            ->where('id','=',$campana->empresa_id)
            ->select('slug')
            ->first();

        if (auth()->user()->can('crear-campana'))
        {
            if (($campana->estado == 'PROCESO' || $campana->estado == 'NUEVA') && $campana->participantes == 0)
            {
                DB::table('campanas')->where('slug', $slugCampana)->delete();
                Log::create(['tipo' => 'Campana', 'descripcion' => 'Campaña eliminada correctamente', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id ]);
                Session::flash('message','Campaña eliminada correctamente');
                return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);
            }
            else
            {
                $cntEvaluaciones = DB::table('evaluaciones')
                ->where('campana_id',$campana->id)
                ->where('estado','PENDIENTE')
                ->count();

                if ($campana->participantes == $cntEvaluaciones)
                {
                    DB::table('campanas')->where('slug', $slugCampana)->delete();
                    Log::create(['tipo' => 'Campana', 'descripcion' => 'Campaña eliminada correctamente', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
                    Session::flash('message','Campaña eliminada correctamente');
                    return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);
                }
                else
                {
                    Session::flash('message-error','No se puede eliminar la campaña, existen evaluaciones en proceso');
                    return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);
                }
            }
        }

        return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]);


    }

    public function listarCampanas($slugEmpresa)
    {
        $empresa = DB::table('empresas')
        ->where('slug','=',$slugEmpresa)
        ->select('id','ruc','nombre','ciudad','representante','telefono','slug','estado')
        ->first();

        $campanas = DB::table('campanas')
        ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
        ->where('campanas.empresa_id','=',$empresa->id)
        ->select('campanas.*','herramientas.nombre as herramienta',
                'herramientas.slug as herramienta_slug', 'campanas.lider_definido as lider_definido')
        ->orderBy('id', 'DESC')
        ->get();


        if(auth()->user()->can('crear-campana'))
        {
            return view('campanas.listar',['empresa' => $empresa,'campanas' => $campanas]);
        }
        if(auth()->user()->can('revisar-campanas'))
        {
            return view('campanas.lista_revisor',['empresa' => $empresa,'campanas' => $campanas]);
        }

        return redirect('/home');

    }
}
