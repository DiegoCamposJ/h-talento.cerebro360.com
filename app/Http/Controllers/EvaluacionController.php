<?php

namespace App\Http\Controllers;

use App\Evaluacion;
use App\Persona;
use App\Log;
use App\PersonasCargas;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use App\Exports\ResultadosExport;
use App\Imports\EvaluacionesImport;
use App\Traits\PersonaTrait;
use App\Traits\EvaluacionTrait;
use App\Traits\AdminEvaluacionTrait;

use App\Traits\ReporteQuadTrait;
use App\Traits\ReporteQuadcitoTrait;
use App\Traits\ReporteQuadcitov2Trait;
use App\Traits\ReporteQuadEjecutivoTrait;
use App\Traits\ReporteQuadCargoTrait;
use App\Traits\ReporteQuadDemoTrait;
use App\Traits\InformeQuadTrait;
use App\Traits\ReporteQuadAwakeTrait;
use App\Traits\ReporteQuadLEPTrait;


class EvaluacionController extends Controller
{

    use EvaluacionTrait;

    use PersonaTrait;
    use ReporteQuadTrait;
    use ReporteQuadcitoTrait;
    use ReporteQuadcitov2Trait;
    use ReporteQuadEjecutivoTrait;
    use ReporteQuadCargoTrait;
    use ReporteQuadDemoTrait;
    use InformeQuadTrait;
    use ReporteQuadAwakeTrait;
    use ReporteQuadLEPTrait;

    use AdminEvaluacionTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        //if (Auth::check()){
             $evaluaciones = DB::table('evaluaciones')
                ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
                ->select('personas.identificacion','personas.nombre','personas.apellido','personas.email',
                         'evaluaciones.id','evaluaciones.slug','evaluaciones.estado','evaluaciones.cliente')
                ->orderBy('evaluaciones.id', 'asc')
                ->get();

