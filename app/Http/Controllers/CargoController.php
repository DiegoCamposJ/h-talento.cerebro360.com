<?php

namespace App\Http\Controllers;

use App\Cargo;
use App\Persona;
use App\EvaluacionB4L;
use Illuminate\Http\Request;
//use App\Evaluacion;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Traits\PersonaTrait;
use App\Traits\CargoTrait;




class CargoController extends Controller
{
    use PersonaTrait;
    use CargoTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return redirect('/home');
    }

    public function crearCargo($slugEmpresa)
    {
        if (auth()->user()->can('crear-cargo'))
        {
            $empresa = DB::table('empresas')
            ->where('slug','=',$slugEmpresa)
            ->select('id','nombre','slug')
            ->first();

            $niveles = DB::table('listas')
                      ->select('descripcion','valor')
                      ->where('estado','ACTIVO')
                      ->where('tipo','NIVEL_CARGO')
                      ->orderBy('id')
                      ->pluck('descripcion', 'valor');

            $areast = DB::table('departamentos')
                      ->select('nombre','id')
                      ->where('estado','ACTIVO')
                      ->where('empresa_id',$empresa->id)
                      ->orderBy('nombre')
                      ->pluck('nombre', 'id');

            $personal1 =  Persona::select(DB::raw("CONCAT(apellido, ' ', nombre ) AS nombre_completo"), "id")
                                    ->where('estado','ACTIVO')
                                    ->where('colaborador','SI')
                                    ->where('id_empresa',$empresa->id)
                                    ->orderBy('apellido')
                                    ->pluck('nombre_completo', 'id');

            // $admin = DB::table('users')
            //           ->select('name','id')
            //           ->where('estado','ACTIVO')
            //           ->where('empresa_id',$empresa->id)
            //           ->orderBy('name')
            //           ->pluck('name', 'id');

            // $personal = $personal1->union($admin);

            //dd($combinado);

            session(['slugEmpresa' => $slugEmpresa]);

            return view('cargos.crearcargo',['slugEmpresa' => $slugEmpresa,
                                           'niveles' => $niveles,
                                           'areast' => $areast,
                                           'personal' => $personal1,
                                           'rol' => Auth::user()->rol
                                        ]);
        }
        return redirect('/home');
    }

    public function listarCargos($slugEmpresa)
    {

        if(auth()->user()->can('crear-cargo'))
         {

            $empresa = DB::table('empresas')
            ->where('slug','=',$slugEmpresa)
            ->select('id','ruc','nombre','ciudad','representante','telefono','slug')
            ->first();

            //dd( $empresa);

            $cargos = DB::table('cargos')
            ->join('herramientas', 'cargos.herramienta_id', 'herramientas.id')
            ->join('listas', 'cargos.nivel_cargo', 'listas.valor')
            ->join('departamentos', 'cargos.area_cargo', 'departamentos.id')
            ->where('cargos.empresa_id','=',$empresa->id)
            ->where('listas.tipo','NIVEL_CARGO')
            ->where('departamentos.empresa_id',$empresa->id)
            ->select('cargos.*','herramientas.nombre as herramienta', 'listas.descripcion as nivelc','departamentos.nombre as departamento')
            ->orderBy('cargos.id', 'DESC')
            ->paginate(10);

            //dd($cargos);

            return view('cargos.listar',['empresa' => $empresa, 'cargos' => $cargos]);
        }
        return redirect('/home');
    }


    public function verResponsables($slugCargo)
    {
        if(auth()->user()->can('crear-cargo'))
        {
            //dd('Ver responsables');
            $cargo = DB::table('cargos')
            ->join('empresas', 'cargos.empresa_id', 'empresas.id')
            ->where('cargos.slug',$slugCargo)
            ->select('cargos.*','empresas.nombre as empresa')
            ->first();

            $empresa = DB::table('empresas')
            ->where('id',$cargo->empresa_id)
            ->select('slug','nombre')
            ->first();

            $evaluaciones = DB::table('evaluaciones_b4l')
            ->join('personas', 'evaluaciones_b4l.persona_id', 'personas.id')
            ->where('evaluaciones_b4l.cargo_id',$cargo->id)
            ->select('evaluaciones_b4l.*',
                    'personas.nombre as nombre',
                    'personas.apellido as apellido')
            ->get();

            return view('cargos.listarevaluadores',['evaluaciones' => $evaluaciones,
                                                    'cargo' => $cargo
                                                ]);



        }
        return redirect('/home');

    }

    public function formCambiarEvaluador($slugEvaluacion)
    {
        if(auth()->user()->can('crear-cargo'))
        {
            $evaluacion = DB::table('evaluaciones_b4l')
                ->join('cargos', 'evaluaciones_b4l.cargo_id', '=', 'cargos.id')
                ->join('personas', 'evaluaciones_b4l.persona_id', '=', 'personas.id')
                ->where('evaluaciones_b4l.slug', $slugEvaluacion)
                ->select(
                    'evaluaciones_b4l.slug as slugEvaluacion',
                    'cargos.slug as CargoSlug',
                    'cargos.nombre_cargo as Cargo',
                    'personas.nombre as Nombre',
                    'personas.apellido as Apellido'
                )->first();

            $personas = Persona::select(DB::raw("CONCAT(apellido, ' ', nombre) AS nombre_completo"), 'id')
                ->where('estado', 'ACTIVO')
                ->where('id_empresa', auth()->user()->empresa_id)
                ->orderBy('apellido')
                ->pluck('nombre_completo', 'id');

            return view('evaluacionescargo.cambiar',[
                'evaluacion' => $evaluacion,
                'personas' => $personas
            ]);
        }
        return redirect('/home');
    }

    public function actualizarEvaluador(Request $request, $slugEvaluacion)
    {
        if(auth()->user()->can('crear-cargo'))
        {
            $request->validate([
                'persona_id' => 'required|numeric'
            ]);

            $evaluacion = DB::table('evaluaciones_b4l')
                ->join('cargos', 'evaluaciones_b4l.cargo_id', '=', 'cargos.id')
                ->where('evaluaciones_b4l.slug', $slugEvaluacion)
                ->select('evaluaciones_b4l.id', 'cargos.slug as CargoSlug', 'cargos.nombre_cargo as Cargo')
                ->first();

            $personaId = $request->input('persona_id');

            DB::table('evaluaciones_b4l')
                ->where('id', $evaluacion->id)
                ->update(['persona_id' => $personaId]);

            $passTmp = $this->generarClave();
            DB::table('personas')
                ->where('id', $personaId)
                ->update([
                    'password'          => Hash::make($passTmp),
                    'pass'              => $passTmp,
                    'f_cambio_password' => Carbon::now(),
                ]);

            $persona = DB::table('personas')->where('id', $personaId)->first();

            $details = [
                'nombre'   => $persona->nombre,
                'password' => $passTmp,
                'email'    => trim($persona->email),
                'cargo'    => $evaluacion->Cargo,
            ];

            \Mail::to($persona->email)->send(new \App\Mail\BFLNotificacion($details));

            Session::flash('message','Evaluador actualizado correctamente');
            return redirect()->action([CargoController::class, 'verResponsables'], ['slug' => $evaluacion->CargoSlug]);
        }
        return redirect('/home');
    }

    public function definirCuadrantes($slugCargo)
    {
        if(auth()->user()->can('crear-cargo'))
         {

            $cargo = DB::table('cargos')
            ->where('slug',$slugCargo)
            ->select('cargos.*')
            ->first();

            //dd($cargo,'cargo');

            $evaluacion = DB::table('evaluaciones_b4l')
            ->where('cargo_id', $cargo->id)
            //->where('evaluador', 'SUPERVISOR')
            ->select('slug','estado','ruta','id','cliente')
            ->first();

            $empresa = DB::table('cargos')
            ->where('id',$cargo->empresa_id)
            ->select('slug')
            ->first();

            //dd($evaluacion);

            $codigoSituacion="";
            switch ($evaluacion->ruta)
            {
                case "b4lIntro":
                    return view('clienteB4L.1mensaje_laboral',['slugEvaluacion' => $evaluacion->slug]);
                    break;
                case "B4LIntroDescriptor":
                    return view('clienteB4L.2mensaje_descriptor',['slugEvaluacion' => $evaluacion->slug]);
                    break;
                case "/":
                    return back()->withInput();
                    //return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);
                    break;


            }
         }
        return redirect('/home');
    }

    public function store1(Request $request)
    {

        if (auth()->user()->can('crear-cargo'))
        {
            $dt = Carbon::now();

            $validatedData = $request->validate([
                'cargo'                 => 'required|max:200',
                'nivel'                 => 'required',
                'area'                  => 'required',
                'tipoB4L'               => 'required|max:15',
                'evaluador_th'          => 'required|numeric|min:1',
                'pon_talentoh'          => 'required|numeric|min:1',
                'slempresa'              => 'required|max:50'
            ]);


            $cntPersona = DB::table('personas')
            ->where('id','=',$request->input('evaluador_th'))
            ->count();
            $Persona = [];

            if ($cntPersona == 0)
            {

                $evaluadorth = DB::table('users')
                    ->select('users.*')
                    ->where('id',$request->input('evaluador_th'))
                    ->first();


                $Persona = Persona::create([
                    'identificacion'        => $request->input('evaluador_th') . $dt->timestamp,
                    'slug'                  => Str::random(5).$dt->timestamp,
                    'id_empresa'            => $request->input('slempresa'),
                    'nombre'                => $evaluadorth->name,
                    'apellido'              => $evaluadorth->name,
                    'sexo'                  => $evaluadorth->genero,
                    'email'                 => $evaluadorth->email,
                    'password'              => $evaluadorth->password,
                    'estado'                => 'ACTIVO',
                    'acceso_capacitacion'   => 0
                ]);
            }
            else
            {
                $Persona = DB::table('personas')
                    ->select('personas.*')
                    ->where('id',$request->input('evaluador_th'))
                    ->first();
            }


            if ($request->input('tipoB4L') == '0')
            {
                Session::flash('message-error','Debe seleccionar la perpectiva para el cargo');
                return back()->withInput();
            }

            if ($request->input('tipoB4L') == 'COLECTIVO')
            {
                $evaluador_super = $request->input('evaluador_super');
                $evaluador_par   = $request->input('evaluador_par');
                $evaluador_th   = $request->input('evaluador_th');

                $pon_talentoh    = $request->input('pon_talentoh');
                $pon_supervisor  = $request->input('pon_supervisor');
                $pon_par        = $request->input('pon_par');
            }
            else
            {
                $evaluador_th   = $Persona->id;
                $evaluador_super = $Persona->id;
                $evaluador_par   = $Persona->id;
                $pon_talentoh    = 100;
                $pon_supervisor  = 0;
                $pon_par        = 0;
                $cuadrantea    = 0;
                $cuadranteb    = 0;
                $cuadrantec    = 0;
                $cuadranted    = 0;
                $num_funciones = 0;
                $b4L_lineal_lateralA = '';
                $b4L_frontal_basalB  = '';
            }

            if(($evaluador_super == $evaluador_par) && ($request->input('tipoB4L') == "COLECTIVO"))
            {
                Session::flash('message-error','El evaluador supervisor y par no pueden ser la misma persona');
                return back()->withInput();
            }

            if(($evaluador_super == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
            {
                Session::flash('message-error','El evaluador supervisor y de talento humano no pueden ser la misma persona');
                return back()->withInput();
            }

            if(($evaluador_par == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
            {
                Session::flash('message-error','El evaluador par y de talento humano no pueden ser la misma persona');
                return back()->withInput();
            }


            if($pon_talentoh +  $pon_supervisor +  $pon_par == 100)
            {
                $empresa = DB::table('empresas')
                  ->select('id','slug')
                  ->where('slug',session('slugEmpresa'))
                  ->first();

                $dt = Carbon::now();

                $cargo = Cargo::create([
                'slug'                  => 'lcg'. Str::random(4).$dt->timestamp,
                'empresa_id'            => $empresa->id,
                'herramienta_id'        => 5,
                'nombre_cargo'          => strtoupper($request->input('cargo')),
                'nivel_cargo'           => $request->input('nivel'),
                'area_cargo'            => $request->input('area'),
                'cargo_supervisor'      => '',
                'cargo_par'             => '',
                'num_roles_similares'   => 0,
                'tiempo_proceso'        => '',
                'perspectiva'           => $request->input('tipoB4L'),
                'evaluador_supervisor'  => $evaluador_super,
                'evaluador_par'         => $evaluador_par,
                'evaluador_th'          => $evaluador_th,
                'cuadrante_a'            => 0,
                'cuadrante_b'            => 0,
                'cuadrante_c'            => 0,
                'cuadrante_d'            => 0,
                'num_funciones'          => 0,
                'pond_th'                => $pon_talentoh,
                'pond_supervisor'        => $pon_supervisor,
                'pond_par'               => $pon_par,
                'b4L_lineal_lateralA'   => '',
                'b4L_frontal_basalB'    => '',
                'estado'            => 'PROCESO',
                'usuario_crea'      => Auth::user()->id,
                'f_creación'        => Carbon::now()
                ]);


                if($request->input('tipoB4L') == "COLECTIVO")
                {
                    //-----------Envio de notificacion 1
                    $passTmp1 = $this->generarClave();
                    $actualizacion = DB::table('personas')
                        ->where('id', $request->input('evaluador_super'))
                        ->update(['password'            => Hash::make($passTmp1),
                                  'pass'                => $passTmp1,
                                  'f_cambio_password'   => Carbon::now()]);

                    $evaluador1 = DB::table('personas')
                    ->select('personas.*')
                    ->where('id', $request->input('evaluador_super'))
                    ->first();

                    EvaluacionB4L::create([
                        'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
                        'cargo_id'          => $cargo->id,
                        'persona_id'        => $evaluador1->id,
                        'herramienta_id'    => 5,
                        'estado'            => 'PENDIENTE',
                        'ruta'              => '/',
                        'evaluador'         => 'SUPERVISOR'
                        ]);

                    $details = [
                        'nombre'    => $evaluador1->nombre,
                        'password'  => $passTmp1,
                        'email'     => trim($evaluador1->email),
                        'cargo'     => $cargo->nombre_cargo
                    ];

                    \Mail::to($evaluador1->email)->send(new \App\Mail\BFLNotificacion($details));

                    //-----------Envio de notificacion 2
                    $passTmp2 = $this->generarClave();
                    $actualizacion = DB::table('personas')
                        ->where('id', $request->input('evaluador_par'))
                        ->update([ 'password'           => Hash::make($passTmp2),
                                   'pass'               => $passTmp2,
                                   'f_cambio_password'  => Carbon::now()]);

                    $evaluador2 = DB::table('personas')
                    ->select('personas.*')
                    ->where('id', $request->input('evaluador_par'))
                    ->first();

                    EvaluacionB4L::create([
                        'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
                        'cargo_id'          => $cargo->id,
                        'persona_id'        => $evaluador2->id,
                        'herramienta_id'    => 5,
                        'estado'            => 'PENDIENTE',
                        'ruta'              => '/',
                        'evaluador'         => 'PAR'
                        ]);

                    $details = [
                        'nombre'    => $evaluador2->nombre,
                        'password'  => $passTmp2,
                        'email'     => trim($evaluador2->email),
                        'cargo'     => $cargo->nombre_cargo
                    ];
                    \Mail::to($evaluador2->email)->send(new \App\Mail\BFLNotificacion($details));

                    //-----------Envio de notificacion 3
                    $passTmp3 = $this->generarClave();
                    $actualizacion = DB::table('personas')
                        ->where('id', $request->input('evaluador_th'))
                        ->update(['password'            => Hash::make($passTmp3),
                                  'pass'                => $passTmp3,
                                  'f_cambio_password'   => Carbon::now()]);

                    $evaluador3 = DB::table('personas')
                    ->select('personas.*')
                    ->where('id', $request->input('evaluador_th'))
                    ->first();

                    EvaluacionB4L::create([
                        'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
                        'cargo_id'          => $cargo->id,
                        'persona_id'        => $evaluador3->id,
                        'herramienta_id'    => 5,
                        'estado'            => 'PENDIENTE',
                        'ruta'              => '/',
                        'evaluador'         => 'TH'
                        ]);


                    $details = [
                        'nombre'    => $evaluador3->nombre,
                        'password'  => $passTmp3,
                        'email'     => trim($evaluador3->email),
                        'cargo'     => $cargo->nombre_cargo
                    ];
                    \Mail::to($evaluador3->email)->send(new \App\Mail\BFLNotificacion($details));

                    Session::flash('message','Cargo registrado correctamente');
                    return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);

                }
                else
                {
                    //-----------Envio de notificacion TH
                    $passTmp3 = $this->generarClave();
                    $actualizacion = DB::table('personas')
                        ->where('id', $request->input('evaluador_th'))
                        ->update(['password' => Hash::make($passTmp3),
                                'pass' => $passTmp3,
                                'f_cambio_password' => Carbon::now()]);

                    $evaluador3 = DB::table('personas')
                    ->select('personas.*')
                    ->where('id', $request->input('evaluador_th'))
                    ->first();

                    EvaluacionB4L::create([
                        'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
                        'cargo_id'          => $cargo->id,
                        'persona_id'        => $evaluador3->id,
                        'herramienta_id'    => 5,
                        'estado'            => 'PENDIENTE',
                        'ruta'              => '/',
                        'evaluador'         => 'TH'
                        ]);

                    $details = [
                        'nombre'    => $evaluador3->nombre,
                        'password'  =>  $passTmp3,
                        'email'     => trim($evaluador3->email),
                        'cargo'     => $cargo->nombre_cargo
                    ];
                    \Mail::to($evaluador3->email)->send(new \App\Mail\BFLNotificacion($details));
                    Session::flash('message','Cargo registrado correctamente');
                    return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);

                }
            }
            else
            {
                Session::flash('message-error','Las ponderaciones de talento humano, el supervisor y el par deben sumar 100');
                return back()->withInput();
            }
        }
        return redirect('/home');
    }

    public function store(Request $request)
    {
        $dt = Carbon::now();

        $empresa = DB::table('empresas')
            ->where('slug','=',$request->input('slugEmpresa'),)
            ->select('id','nombre','slug')
            ->first();

        //dd($empresa,'diegoooo');


        if (auth()->user()->can('crear-cargo'))
        {
            if ($request->input('tipoB4L') == 'COLECTIVO')
            {
                $validatedData = $request->validate([
                    'cargo'                 => 'required|max:200',
                    'nivel'                 => 'required',
                    'area'                  => 'required',
                    'tipoB4L'               => 'required|max:15',

                    'evaluador_supervisor'  => 'required|numeric|min:1',
                    'evaluador_par'         => 'required|numeric|min:1',
                    'evaluador_th'          => 'required|numeric|min:1',

                    'pond_th'               => 'required|numeric|min:1',
                    'pond_supervisor'       => 'required|numeric|min:1',
                    'pond_par'              => 'required|numeric|min:1',

                    'slugEmpresa'             => 'required|max:50'
                ]);


                $evaluador_supervisor   = $request->input('evaluador_supervisor');
                $evaluador_par          = $request->input('evaluador_par');
                $evaluador_th           = $request->input('evaluador_th');

                $pond_th                = $request->input('pond_th');
                $pond_supervisor         = $request->input('pond_supervisor');
                $pond_par                = $request->input('pond_par');



                if($pond_th +  $pond_supervisor +  $pond_par < 100)
                {
                    Session::flash('message-error','Las ponderaciones de talento humano, el supervisor y el par deben sumar 100');
                    return back()->withInput();
                }

                if ($request->input('tipoB4L') == '0')
                {
                    Session::flash('message-error','Debe seleccionar la perpectiva para el cargo');
                    return back()->withInput();
                }

                if(($evaluador_supervisor == $evaluador_par) && ($request->input('tipoB4L') == "COLECTIVO"))
                {
                    Session::flash('message-error','El evaluador supervisor y par no pueden ser la misma persona');
                    return back()->withInput();
                }
                if(($evaluador_supervisor == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
                {
                    Session::flash('message-error','El evaluador supervisor y de talento humano no pueden ser la misma persona');
                    return back()->withInput();
                }
                if(($evaluador_par == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
                {
                    Session::flash('message-error','El evaluador par y de talento humano no pueden ser la misma persona');
                    return back()->withInput();
                }

                //dd($evaluador_supervisor);

                $Supervisor = $this->convertirAdministrador_a_Usuario($evaluador_supervisor , $empresa->id);
                $Par = $this->convertirAdministrador_a_Usuario($evaluador_par , $empresa->id);
                $Th = $this->convertirAdministrador_a_Usuario($evaluador_th , $empresa->id);

                //dd($Th,'Talento');

                $empresa = DB::table('empresas')
                ->where('slug','=',$request->input('slugEmpresa'),)
                ->select('id','nombre','slug')
                ->first();


                $Cargo = Cargo::create([
                'slug'                  => 'lcg'. Str::random(4).$dt->timestamp,
                'empresa_id'            => $empresa->id,
                'herramienta_id'        => 5,
                'nombre_cargo'          => strtoupper($request->input('cargo')),
                'nivel_cargo'           => $request->input('nivel'),
                'area_cargo'            => $request->input('area'),
                'cargo_supervisor'      => '',
                'cargo_par'             => '',
                'num_roles_similares'   => 0,
                'tiempo_proceso'        => '',
                'perspectiva'           => $request->input('tipoB4L'),
                'evaluador_supervisor'  => $Supervisor->id,
                'evaluador_par'         => $Par->id,
                'evaluador_th'          => $Th->id,
                'cuadrante_a'            => 0,
                'cuadrante_b'            => 0,
                'cuadrante_c'            => 0,
                'cuadrante_d'            => 0,
                'num_funciones'          => 0,
                'pond_th'                => $pond_th,
                'pond_supervisor'        => $pond_supervisor,
                'pond_par'               => $pond_par,
                'b4L_lineal_lateralA'   => '',
                'b4L_frontal_basalB'    => '',
                'estado'            => 'EVALUACION',
                'usuario_crea'      => Auth::user()->id,
                'f_creación'        => Carbon::now()
                ]);

                $this->crearEvaluacionEnviarEmail( $Supervisor->id, $Cargo->id, 'SUPERVISOR', $Cargo->nombre_cargo);
                $this->crearEvaluacionEnviarEmail( $Par->id, $Cargo->id, 'PAR', $Cargo->nombre_cargo);
                $this->crearEvaluacionEnviarEmail( $Th->id, $Cargo->id, 'TH', $Cargo->nombre_cargo);


                Session::flash('message','Levantamiento de cargo registrado correctamente');
                return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);

            }
            else
            {

                $validatedData = $request->validate([
                    'cargo'                 => 'required|max:200',
                    'nivel'                 => 'required',
                    'area'                  => 'required',
                    'tipoB4L'               => 'required|max:15',
                    'evaluador_th'          => 'required|numeric|min:1',
                    'slugEmpresa'             => 'required|max:50'
                ]);

                $evaluador_th           = $request->input('evaluador_th');
                $pond_th                = 100;



                if ($request->input('tipoB4L') == '0')
                {
                    Session::flash('message-error','Debe seleccionar la perpectiva para el cargo');
                    return back()->withInput();
                }

                $Th = $this->convertirAdministrador_a_Usuario($evaluador_th , $empresa->id);


                $empresa = DB::table('empresas')
                ->where('slug','=',$request->input('slugEmpresa'),)
                ->select('id','nombre','slug')
                ->first();


                $Cargo = Cargo::create([
                'slug'                  => 'lcg'. Str::random(4).$dt->timestamp,
                'empresa_id'            => $empresa->id,
                'herramienta_id'        => 5,
                'nombre_cargo'          => strtoupper($request->input('cargo')),
                'nivel_cargo'           => $request->input('nivel'),
                'area_cargo'            => $request->input('area'),
                'cargo_supervisor'      => '',
                'cargo_par'             => '',
                'num_roles_similares'   => 0,
                'tiempo_proceso'        => '',
                'perspectiva'           => $request->input('tipoB4L'),
                'evaluador_supervisor'  => 0,
                'evaluador_par'         => 0,
                'evaluador_th'          => $Th->id,
                'cuadrante_a'            => 0,
                'cuadrante_b'            => 0,
                'cuadrante_c'            => 0,
                'cuadrante_d'            => 0,
                'num_funciones'          => 0,
                'pond_th'                => $pond_th,
                'pond_supervisor'        => 0,
                'pond_par'               => 0,
                'b4L_lineal_lateralA'   => '',
                'b4L_frontal_basalB'    => '',
                'estado'            => 'PROCESO',
                'usuario_crea'      => Auth::user()->id,
                'f_creación'        => Carbon::now()
                ]);


                $this->crearEvaluacionEnviarEmail( $Th->id, $Cargo->id, 'TH', $Cargo->nombre_cargo);


                Session::flash('message','Cargo registrado correctamente');
                return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);


            }
        }

        // if (auth()->user()->can('crear-cargo'))
        // {
        //     $validatedData = $request->validate([
        //         'cargo'                 => 'required|max:200',
        //         'nivel'                 => 'required',
        //         'area'                  => 'required',
        //         'tipoB4L'               => 'required|max:15',
        //         'evaluador_th'          => 'required|numeric|min:1',
        //         'pon_talentoh'          => 'required|numeric|min:1',
        //         'slempresa'              => 'required|max:50'
        //     ]);



        //     $cntPersona = DB::table('personas')
        //     ->where('id','=',$request->input('evaluador_th'))
        //     ->count();
        //     $Persona = [];

        //     if ($cntPersona == 0)
        //     {
        //         $evaluadorth = DB::table('users')
        //             ->select('users.*')
        //             ->where('id',$request->input('evaluador_th'))
        //             ->first();

        //         $Persona = Persona::create([
        //             'identificacion'        => $request->input('evaluador_th') . $dt->timestamp,
        //             'slug'                  => Str::random(5).$dt->timestamp,
        //             'id_empresa'            => $request->input('slempresa'),
        //             'nombre'                => $evaluadorth->name,
        //             'apellido'              => $evaluadorth->name,
        //             'sexo'                  => $evaluadorth->genero,
        //             'email'                 => $evaluadorth->email,
        //             'password'              => $evaluadorth->password,
        //             'estado'                => 'ACTIVO',
        //             'acceso_capacitacion'   => 0
        //         ]);
        //     }
        //     else
        //     {
        //         $Persona = DB::table('personas')
        //             ->select('personas.*')
        //             ->where('id',$request->input('evaluador_th'))
        //             ->first();
        //     }


        //     if ($request->input('tipoB4L') == '0')
        //     {
        //         Session::flash('message-error','Debe seleccionar la perpectiva para el cargo');
        //         return back()->withInput();
        //     }

        //     if ($request->input('tipoB4L') == 'COLECTIVO')
        //     {
        //         $evaluador_super = $request->input('evaluador_super');
        //         $evaluador_par   = $request->input('evaluador_par');
        //         $evaluador_th   = $request->input('evaluador_th');

        //         $pon_talentoh    = $request->input('pon_talentoh');
        //         $pon_supervisor  = $request->input('pon_supervisor');
        //         $pon_par        = $request->input('pon_par');
        //     }
        //     else
        //     {
        //         $evaluador_th   = $Persona->id;
        //         $evaluador_super = $Persona->id;
        //         $evaluador_par   = $Persona->id;
        //         $pon_talentoh    = 100;
        //         $pon_supervisor  = 0;
        //         $pon_par        = 0;
        //         $cuadrantea    = 0;
        //         $cuadranteb    = 0;
        //         $cuadrantec    = 0;
        //         $cuadranted    = 0;
        //         $num_funciones = 0;
        //         $b4L_lineal_lateralA = '';
        //         $b4L_frontal_basalB  = '';
        //     }

        //     if(($evaluador_super == $evaluador_par) && ($request->input('tipoB4L') == "COLECTIVO"))
        //     {
        //         Session::flash('message-error','El evaluador supervisor y par no pueden ser la misma persona');
        //         return back()->withInput();
        //     }

        //     if(($evaluador_super == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
        //     {
        //         Session::flash('message-error','El evaluador supervisor y de talento humano no pueden ser la misma persona');
        //         return back()->withInput();
        //     }

        //     if(($evaluador_par == $evaluador_th) && ($request->input('tipoB4L') == "COLECTIVO"))
        //     {
        //         Session::flash('message-error','El evaluador par y de talento humano no pueden ser la misma persona');
        //         return back()->withInput();
        //     }


        //     if($pon_talentoh +  $pon_supervisor +  $pon_par == 100)
        //     {
        //         $empresa = DB::table('empresas')
        //           ->select('id','slug')
        //           ->where('slug',session('slugEmpresa'))
        //           ->first();

        //         $dt = Carbon::now();

        //         $cargo = Cargo::create([
        //         'slug'                  => 'lcg'. Str::random(4).$dt->timestamp,
        //         'empresa_id'            => $empresa->id,
        //         'herramienta_id'        => 5,
        //         'nombre_cargo'          => strtoupper($request->input('cargo')),
        //         'nivel_cargo'           => $request->input('nivel'),
        //         'area_cargo'            => $request->input('area'),
        //         'cargo_supervisor'      => '',
        //         'cargo_par'             => '',
        //         'num_roles_similares'   => 0,
        //         'tiempo_proceso'        => '',
        //         'perspectiva'           => $request->input('tipoB4L'),
        //         'evaluador_supervisor'  => $evaluador_super,
        //         'evaluador_par'         => $evaluador_par,
        //         'evaluador_th'          => $evaluador_th,
        //         'cuadrante_a'            => 0,
        //         'cuadrante_b'            => 0,
        //         'cuadrante_c'            => 0,
        //         'cuadrante_d'            => 0,
        //         'num_funciones'          => 0,
        //         'pond_th'                => $pon_talentoh,
        //         'pond_supervisor'        => $pon_supervisor,
        //         'pond_par'               => $pon_par,
        //         'b4L_lineal_lateralA'   => '',
        //         'b4L_frontal_basalB'    => '',
        //         'estado'            => 'PROCESO',
        //         'usuario_crea'      => Auth::user()->id,
        //         'f_creación'        => Carbon::now()
        //         ]);


        //         if($request->input('tipoB4L') == "COLECTIVO")
        //         {
        //             //-----------Envio de notificacion 1
        //             $passTmp1 = $this->generarClave();
        //             $actualizacion = DB::table('personas')
        //                 ->where('id', $request->input('evaluador_super'))
        //                 ->update(['password'            => Hash::make($passTmp1),
        //                           'pass'                => $passTmp1,
        //                           'f_cambio_password'   => Carbon::now()]);

        //             $evaluador1 = DB::table('personas')
        //             ->select('personas.*')
        //             ->where('id', $request->input('evaluador_super'))
        //             ->first();

        //             EvaluacionB4L::create([
        //                 'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
        //                 'cargo_id'          => $cargo->id,
        //                 'persona_id'        => $evaluador1->id,
        //                 'herramienta_id'    => 5,
        //                 'estado'            => 'PENDIENTE',
        //                 'ruta'              => '/',
        //                 'evaluador'         => 'SUPERVISOR'
        //                 ]);

        //             $details = [
        //                 'nombre'    => $evaluador1->nombre,
        //                 'password'  => $passTmp1,
        //                 'email'     => trim($evaluador1->email),
        //                 'cargo'     => $cargo->nombre_cargo
        //             ];

        //             \Mail::to($evaluador1->email)->send(new \App\Mail\BFLNotificacion($details));

        //             //-----------Envio de notificacion 2
        //             $passTmp2 = $this->generarClave();
        //             $actualizacion = DB::table('personas')
        //                 ->where('id', $request->input('evaluador_par'))
        //                 ->update([ 'password'           => Hash::make($passTmp2),
        //                            'pass'               => $passTmp2,
        //                            'f_cambio_password'  => Carbon::now()]);

        //             $evaluador2 = DB::table('personas')
        //             ->select('personas.*')
        //             ->where('id', $request->input('evaluador_par'))
        //             ->first();

        //             EvaluacionB4L::create([
        //                 'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
        //                 'cargo_id'          => $cargo->id,
        //                 'persona_id'        => $evaluador2->id,
        //                 'herramienta_id'    => 5,
        //                 'estado'            => 'PENDIENTE',
        //                 'ruta'              => '/',
        //                 'evaluador'         => 'PAR'
        //                 ]);

        //             $details = [
        //                 'nombre'    => $evaluador2->nombre,
        //                 'password'  => $passTmp2,
        //                 'email'     => trim($evaluador2->email),
        //                 'cargo'     => $cargo->nombre_cargo
        //             ];
        //             \Mail::to($evaluador2->email)->send(new \App\Mail\BFLNotificacion($details));

        //             //-----------Envio de notificacion 3
        //             $passTmp3 = $this->generarClave();
        //             $actualizacion = DB::table('personas')
        //                 ->where('id', $request->input('evaluador_th'))
        //                 ->update(['password'            => Hash::make($passTmp3),
        //                           'pass'                => $passTmp3,
        //                           'f_cambio_password'   => Carbon::now()]);

        //             $evaluador3 = DB::table('personas')
        //             ->select('personas.*')
        //             ->where('id', $request->input('evaluador_th'))
        //             ->first();

        //             EvaluacionB4L::create([
        //                 'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
        //                 'cargo_id'          => $cargo->id,
        //                 'persona_id'        => $evaluador3->id,
        //                 'herramienta_id'    => 5,
        //                 'estado'            => 'PENDIENTE',
        //                 'ruta'              => '/',
        //                 'evaluador'         => 'TH'
        //                 ]);


        //             $details = [
        //                 'nombre'    => $evaluador3->nombre,
        //                 'password'  => $passTmp3,
        //                 'email'     => trim($evaluador3->email),
        //                 'cargo'     => $cargo->nombre_cargo
        //             ];
        //             \Mail::to($evaluador3->email)->send(new \App\Mail\BFLNotificacion($details));

        //             Session::flash('message','Cargo registrado correctamente');
        //             return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);

        //         }
        //         else
        //         {
        //             //-----------Envio de notificacion TH
        //             $passTmp3 = $this->generarClave();
        //             $actualizacion = DB::table('personas')
        //                 ->where('id', $request->input('evaluador_th'))
        //                 ->update(['password' => Hash::make($passTmp3),
        //                         'pass' => $passTmp3,
        //                         'f_cambio_password' => Carbon::now()]);

        //             $evaluador3 = DB::table('personas')
        //             ->select('personas.*')
        //             ->where('id', $request->input('evaluador_th'))
        //             ->first();

        //             EvaluacionB4L::create([
        //                 'slug'              => 'evb4l'.Str::random(4).$dt->timestamp,
        //                 'cargo_id'          => $cargo->id,
        //                 'persona_id'        => $evaluador3->id,
        //                 'herramienta_id'    => 5,
        //                 'estado'            => 'PENDIENTE',
        //                 'ruta'              => '/',
        //                 'evaluador'         => 'TH'
        //                 ]);

        //             $details = [
        //                 'nombre'    => $evaluador3->nombre,
        //                 'password'  =>  $passTmp3,
        //                 'email'     => trim($evaluador3->email),
        //                 'cargo'     => $cargo->nombre_cargo
        //             ];
        //             \Mail::to($evaluador3->email)->send(new \App\Mail\BFLNotificacion($details));
        //             Session::flash('message','Cargo registrado correctamente');
        //             return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);

        //         }
        //     }
        //     else
        //     {
        //         Session::flash('message-error','Las ponderaciones de talento humano, el supervisor y el par deben sumar 100');
        //         return back()->withInput();
        //     }
        // }
        return redirect('/home');
    }

    public function show($id)
    {
        $cargo = DB::table('cargos')
            ->where('slug',$id)
            ->select('id')
            ->first();

        $resultados = DB::table('evaluaciones')
        ->join('campanas', 'evaluaciones.campana_id', 'campanas.id')
        ->join('personas', 'evaluaciones.persona_id', 'personas.id')
        ->where('campanas.cargo_id',$cargo->id)
        ->where('evaluaciones.porcentaje_cargo','>',0)
        ->select('evaluaciones.porcentaje_cargo', 'personas.nombre as nombrep', 'personas.apellido as apellidop')
        ->orderBy('porcentaje_cargo', 'desc')
        ->take(10)
        ->get();

        //$vista = $this->cuadranciasB4L($cargo->id, $resultados);
        $vista = $this->cuadranciasCargo($cargo->id, $resultados);

        return $vista;
    }


    public function eliminarCargo($slugCargo)
    {
        $cargo = DB::table('cargos')
            ->where('slug',$slugCargo)
            ->select('id','empresa_id')
            ->first();

        $campana = DB::table('campanas')
        ->where('cargo_id',$cargo->id)
        ->select('id')
        ->first();

        $empresa = DB::table('empresas')
            ->where('id',$cargo->empresa_id)
            ->select('slug')
            ->first();



        if(isset( $campana))
        {
            //Borra campana y sus evaluaciones
            DB::table('evaluaciones')->where('campana_id', $campana->id)->delete();
            DB::table('campanas')->where('id', $campana->id)->delete();
        }

        //Borra cargo y sus evaluaciones
        DB::table('evaluaciones_b4l')->where('cargo_id', $cargo->id)->delete();
        DB::table('cargos')->where('id', $cargo->id)->delete();

        Session::flash('message','Cargo eliminado correctamente');
        return redirect()->action([CargoController::class, 'listarCargos'], ['slug' => $empresa->slug]);


    }


    public function edit(Cargo $cargo)
    {
        //
    }


    public function update(Request $request, Cargo $cargo)
    {
        //
    }



    public function destroy($Idcargo)
    {

    }
}
