<?php

namespace App\Http\Controllers;

use App\Empresa;
use App\Log;
use Illuminate\Http\Request;

use App\Http\Requests\CrearEmpresa;
use App\Http\Requests\EditarEmpresa;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Auth;

use Illuminate\Support\Str;

class EmpresaController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        //abort(500);
        if (auth()->user()->can('crear-empresa'))
        {
            $empresas = DB::table('empresas')
            ->select('ruc','nombre','ciudad','slug','pass_visible','factura_individual','acceso_dashboard')
            ->get();

            return view('empresas.listar',['empresas' => $empresas]);

        }

        $empresas = DB::table('empresas')
        ->select('ruc','nombre','ciudad','slug','pass_visible','factura_individual','acceso_dashboard')
        ->where('id', auth()->user()->empresa_id)
        ->get();

        return view('empresas.listar',['empresas' => $empresas]);
    }

    public function create()
    {
        if (auth()->user()->can('crear-empresa'))
        {
            return view('empresas.crear');
        }
        return redirect('/home');
    }

    public function store(CrearEmpresa $request)
    {

        if (auth()->user()->can('crear-empresa'))
        {
            $respuesta = Empresa::create([
                'ruc'                       => $request->input('ruc'),
                'nombre'                    => strtoupper($request->input('nombre')),
                'ciudad'                    => strtoupper($request->input('ciudad')),
                'representante'             => strtoupper($request->input('representante')),
                'email'                     => $request->input('email'),
                'telefono'                  => $request->input('telefono'),
                'pass_visible'              => $request->input('visualiza'),
                'slug'                      => 'em'.Str::of($request->input('nombre'))->slug('-') .Str::random(5),
                'usuario_registra'          => Auth::user()->email,
                'factura_individual'        => $request->input('facturacion'),
                'recibir_notificaciones'    => $request->input('notificacion'),
                'consultor'                 => $request->input('consultor'),
                'acceso_dashboard'          => $request->input('dashboard'),
                'tarifa1'                   => 0,

                 ]);



            //notify()->success('Empresa registrada correctamente');
             Session::flash('message','Empresa registrada correctamente');
            return redirect('empresa');
        }
        return redirect('/home');
    }

    public function edit($slug)
    {
        if(auth()->user()->can('crear-empresa'))
        {
            $empresa = DB::table('empresas')
            ->where('slug','=',$slug)
            ->select('id','ruc','nombre','ciudad','representante','telefono','slug')
            ->get();

            return view('empresas.editar',['empresa' => $empresa[0]]);
        }


        //abort(403);
        return redirect('/home');

    }

    public function update(EditarEmpresa $request, $slug)
    {
        if (auth()->user()->can('crear-empresa'))
        {
            DB::table('empresas')
            ->where('slug', $slug)
            ->update(['nombre'                  => strtoupper($request->input('nombre')),
                      'ciudad'                  => strtoupper($request->input('ciudad')),
                      'representante'           => strtoupper($request->input('representante')),
                      'telefono'                => $request->input('telefono'),
                      'pass_visible'            => $request->input('visualiza'),
                      'usuario_actualiza'       => Auth::user()->email,
                      'factura_individual'      => $request->input('facturacion'),
                      'recibir_notificaciones'  => $request->input('notificacion'),
                      'consultor'               => $request->input('consultor'),
                      'updated_at'              => Carbon::now(),
                      'acceso_dashboard'        => $request->input('dashboard'),
                    ]);

            Session::flash('message','Empresa actualizada correctamente');
            return redirect('empresa');
        }
        return redirect('/home');


    }

    public function dashboardEmpresa()
    {
        if (auth()->user()->can('crear-empresa'))
        {
            $empresas = DB::table('empresas')
            ->select('ruc','nombre','ciudad','slug','pass_visible','factura_individual','acceso_dashboard')
            ->where('acceso_dashboard','SI')
            ->get();


            return view('empresas.empresas_dash',['empresas' => $empresas]);
        }
        return redirect('home');
    }

    public function contabilidadEmpresa()
    {

            $empresas = DB::table('empresas')
            ->select('ruc','nombre','ciudad','slug','pass_visible')
            ->where('factura_individual','SI')
            ->orderBy('id', 'desc')
            ->paginate(10);

            return view('empresas.contabilidad',['empresas' => $empresas]);


    }

    public function listarContabilidad($slugEmpresa)
    {
         if(auth()->user()->can('crear-empresa'))
         {
            $empresa = DB::table('empresas')
            ->where('slug','=',$slugEmpresa)
            ->select('id','nombre','ciudad','slug')
            ->first();

            //dd('acceso Empresa ',$empresa);

            // $evaluaciones = DB::table('campanas')
            // ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
            // ->join('evaluaciones', 'campanas.id', '=', 'evaluaciones.campana_id')
            // ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            // ->where('campanas.empresa_id','=',$empresa->id)
            // ->where('evaluaciones.estado','=','FINALIZADA')
            // //->where('evaluaciones.estado_pago','=','PENDIENTE')
            // ->select('campanas.descripcion as campana','herramientas.nombre as herramienta',
            //          'evaluaciones.slug as slug_evaluacion','personas.nombre', 'personas.apellido', 'evaluaciones.f_fin',
            //          'evaluaciones.estado')
            // ->orderBy('campanas.descripcion')
            // ->get();

            $evaluaciones = DB::table('evaluaciones')
            ->join('campanas', 'evaluaciones.campana_id', '=', 'campanas.id')
            ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->where('campanas.empresa_id','=',$empresa->id)
            ->where('personas.id_empresa','=',$empresa->id)
            ->where('evaluaciones.estado','=','FINALIZADA')
            //->where('evaluaciones.estado_pago','=','PENDIENTE')
            ->select('campanas.descripcion as campana','herramientas.nombre as herramienta',
                      'evaluaciones.slug as slug_evaluacion','personas.nombre', 'personas.apellido',
                      'evaluaciones.f_fin','evaluaciones.estado','evaluaciones.estado_pago',
                      'evaluaciones.fecha_pago')
            ->orderBy('campanas.descripcion')
            ->orderBy('personas.apellido')
            ->get();


            $evalPendientes = DB::table('evaluaciones')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->where('personas.id_empresa','=',$empresa->id)
            ->where('evaluaciones.estado','=','FINALIZADA')
            ->where('evaluaciones.estado_pago','=','PENDIENTE')
            ->count();

            $evalPagados = DB::table('evaluaciones')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->where('personas.id_empresa','=',$empresa->id)
            ->where('evaluaciones.estado','=','FINALIZADA')
            ->where('evaluaciones.estado_pago','=','PAGADO')
            ->count();

            return view('empresas.listarContabilidad',['empresa' => $empresa,
                                                       'evaluaciones'   => $evaluaciones,
                                                       'evalPendientes' => $evalPendientes,
                                                       'evalPagados'    => $evalPagados,
                                                       'contador' => sizeof($evaluaciones) ]);
        }

        return redirect('/home');

    }

    public function confirmacionPago($slugEvaluacion)
    {
        if(auth()->user()->can('crear-empresa'))
        {
            $evaluacion = DB::table('campanas')
            ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
            ->join('evaluaciones', 'campanas.id', '=', 'evaluaciones.campana_id')
            ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
            ->join('empresas', 'campanas.empresa_id', '=', 'empresas.id')
            ->where('evaluaciones.slug','=',$slugEvaluacion)
            ->select('campanas.descripcion as campana','herramientas.nombre as herramienta',
                     'empresas.nombre as empresa','empresas.slug as slug_empresa',
                     'evaluaciones.slug as slug_evaluacion','personas.nombre', 'personas.apellido', 'evaluaciones.f_fin',
                     'evaluaciones.estado')
            ->first();

            //dd('evaluacion', $evaluacion);

            return view('empresas.confirmacion',['evaluacion' => $evaluacion ]);

        }

        return redirect('/home');
    }

    public function registrarPago($slugEvaluacion)
    {

        if(auth()->user()->can('crear-empresa'))
        {

            $actualizaPago = DB::table('evaluaciones')
            ->where('slug', $slugEvaluacion)
            ->update(['estado_pago' => 'PAGADO',
                      'usuario_registra_pago' => Auth::user()->id,
                      'fecha_pago' => Carbon::now()]);

            if ($actualizaPago == 1)
            {
                $evaluacion = DB::table('campanas')
                ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
                ->join('evaluaciones', 'campanas.id', '=', 'evaluaciones.campana_id')
                ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
                ->join('empresas', 'campanas.empresa_id', '=', 'empresas.id')
                ->where('evaluaciones.slug','=',$slugEvaluacion)
                ->select('campanas.descripcion as campana','herramientas.nombre as herramienta',
                        'empresas.nombre as empresa','empresas.slug as slug_empresa','empresas.id as id_empresa',
                        'evaluaciones.slug as slug_evaluacion','personas.nombre', 'personas.apellido', 'evaluaciones.f_fin',
                        'evaluaciones.estado')
                ->first();

                //dd($evaluacion);
                $descripLogs = 'Evaluación Contabilizada, slug: '.$slugEvaluacion;
                Log::create(['tipo' => 'Contabilizar','descripcion'   => $descripLogs ,'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => $evaluacion->id_empresa ]);
                Session::flash('message','Evaluación Contabilizada');
                return redirect()->action([EmpresaController::class, 'listarContabilidad'], ['empresa_slug' => $evaluacion->slug_empresa]);
            }
            else
                return redirect('/home');
        }

        return redirect('/home');
    }

}
