<?php

namespace App\Http\Controllers;

use App\Dashboard;
use Illuminate\Http\Request;
use App\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Auth;
use App\Traits\DashboardTrait;

class DashboardController extends Controller
{

    use DashboardTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if(auth()->user()->can('crear-campana'))
         {
            $empresa = DB::table('empresas')
            ->where('id','=',auth()->user()->empresa_id)
            ->select('id','ruc','nombre','ciudad','slug','estado')
            ->first();

            $dashs = DB::table('dashboards')
            ->where('dashboards.empresa_id','=',$empresa->id)
            ->select('dashboards.*')
            ->orderBy('id', 'DESC')
            ->paginate(10);

            return view('dash.listar',['empresa' => $empresa, 'dashs' => $dashs]);
        }

        return redirect('/home');
    }


    public function create()
    {

    }

    public function store(Request $request)
    {
        if (auth()->user()->can('crear-campana'))
        {
            $validatedData = $request->validate([
                    'descripcion'       => 'required|max:100',
                    'detalle'       => 'required|max:200',
               ]);

            $empresa = DB::table('empresas')
                      ->select('id','slug')
                      ->where('slug',session('slugEmpresa'))
                      ->first();

            $dt = Carbon::now();

                $dashboard = Dashboard::create([
                'empresa_id'        => $empresa->id,
                'slug'              => 'da' . $dt->timestamp,
                'descripcion'       => strtoupper($request->input('descripcion')),
                'detalle'           => strtoupper($request->input('detalle')),
                'fecha_creacion'    => Carbon::now(),
                'usuario_crea'      => Auth::user()->id,
                'tipo'              => 'QUAD'
                 ]);



            Log::create(['tipo' => 'Dasboard','descripcion'   => 'Dashboar registrado correctamente','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => $empresa->id ]);
            Session::flash('message','Dashboard registrado correctamente, por favor asignale participantes');
            return redirect()->action([DashboardController::class, 'listarDash'], ['slug' => $empresa->slug]);
        }
        return redirect('/home');
    }


    public function show(Dashboard $dashboard)
    {
        //
    }


    public function edit(Dashboard $dashboard)
    {
        //
    }


    public function update(Request $request, Dashboard $dashboard)
    {
        //
    }

    public function destroy(Dashboard $dashboard)
    {
        //
    }

    public function listarDash($slugEmpresa)
    {

            $empresa = DB::table('empresas')
            ->where('slug','=',$slugEmpresa)
            ->select('id','ruc','nombre','ciudad','slug','estado')
            ->first();

            $dashs = DB::table('dashboards')
            ->where('dashboards.empresa_id','=',$empresa->id)
            ->select('dashboards.*')
            ->orderBy('id', 'DESC')
            ->paginate(10);

            return view('dash.listar',['empresa' => $empresa,'dashs' => $dashs]);
    }

    public function crearDash($slugEmpresa)
    {
        if (auth()->user()->can('crear-campana'))
        {
            session(['slugEmpresa' => $slugEmpresa]);

            return view('dash.crear',['slugEmpresa' => $slugEmpresa]);
        }
        return redirect('/home');
    }

    public function listarParticipantes($slugDash)
    {
        if(auth()->user()->can('crear-campana'))
        {

            $dash = DB::table('dashboards')
            ->join('empresas', 'dashboards.empresa_id', '=', 'empresas.id')
            ->where('dashboards.slug','=',$slugDash)
            ->select('dashboards.*', 'empresas.nombre')
            ->first();

            $dashParticipantes = DB::table('dashboard_quad')
            ->join('personas', 'dashboard_quad.persona_id', '=', 'personas.id')
            ->select('dashboard_quad.*','personas.nombre','personas.apellido')
            ->where('dashboard_id',$dash->id)
            ->get();

            return view('dash.participantes',['dashParticipantes' => $dashParticipantes,'dash' => $dash]);


        }
        return redirect('/home');
    }

    public function asignarParticipante($slugDash)
    {
            $empresa = DB::table('empresas')
            ->join('dashboards', 'empresas.id', 'dashboards.empresa_id')
            ->select('empresas.*', 'dashboards.descripcion','dashboards.slug as dash_slug')
            ->where('dashboards.slug', $slugDash)
            ->first();


            $personasActivas = DB::table('personas')
            ->select('personas.*')
            ->where('estado','ACTIVO')
            ->where('id_empresa',$empresa->id)
            ->orderBy('apellido')
            ->get();


        return view('dash.lista_personas',['personas' => $personasActivas, 'empresa' => $empresa]);
    }

    public function registrarParticipante($slugDash,$idPersona)
    {
        $evaluacion = DB::table('evaluaciones')
                    ->select('evaluaciones.*')
                    ->where('persona_id', $idPersona)
                    ->orderBy('id', 'desc')
                    ->first();

        $dash = DB::table('dashboards')
        ->where('dashboards.slug','=',$slugDash)
        ->select('dashboards.*')
        ->first();

        DB::table('dashboard_quad')->insert([
            'dashboard_id' => $dash->id,
            'persona_id'   => $evaluacion->persona_id,
            'evaluacion_id'=> $evaluacion->id,
            'v1'           => $evaluacion->v1,
            'v2'           => $evaluacion->v2,
            'v3'           => $evaluacion->v3,
            'v4'           => $evaluacion->v4,
            'v5'           => $evaluacion->v5,
            'v6'           => $evaluacion->v6,
            'v7'           => $evaluacion->v7,
            'v8'           => $evaluacion->v8,
            'h_izqquierdo' => $evaluacion->h_izqquierdo,
            'h_derecho'    => $evaluacion->h_derecho,
            'neocortex'    => $evaluacion->neocortex,
            'limbica'      => $evaluacion->limbica,
            'flujo'        => $evaluacion->flujo,
            'colorn'        => $evaluacion->colorn,
            'colorc'        => $evaluacion->colorc,
            'codigo'       => $evaluacion->codigo,


            'f1x'          => $evaluacion->f1x,
            'f1y'          => $evaluacion->f1y,
            'f2x'          => $evaluacion->f2x,
            'f2y'          => $evaluacion->f2y,
            'f3x'          => $evaluacion->f3x,
            'f3y'          => $evaluacion->f3y,
            'f4x'          => $evaluacion->f4x,
            'f4y'          => $evaluacion->f4y,

            'puntaje1'       => $evaluacion->puntaje1,
            'puntaje2'       => $evaluacion->puntaje2,
            'puntaje3'       => $evaluacion->puntaje3,
            'puntaje4'       => $evaluacion->puntaje4,
            'puntaje1c'       => $evaluacion->puntaje1c

        ]);

        return redirect()->action([DashboardController::class, 'listarParticipantes'], ['slug' => $slugDash]);





    }

    public function visualizarDash($sexo,$edadInicio,$edadFin,$slugDash)
    {
        // dd($edadInicio);
        $vista = $this->reporteDash($sexo,$edadInicio,$edadFin,$slugDash);
        return $vista;
        //return view('dash.reporte_dash');

    }

}
