<?php

namespace App\Http\Controllers;

use App\Log;
use App\Persona;
use App\Empresa;
use App\Evaluacion;
use App\Pregunta;
use Illuminate\Http\Request;
use App\Http\Requests\CrearPersona;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PersonasImport;
use App\Traits\PersonaTrait;
use App\Traits\EvaluacionTrait;


class PersonaController extends Controller
{
    use PersonaTrait;
    use EvaluacionTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        return view('home');
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        $empresas = DB::table('empresas')
            ->select('empresas.*')
            ->where('slug', $id)
            ->first();

        $personas = DB::table('personas')
        ->select('personas.*')
        ->where('id_empresa', $empresas->id)
        ->orderBy('apellido','ASC')
        ->get();



        return view('personas.listar',['personas' => $personas,
                                       'empresa_slug' => $id,
                                       'empresaNombre' => $empresas->nombre,
                                       'visualizarPassword' => $empresas->pass_visible]);

    }

    public function edit($id)
    {

        $persona = DB::table('personas')
        ->select('personas.*')
        ->where('slug', $id)
        ->first();

        $empresas = DB::table('empresas')
            ->select('empresas.*')
            ->where('id', $persona->id_empresa)
            ->first();

        $departamentos = DB::table('departamentos')
            ->select('nombre','id')
            ->where('estado','ACTIVO')
            ->where('empresa_id',$empresas->id)
            ->orderBy('nombre')
            ->pluck('nombre', 'id');

        $departamentos->prepend('---SIN ASIGNAR---',0);

        if (auth()->user()->can('crear-campana'))
        {
            return view('personas.editar_persona',['persona' => $persona,'empresa_slug' => $empresas->slug,'departamentos'=>$departamentos]);
        }
        else
        {
            //TODO
            //Crear en Trit funciona para lectura de personas de una empresa y utilizarla en el
            //metodo show

            $empresas = DB::table('empresas')
            ->select('empresas.*')
            ->where('id', $persona->id_empresa)
            ->first();

            $personas = DB::table('personas')
            ->select('personas.*')
            ->where('id_empresa', $empresas->id)
            ->get();
            //->paginate(10);

            return view('personas.listar',['personas' => $personas,
                                        'empresa_slug' => $empresas->slug,
                                        'empresaNombre' => $empresas->nombre,
                                        'visualizarPassword' => $empresas->pass_visible]);
        }

    }

    public function listarTest($slug)
    {
        $persona = DB::table('personas')
        ->join('empresas', 'personas.id_empresa', 'empresas.id')
        ->select('personas.id as persona_id','personas.slug as persona_slug','personas.nombre', 'personas.apellido', 'empresas.nombre as empresa')
        ->where('personas.slug', $slug)
        ->first();

        $evaluaciones = DB::table('evaluaciones')
        ->join('campanas', 'evaluaciones.campana_id', 'campanas.id')
        ->join('herramientas', 'campanas.herramienta_id', 'herramientas.id')
        ->select('evaluaciones.slug', 'campanas.descripcion as campana',
                 'evaluaciones.estado', 'evaluaciones.f_inicio', 'evaluaciones.f_fin', 'herramientas.nombre as herramienta')
        ->where('evaluaciones.persona_id', $persona->persona_id)
        ->get();

        return view('personas.listar_test',['persona' => $persona,'evaluaciones' => $evaluaciones,]);
    }


    public function update(Request $request,$id)
    {
        $validatedData = $request->validate([
            'nombre'            => 'required|max:50',
            'apellido'            => 'required|max:50',
            'identificacion'    => 'required|max:13',
            //'email'             => 'required|email:rfc,dns',
            'email'             => 'required|max:55',
            'sexo'            => 'required|max:2',
            //'colaborador'            => 'required|max:2'

        ]);

        DB::table('personas')
                ->where('slug', $id)
                ->update([  'nombre'              => strtoupper($request->input('nombre')),
                            'apellido'            => strtoupper($request->input('apellido')),
                            'email'               => trim(strtolower($request->input('email'))),
                            //'password'          => Hash::make($request['password']),
                            'estado'              => $request->input('estado'),
                            'sexo'                => $request->input('sexo'),
                            'colaborador'         => $request->input('colaborador'),
                            'id_departamento'     => $request->input('id_departamento'),
                            'f_nacimiento'        => $request->input('f_nacimiento'),
                            'lider'               => $request->input('lider'),
                            'colaborador'         => 'SI',
                        ]);


                        $per = DB::table('personas')
                        ->select('personas.*')
                        ->where('slug', $id)
                        ->first();

                        $empresas = DB::table('empresas')
                        ->select('empresas.*')
                        ->where('id', $per->id_empresa)
                        ->first();

                        $personas = DB::table('personas')
                        ->select('personas.*')
                        ->where('id_empresa', $empresas->id)
                        ->get();
                        //->paginate(10);

                        Session::flash('message','Persona actualizada');
                        return view('personas.listar',['personas' => $personas,
                                                    'empresa_slug' => $empresas->slug,
                                                    'empresaNombre' => $empresas->nombre,
                                                    'visualizarPassword' => $empresas->pass_visible]);



    }

    public function crearPersona($campana_slug)
    {
        $empresa = DB::table('empresas')
        ->join('campanas', 'empresas.id', 'campanas.empresa_id')
        ->select('empresas.*', 'campanas.descripcion as campana')
        ->where('campanas.slug', $campana_slug)
        ->first();
        if ($empresa->estado == 'ACTIVO')
        {
            return view('personas.crear_persona',['campana_slug' => $campana_slug]);
        }
        return view('home');
    }

    public function asignarPersona($campana_slug)
    {
        $empresa = DB::table('empresas')
        ->join('campanas', 'empresas.id', 'campanas.empresa_id')
        ->select('empresas.*', 'campanas.descripcion as campana', 'campanas.id as campana_id')
        ->where('campanas.slug', $campana_slug)
        ->first();

        //dd( $empresa);

        if($empresa->estado == 'ACTIVO')
        {
                $evaluacionesActivas = DB::table('personas')
                ->select('personas.*')
                ->where('personas.id_empresa',$empresa->id)
                ->where('personas.estado','ACTIVO')
                ->get();

            return view('personas.asignar_lista',['campana_slug' => $campana_slug, 'personas' => $evaluacionesActivas, 'campana' => $empresa->campana]);
        }

        return view('home');
    }


    //GUARDO PERSONA, CREO EVALUACION EN LA CAMPANA SELECIONADA Y ENVIO EMAIL
    public function guardarPersona(CrearPersona $request, $campana_slug)
    {
        $dt = Carbon::now();
        $passTmp = $this->generarClave();

        $campana = DB::table('campanas')
            ->join('herramientas', 'campanas.herramienta_id', 'herramientas.id')
            ->select('campanas.*', 'herramientas.nombre as herramienta','herramientas.slug as herramienta_slug')
            ->where('campanas.slug', $campana_slug)
            ->where('campanas.estado', 'PROCESO')
            ->first();

        //dd($campana);



        $cntPersonaIdenti = DB::table('personas')
            ->where('identificacion', $request->input('identificacion'))
            ->count();

        $cntPersonaEmail = DB::table('personas')
            ->where('email', trim($request->input('email')))
            ->count();

        if ($cntPersonaIdenti == 0  && $cntPersonaEmail == 0)
        {
            $Persona=Persona::create([
                'identificacion'    => $request->input('identificacion'),
                'slug'              => Str::random(5).$dt->timestamp,
                'id_empresa'        => $campana->empresa_id,
                'nombre'            => strtoupper($request->input('nombre')),
                'apellido'          => strtoupper($request->input('apellido')),
                'sexo'              => $request->input('genero'),
                'email'             => trim($request->input('email')),
                'password'          => Hash::make($passTmp),
                'pass'              => $passTmp,
                'estado'            => 'ACTIVO',
            ]);

            Evaluacion::create([
                'slug'              => Str::random(4).$dt->timestamp,
                'persona_id'        => $Persona->id,
                'herramienta_id'    => $campana->herramienta_id,
                'campana_id'        => $campana->id,
                'estado'            => 'PENDIENTE',
                'ruta'              => '/',
                 ]);


            $cntEvaluaciones = DB::table('evaluaciones')
            ->where('campana_id','=',$campana->id)
            ->count();

            DB::table('campanas')
            ->where('id', $campana->id)
            ->update(['participantes' => $cntEvaluaciones]);

            $details = [
                'nombre'    => $Persona->nombre,
                'password'  =>  $passTmp,
                'email'     => trim($Persona->email)
            ];

            if ($campana->capacitacion == 0)
            {
                if ($campana->herramienta_slug == 'LEP2025')
                    \Mail::to($Persona->email)->send(new \App\Mail\PersonaLEP($details));
                else
                    \Mail::to($Persona->email)->send(new \App\Mail\PersonaCreada($details) );
            }
            else
                \Mail::to($Persona->email)->send(new \App\Mail\PersonaCreadaCapacitacion($details));

            Session::flash('message','Evaluación registrada correctamente');
            return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);

        }
        else
        {
            Session::flash('message-error','La persona ya se encuentra registrada en el sistema, por favor seleccionela de la siguiente lista');

            return redirect()->action([PersonaController::class, 'asignarPersona'], ['slugCampana' => $campana_slug]);
        }
    }

    //GUARDO PERSONA Y CREO EVALUACION EN LA CAMPANA SELECIONADA
    public function guardarPersonaAsignada ($campana_slug,$persona_slug)
    {

        $dt = Carbon::now();

        $per = DB::table('personas')
                ->select('personas.*')
                ->where('slug', $persona_slug)
                ->first();

        $campana = DB::table('campanas')
            ->select('campanas.*')
            ->where('slug', $campana_slug)
            ->where('estado', 'PROCESO')
            ->first();


        $cntEvaluaciones = DB::table('evaluaciones')
        ->where('campana_id', $campana->id)
        ->where('persona_id', $per->id)
        ->count();

        if($cntEvaluaciones == 0)
        {
            DB::table('personas')
            ->where('slug', $persona_slug)
            ->update(['acceso_capacitacion' => $campana->capacitacion]);



            Evaluacion::create([
                'slug'              => Str::random(4).$dt->timestamp,
                'persona_id'        => $per->id,
                'herramienta_id'    => $campana->herramienta_id,
                'campana_id'        => $campana->id,
                'estado'            => 'PENDIENTE',
                'ruta'              => '/',
                ]);

             $cntEvaluaciones = DB::table('evaluaciones')
             ->where('campana_id','=',$campana->id)
             ->count();



             DB::table('campanas')
             ->where('id', $campana->id)
             ->update(['participantes' => $cntEvaluaciones]);

             Session::flash('message','Evaluación registrada correctamente');

             $details = [
                'nombre'    => $per->nombre,
                'password'  => $per->pass,
                'email'     => trim($per->email)
            ];

            if($campana->herramienta_id == 7)
            {
                \Mail::to($per->email)->send(new \App\Mail\PersonaLEP($details));
            }
            else
            {
                \Mail::to($per->email)->send(new \App\Mail\PersonaCreada($details));
            }

                //\Mail::to(strtolower($per->email))->send(new \App\Mail\PersonaCreada($details));


            return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);
        }
        else
        {
            Session::flash('message-error','La persona ya se encuentra registrada en esta campaña');
            return redirect()->route('asignarPersona', [$campana_slug]);
        }

        return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);

    }

    //GUARDO PERSONA Y CREO EVALUACION EN LA CAMPANA SELECIONADA 2
    public function guardarPersonaAsignada2($campana_slug, $persona_slug)
    {
        $dt = Carbon::now();
        $passTmp = $this->generarClave();

        $persona = DB::table('personas')
                ->select('personas.*')
                ->where('slug', $persona_slug)
                ->first();

        $campana = DB::table('campanas')
        ->select('campanas.*')
        ->where('slug', $campana_slug)
        //->where('estado', 'PROCESO')
        ->first();

        $maxId = Evaluacion::where('persona_id', $persona->id)
                            ->where('estado', 'FINALIZADA')
                            ->where('herramienta_id', $campana->herramienta_id)
                            ->max('id');
        $maxId = $maxId ?? 0;

        if ($maxId > 0)
        {

            $cntEvaluaciones = DB::table('evaluaciones')
            ->where('campana_id', $campana->id)
            ->where('persona_id', $persona->id)
            ->count();

            if($cntEvaluaciones == 0)
            {
                $ultimaEvaluacion = Evaluacion::where('persona_id', $persona->id)
                ->where('estado', 'FINALIZADA')
                ->latest()
                ->first();

                //dd($ultimaEvaluacion);

                if ($ultimaEvaluacion) {
                    $nuevaEvaluacion = $ultimaEvaluacion->replicate();
                    $nuevaEvaluacion->slug = $ultimaEvaluacion->slug .'2'; // Modifica algún campo
                    $nuevaEvaluacion->campana_id = $campana->id; // Modifica algún campo
                    $nuevaEvaluacion->save();

                    $preguntas = $ultimaEvaluacion->preguntas;

                    //dd($preguntas);


                    foreach ($preguntas as $pregunta) {
                        $nuevaPregunta = $pregunta->replicate(); // Clona la pregunta
                        $nuevaPregunta->slug = $pregunta->slug .'2'; // Modifica algún campo
                        $nuevaPregunta->evaluacion_id = $nuevaEvaluacion->id; // Modifica algún campo
                        $nuevaPregunta->save(); // Guarda la nueva pregunta
                    }

                    Session::flash('message','Participante asignado correctamente a la campaña v1');

                    //dd($nuevaEvaluacion,'nuevaEvaluacion');
                }

                Session::flash('message','Participante asignado correctamente a la campaña');


                Session::flash('message','Participante asignado correctamente  a la campaña');
                //return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);
            }
            else
            {
                Session::flash('message-error','El participante ya se encuentra registrado en esta campaña');
                return redirect()->route('asignarPersona', [$campana_slug]);
            }

        }
        else
        {
            Session::flash('message-error','El participante no cuenta con un test con estado FINALIZADO que pueda ser agregado a la campaña, por favor utiliza la opción de Nuevo Test');
            return redirect()->route('asignarPersona', [$campana_slug]);
        }



        return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);

    }

    //ASIGNA PERSONA AL CARGO
    public function asignarPersonaCargo($campana_slug, $persona_slug)
    {

        // $dt = Carbon::now();
        // $passTmp = $this->generarClave();

        $per = DB::table('personas')
                ->select('personas.*')
                ->where('slug', $persona_slug)
                ->first();

        $campana = DB::table('campanas')
            ->select('campanas.*')
            ->where('slug', $campana_slug)
            ->first();


        $cntEvaluaciones = DB::table('evaluaciones')
        ->where('campana_id', $campana->id)
        ->where('persona_id', $per->id)
        ->count();

        if($cntEvaluaciones == 0)
        {

             $IdEvaluacion = DB::table('evaluaciones')
             ->where('persona_id',$per->id)
             ->where('estado','FINALIZADA')
             ->where('herramienta_id',1)
             ->max('id');

             DB::table('evaluaciones')
             ->where('id', $IdEvaluacion)
             ->update(['campana_id' => $campana->id]);

             $evaluacion = DB::table('evaluaciones')
            ->select('evaluaciones.*')
            ->where('id',$IdEvaluacion)
            ->first();

             $this->porcentajeCargo($evaluacion,$campana);

            Session::flash('message','Participante asignado correctamente  a la campaña');
            return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);
        }
        else
        {
            Session::flash('message-error','El participante ya se encuentra registrado en esta campaña');
            return redirect()->route('asignarPersona', [$campana_slug]);
        }

        return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana_slug]);

    }

    public function batchPersonas($empresa_slug)
    {
        //Se comento se hihabilita carga batch en esta vista, la carga se lo hace en las campanas
        //return view('personas.batch_personas',['empresa_slug' => $empresa_slug]);
        return view('home');
    }

    //CARGA DESDE EXCEL
    public function procesarBatch(Request $request,$empresa_slug)
    {
        $validatedData = $request->validate([
            'archivo' => ['required'],
        ]);

        $empresa = DB::table('empresas')
            ->where('slug','=',$empresa_slug)
            ->select('id')
            ->first();

        $file = $request->file('archivo');

        session(['empresa_id' => $empresa->id]);


        Excel::import(new PersonasImport, $file);

        $cntCarga = DB::table('personas')
                ->where('id_empresa', session('empresa_id'))
                ->where('estado', 'PROCESO')
                ->count();

        //notify()->success($cntCarga. ' Personas cargadas correctamente');
        Session::flash('message',$cntCarga. ' Personas cargadas correctamente');
        return redirect('empresa');
    }

    public function formPassword()
    {

        $passTemp = '';
        if (is_null(auth()->user()))
            return redirect('/');
        else
            return view('usuarios.cambio_password',['passTemp' => $passTemp]);
    }


    public function cambioPassword(Request $request)
    {

        if (is_null(auth()->user()))
            return redirect('/');
        else
            {
                if($request['password'] == $request['password_confirmation'])
                {
                    $validacionClave = $this->validarClave($request['password']);
                    if($validacionClave == 'OK')
                    {
                        Session::flash('message','Clave actualizada correctamente');
                        return redirect('home');
                    }
                    else
                    {
                        Session::flash('message-error',$validacionClave);

                        $passTemp = $request['password'];
                        return view('usuarios.cambio_password',['passTemp' => $passTemp]);

                    }

                }
                else
                    Session::flash('message-error','La confirmación de la contraseña no es correcta');
                    return redirect('formClaveUsuario');

            }

    }

     //asigna nuevo password y envia email
     public function enviarPassword($evaluacion_slug)
     {

        if (auth()->user()->can('crear-empresa'))
        {
            $dt = Carbon::now();
            $passTmp = $this->generarClave();

            $persona = DB::table('personas')
            ->join('evaluaciones', 'personas.id', 'evaluaciones.persona_id')
            ->select('personas.*','evaluaciones.campana_id','evaluaciones.cnt_email')
            ->where('evaluaciones.slug', $evaluacion_slug)
            ->first();

            $campana = DB::table('campanas')
                ->where('campanas.id',$persona->campana_id)
                ->select('campanas.*')
                ->first();

            DB::table('personas')
            ->where('email', $persona->email)
            ->update(['password' => Hash::make($passTmp),
                    'pass' => $passTmp,
                    'f_cambio_password' => Carbon::now()
                    ]);

            DB::table('evaluaciones')
            ->where('slug', $evaluacion_slug)
            ->update(['cnt_email' =>  ($persona->cnt_email + 1) ]);

            $details = [
                'nombre'    => $persona->nombre,
                'password'  =>  $passTmp,
                'email'     => trim($persona->email)
            ];


            if ($campana->capacitacion == 0)
            {
                \Mail::to($persona->email)->send(new \App\Mail\PersonaCreada($details));
            }
            else
            {
                \Mail::to($persona->email)->send(new \App\Mail\PersonaCreadaCapacitacion($details));
            }
            Log::create(['tipo' => 'Password', 'descripcion' => 'Password reenviado '. $persona->email, 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
            Session::flash('message','Password enviado correctamente');
            return redirect()->action([EvaluacionController::class, 'listarEvaluaciones'], ['slug' => $campana->slug]);
        }
     }

    public function personasActivas()
    {
        if (auth()->user()->can('crear-usuario'))
        {
            $personas = DB::table('personas')
                ->join('empresas', 'personas.id_empresa', '=', 'empresas.id')
                ->where('personas.estado', 'ACTIVO')
                ->select(
                    'personas.slug',
                    'personas.estado',
                    'personas.identificacion',
                    'personas.apellido',
                    'personas.nombre',
                    'personas.email',
                    'empresas.nombre as empresa'
                )
                ->orderBy('personas.apellido')
                ->get();

            return view('personas.listar_personas', ['personas' => $personas]);
        }

        return view('home');
    }

    public function editarPersona($slug)
    {
        if (auth()->user()->can('crear-usuario')) {
            $persona = DB::table('personas')
                ->where('slug', $slug)
                ->first();

            $empresas = DB::table('empresas')
                ->orderBy('nombre')
                ->select('nombre', 'id')
                ->pluck('nombre', 'id');

            return view('personas.editar_persona_admin', [
                'persona' => $persona,
                'empresas' => $empresas,
            ]);
        }

        return view('home');
    }

    public function actualizarPersona(Request $request, $slug)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|max:50',
            'apellido' => 'required|max:50',
            'identificacion' => 'required|max:13',
            'email' => 'required|max:55',
            'empresa_id' => 'required',
            'estado' => 'required',
        ]);

        $persona = DB::table('personas')->where('slug', $slug)->first();

        DB::table('personas')
            ->where('slug', $slug)
            ->update([
                'nombre' => strtoupper($request->input('nombre')),
                'apellido' => strtoupper($request->input('apellido')),
                'identificacion' => $request->input('identificacion'),
                'email' => trim(strtolower($request->input('email'))),
                'id_empresa' => $request->input('empresa_id'),
                'estado' => $request->input('estado'),
            ]);

        Session::flash('message', 'Persona actualizada');
        Log::create(['tipo' => 'Persona', 'descripcion' => 'Persona id: ' . $persona->id . ' - ' . $persona->apellido . ' ' . $persona->nombre .', información actualizada', 'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

        return redirect()->route('personas.activas');
    }

    public function evaluacionesPersona($slug)
    {
        $persona = DB::table('personas')
            ->join('empresas', 'personas.id_empresa', 'empresas.id')
            ->select(
                'personas.id as persona_id',
                'personas.slug as persona_slug',
                'personas.nombre',
                'personas.apellido',
                'empresas.nombre as empresa'
            )
            ->where('personas.slug', $slug)
            ->first();

        $evaluaciones = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', 'campanas.id')
            ->join('herramientas', 'campanas.herramienta_id', 'herramientas.id')
            ->select(
                'evaluaciones.slug',
                'campanas.descripcion as campana',
                'evaluaciones.estado',
                'evaluaciones.f_inicio',
                'evaluaciones.f_fin',
                'herramientas.nombre as herramienta'
            )
            ->where('evaluaciones.persona_id', $persona->persona_id)
            ->get();


            //dd($evaluaciones);

        return view('personas.listar_evaluaciones', [
            'persona' => $persona,
            'evaluaciones' => $evaluaciones,
        ]);
    }




}