                return view('quad.listar_quad',['evaluaciones' => $evaluaciones]);
        // }
        //return redirect('/login');
    }

    public function show($slug)
    {
        $evaluacion = DB::table('evaluaciones')
            ->join('campanas', 'campanas.id', '=', 'evaluaciones.campana_id')
            ->where('evaluaciones.slug','=',$slug)
            ->select('evaluaciones.id','evaluaciones.herramienta_id','campanas.carreras','campanas.demo', 'campanas.b4l', 'campanas.empresa_id' )
            ->first();
            //dd($evaluacion);

        return view('quad.panel_seleccion',['slugEvaluacion' => $slug, 'evaluacion' => $evaluacion]);
    }

    public function tipoReporteQUAD($slugEvaluacion,$tipoReporte)
    {
        $evaluacion = DB::table('evaluaciones')
            ->join('campanas', 'campanas.id', '=', 'evaluaciones.campana_id')
            ->where('evaluaciones.slug','=',$slugEvaluacion)
            ->select('evaluaciones.*','campanas.carreras','campanas.demo', 'campanas.b4l')
            ->first();

        switch ($tipoReporte)
        {
            case 1:
                $vista = $this->reporteQUAD($evaluacion->id);
                return $vista;
                break;
            case 2:
                $vista = $this->reporteQUADEJE($evaluacion->id);
                return $vista;
                break;
            case 3:
                $vista = $this->reporteDEMO($evaluacion->id);
                return $vista;
                break;
            case 4:
                $vista = $this->reporteQUADCITO($evaluacion->id);
                return $vista;
                break;
            case 5:
                $vista = $this->reporteQUADCARGO($evaluacion->id);
                return $vista;
                break;
            case 6:
                $vista = $this->reporteQUADCITOv2($evaluacion->id);
                return $vista;
                break;
            case 7:
                $vista = $this->informeQUAD($evaluacion->id);
                return $vista;
                break;
            case 8:
                $vista = $this->resumenQUAD($evaluacion->id);
                return $vista;
                break;

            case 9:
                $vista = $this->lepQUAD($evaluacion->id);
                return $vista;
                break;

        }
        return redirect('/home');

    }

    public function reiniciarEvaluacion($slugEvaluacion)
    {
        if(auth()->user()->can('crear-campana'))
        {
            $evaluacion = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', '=', 'campanas.id')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->where('evaluaciones.slug','=',$slugEvaluacion)
            ->select('evaluaciones.slug as slugEvaluacion','campanas.slug as CampanaSlug','campanas.descripcion as Campana', 'personas.nombre as Nombre', 'personas.apellido as Apellido')
            ->first();

            return view('evaluaciones.reiniciar',['evaluacion' => $evaluacion]);
        }
        return redirect('/home');
    }

    public function edit($slugEvaluacion)
    {
        if(auth()->user()->can('crear-campana'))
        {
            $evaluacion = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', '=', 'campanas.id')
            ->where('evaluaciones.slug','=',$slugEvaluacion)
            ->select('evaluaciones.id','campanas.slug as slugCampana')
            ->first();


            //dd($evaluacion);

            $this->reiniciarEvaluacionId($evaluacion->id);

            $vista = $this->evaluacionesCampania($evaluacion->slugCampana);
            Session::flash('message','Evaluación reiniciada correctamente');
            return $vista;
        }

        return redirect('/home');
    }

    public function update(Request $request, $slugEvaluacion)
    {
        //dd($slugEvaluacion);

        if(auth()->user()->can('crear-campana'))
        {
            $evaluacion = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', '=', 'campanas.id')
            ->where('evaluaciones.slug','=',$slugEvaluacion)
            ->select('evaluaciones.id','campanas.slug as slugCampana')
            ->first();

            //dd($evaluacion);

            $this->reiniciarEvaluacionId($evaluacion->id);
            $vista = $this->evaluacionesCampania($evaluacion->slugCampana);
            //dd($vista);
            Session::flash('message','Evaluación reiniciada correctamente');
            return $vista;

        }
        return redirect('/home');
    }

    //Descarga resultados excel
    public function resultadosXLS($campanaSlug)
    {
        $campana = DB::table('campanas')
        ->where('campanas.slug','=',$campanaSlug)
        ->select('campanas.*')
        ->first();

        session(['campanaSlug' => $campanaSlug]);
        Log::create(['tipo' => 'Campana', 'descripcion' => 'Campaña descargada correctamente', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => $campana->empresa_id ]);

        return Excel::download(new ResultadosExport, $campana->descripcion . '.xlsx');

    }

   public function evaluacionQuad()
    {
        try{

            $user = auth()->userOrFail();

            if (isset($user))
            {
                $evaluacion = Evaluacion::
                                where('persona_id', $user->id)
                                ->where('estado','PROCESO')
                                ->count();

                if($evaluacion > 0)
                {
                    $rutaQuad = Evaluacion::select('ruta')
                            ->where('persona_id', $user->id)
                            ->where('estado','PROCESO')
                            ->get();

                    return response()->json([
                    'ok' => true,
                    'mensaje' =>'Evaluación en proceso',
                    'ruta' =>$rutaQuad[0]->ruta,
                    ]);
                }
                else
                {
                    return response()->json([
                        'ok' => true,
                        'mensaje' => 'Evaluación en proceso',
                        'ruta' => '/',
                        ]);
                }
            }
            else{

                return response()->json([
                    'ok' => false,
                    'error' => 'sin usuario ',
                    'ruta' => 'login',
                ]);
            }

        }
        catch(\Exception $ex)
        {
            return response()->json([
                'ok' => false,
                'error' => $ex->getMessage(),
                'ruta' => 'login',
            ]);
        }
    }

    public function listarEvaluaciones($slugCampana)
    {
        if(auth()->user()->can('crear-campana') || auth()->user()->can('revisar-campanas'))
        {
            $vista = $this->evaluacionesCampania($slugCampana);
            return $vista;
        }
        //abort(403);
        return redirect('/home');
    }

    public function listarCampanasVincular($slugCampana)
    {


        if(auth()->user()->can('crear-campana') || auth()->user()->can('revisar-campanas'))
        {
            $vista = $this->vincularCampania($slugCampana);
            return $vista;
        }
        return redirect('/home');
    }


    public function evaluacionesTodaEmpresa($slugCampana)
    {

         if(auth()->user()->can('crear-campana'))
         {
            $campana = DB::table('campanas')
            ->where('campanas.slug',$slugCampana)
            ->select('campanas.*')
            ->first();

            $personasEmpresa = DB::table('personas_cargas')
            ->where('id_campana',$campana->id)
            ->select('personas_cargas.*')
            ->get();

            foreach($personasEmpresa as $persona)
            {
                $dt = Carbon::now();
                Evaluacion::create([
                    'slug'              => 'e'.Str::random(5).$dt->timestamp,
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
            ->where('slug', $slugCampana)
            ->update(['participantes' => $cntEvaluaciones,
                      'estado' => 'PROCESO']);


            $empresa = DB::table('empresas')
            ->where('id','=',$campana->empresa_id)
            ->select('empresas.*')
            ->first();


            Session::flash('message',$cntEvaluaciones . ' Evaluaciones registradas correctamente');
            return redirect()->action(
                [CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]
            );


         }
         return redirect('/home');
    }

    //--- Crea evaluación batch con usuarios validados 18072021
    public function evaluacionesBatch($slugCampana)
    {
         if(auth()->user()->can('crear-campana'))
         {
            $campana = DB::table('campanas')
            ->where('campanas.slug',$slugCampana)
            ->select('campanas.*')
            ->first();

            DB::table('campanas_batch')->insert([
                'campana_id'             => $campana->id,
                'estado'                 => 'CREADA',
                'total_evaluaciones'     => $campana->participantes,
                'total_creadas'          => 0,
                'fecha_creacion'        => Carbon::now(),
            ]);

            $personasBatch = DB::table('personas_cargas')
            ->where('id_campana',$campana->id)
            ->select('personas_cargas.*')
            ->get();

            foreach($personasBatch as $personaBat)
            {
                $dt = Carbon::now();
                $passTmp = $this->generarClave();

                $persona=Persona::create([
                    'identificacion'        => $personaBat->identificacion,
                    'slug'                  => Str::random(5).$dt->timestamp,
                    'id_empresa'            => $campana->empresa_id,
                    'nombre'                => strtoupper($personaBat->nombre),
                    'apellido'              => strtoupper($personaBat->apellido),
                    'sexo'                  => strtoupper($personaBat->sexo),
                    'email'                 => trim($personaBat->email),
                    'password'              => Hash::make($passTmp),
                    'pass'                  => $passTmp,
                 // 'estado'                => 'PROCESO',
                    'estado'                => 'ACTIVO',
                    'acceso_capacitacion'   => $campana->capacitacion,
                ]);

                Evaluacion::create([
                    'slug'              => 'e'.Str::random(5).$dt->timestamp,
                    'persona_id'        => $persona->id,
                    'herramienta_id'    => $campana->herramienta_id,
                    'campana_id'        => $campana->id,
                    'estado'            => 'PENDIENTE',
                    'ruta'              => '/',
                    'tipo_creacion'     => 'BATCH',
                    'preguntas_creadas' => 'NO'
                     ]);

            }


            $cntEvaluaciones = DB::table('evaluaciones')
            ->where('campana_id','=',$campana->id)
            ->count();

            DB::table('campanas')
            ->where('slug', $slugCampana)
            ->update(['participantes' => $cntEvaluaciones,
                      'estado' => 'PROCESO']);


            $empresa = DB::table('empresas')
            ->where('id','=',$campana->empresa_id)
            ->select('empresas.*')
            ->first();


            Session::flash('message',$cntEvaluaciones . ' Evaluaciones registradas correctamente');

            return redirect()->action(
                [CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]
            );


         }
         return redirect('/home');
    }

    public function confirmaNotificacion($slugCampana)
    {
        $campana = DB::table('campanas')
            ->join('empresas', 'campanas.empresa_id', '=', 'empresas.id')
            ->where('campanas.slug','=',$slugCampana)
            ->select('campanas.slug','campanas.descripcion','empresas.nombre as empresa_nombre', 'empresas.slug as empresa_slug')
            ->first();


        return view('evaluaciones.notificar',['campana' => $campana]);
    }

    public function crearNoty(Request $request,$slugCampana)
    {
        $campana = DB::table('campanas')
            ->join('empresas', 'campanas.empresa_id', '=', 'empresas.id')
            ->where('campanas.slug','=',$slugCampana)
            ->select('campanas.slug','campanas.descripcion',
                     'empresas.nombre as empresa_nombre', 'empresas.slug as empresa_slug',
                     'campanas.herramienta_id')
            ->first();

         $personas = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', '=', 'campanas.id')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->where('campanas.slug','=',$slugCampana)
            ->select('evaluaciones.id','evaluaciones.persona_id', 'personas.nombre', 'personas.apellido' ,'personas.pass','personas.email', 'personas.notificado', 'personas.id as persona_id' )
            ->get();

        //dd($personas);


        foreach($personas as $persona)
        {
            $details = [
                'nombre'    => $persona->nombre . ' ' . $persona->apellido,
                'password'  => $persona->pass,
                'email'     => trim($persona->email)
            ];

            if ($campana->herramienta_id == 7) {
                \Mail::to(strtolower($persona->email))->send(new \App\Mail\PersonaLEP($details));
            } else {
                \Mail::to(strtolower($persona->email))->send(new \App\Mail\PersonaCreada($details));
            }

                //\Mail::to(strtolower($persona->email))->send(new \App\Mail\PersonaCreada($details));

            DB::table('personas')
                            ->where('id', $persona->id)
                            ->update([ 'notificado' =>  2]);

        }

        $descripcion = 'Notificaciones masivas enviadas a las personas de la campaña: '. $campana->descripcion . ' - Empresa: '. $campana->empresa_nombre;



        Log::create([
            'tipo'          => 'Notificacion',
            'descripcion'   => $descripcion,
            'usuario_crea'  => Auth::user()->email,
            'ip'            => \Request::ip(),
            'id_empresa'    => Auth::user()->empresa_id
        ]);

        //Session::flash('message','Campaña registrada correctamente');

        Session::flash('message', $descripcion);
        return redirect()->action([CampanaController::class, 'listarCampanas'], ['slug' => $campana->empresa_slug]);

        // Session::flash('message', $descripcion);
        // return redirect()->route('listarcampanas', [$campana->empresa_slug]);

    }

    //--- Crea Nuevos password - Caso Pfizer
    public function crearPasswords($slugCampana)
    {

         if(auth()->user()->can('crear-campana'))
         {

            $campana = DB::table('campanas')
            ->where('campanas.slug','=',$slugCampana)
            ->select('campanas.*')
            ->first();



            $personas = DB::table('personas')
            ->where('id_empresa','=',$campana->empresa_id)
            ->where('notificado','=',0)
            ->select('personas.*')
            ->limit(25)
            ->get();

            $dt = Carbon::now();

            foreach($personas as $persona)
            {
                     $passTmp = "Pfz2#". Str::random(5);
                     DB::table('personas')
                     ->where('id', $persona->id)
                     ->update(['password' => Hash::make($passTmp),
                               'pass' => $passTmp,
                               'notificado' => 1
                               ]);

                    $details = [
                        'nombre'    => $persona->nombre,
                        'password'  =>  $passTmp,
                        'email'     => trim($persona->email)
                     ];


                    \Mail::to($persona->email)
                       //->bcc('marjorie.flores@cerebro360.com')
                        ->send(new \App\Mail\PasswordCreado($details));
            }




            $empresa = DB::table('empresas')
            ->where('id','=',$campana->empresa_id)
            ->select('empresas.*')
            ->first();


            Session::flash('message', ' Passwords Nuevos Creados');
            return redirect()->action(
                [CampanaController::class, 'listarCampanas'], ['slug' => $empresa->slug]
            );


         }
         return redirect('/home');
    }


    public function batchEvaluaciones($empresa_slug)
    {
        return view('evaluaciones.batch_personas',['empresa_slug' => $empresa_slug]);
    }

    //CARGA DESDE EXCEL
    public function procesarBatchEvaluaciones(Request $request,$campana_slug)
    {
        // $validatedData = $request->validate([
        //     'archivo' => ['required']
        // ]);


        $validatedData = $request->validate([
            'archivo'           => 'required',
            'nparticipantes'    => 'required|numeric|min:10|max:200',
        ]);

        $campana = DB::table('campanas')
            ->where('slug','=',$campana_slug)
            ->select('id','empresa_id','slug','descripcion')
            ->first();

        $result=PersonasCargas::where('id_campana',$campana->id)->delete();
        $file = $request->file('archivo');
        session(['campana_id' => $campana->id, 'nparticipantes' => (int)$request->input('nparticipantes')]);



        Excel::import(new EvaluacionesImport, $file);
        $this->validarBatch($campana->id);

        $cntErrores = DB::table('personas_cargas')
                ->where('id_campana', $campana->id)
                ->where('estado', 'ERROR')
                ->count();

        $personas = DB::table('personas_cargas')
                ->where('id_campana',$campana->id)
                ->get();

        $empresaNombre = DB::table('empresas')
                ->where('id',$campana->empresa_id)
                ->select('nombre')
                ->first();

        return view('evaluaciones.batch_listar',['errores'       => $cntErrores,
                                                'personas'      => $personas,
                                                'empresaNombre' => $empresaNombre->nombre,
                                                'campana_slug' => $campana->slug,
                                                'campana_descripcion' => $campana->descripcion
                                                ]);

        //Session::flash('message',$cntCarga. ' Personas cargadas correctamente');
        //return redirect('empresa');
    }


    public function eliminarEvaluacion($slugEvaluacion)
    {

        $persona = DB::table('personas')
        ->join('evaluaciones', 'personas.id', 'evaluaciones.persona_id')
        ->select('personas.id as persona_id',
                 'personas.slug as persona_slug',
                 'personas.nombre', 'personas.apellido',
                 'evaluaciones.campana_id as campana_id',
                 'evaluaciones.id as evaluacion_id')
        ->where('evaluaciones.slug', $slugEvaluacion)
        ->first();

        $campana = DB::table('campanas')
            ->where('id','=',$persona->campana_id)
            ->select('id','empresa_id','slug','descripcion')
            ->first();

        DB::table('preguntas')->where('evaluacion_id', $persona->evaluacion_id)->delete();
        DB::table('evaluaciones')->where('slug', $slugEvaluacion)->delete();

        Session::flash('message','Evaluación eliminada correctamente');
        Log::create(['tipo' => 'Evaluacion', 'descripcion' => 'Evaluacion personas id: '. $persona->persona_id .' eliminada', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

        return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana->slug]);

        //return redirect()->action([PersonaController::class, 'listarTest'], ['slugPersona' => $persona->persona_slug]);
    }

    public function liderEvaluacion($slugEvaluacion)
    {

        $persona = DB::table('personas')
        ->join('evaluaciones', 'personas.id', 'evaluaciones.persona_id')
        ->select('personas.id as persona_id',
                 'personas.slug as persona_slug',
                 'personas.nombre', 'personas.apellido',
                 'evaluaciones.campana_id as campana_id',
                 'evaluaciones.id as evaluacion_id')
        ->where('evaluaciones.slug', $slugEvaluacion)
        ->first();

        $campana = DB::table('campanas')
            ->where('id','=',$persona->campana_id)
            ->select('id','empresa_id','slug','descripcion')
            ->first();

        DB::table('campanas')
            ->where('slug', $campana->slug)
            ->update(['lider_definido' => 'SI']);

        DB::table('evaluaciones')
        ->where('slug', $slugEvaluacion)
        ->update(['lider' => 'SI']);


        // DB::table('preguntas')->where('evaluacion_id', $persona->evaluacion_id)->delete();
        // DB::table('evaluaciones')->where('slug', $slugEvaluacion)->delete();

        Session::flash('message','Lider de equipo asignado correctamente');
        Log::create(['tipo' => 'Evaluacion', 'descripcion' => 'Evaluacion personas id: '. $persona->persona_id .' eliminada', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

        return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana->slug]);
    }


}
