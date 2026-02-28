<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Log;
use App\EvaluacionEx;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\CrearUsuario;
use Illuminate\Support\Facades\Auth;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Carbon;
use App\Traits\EvaluacionExTrait;
use App\Traits\PersonaTrait;


class UsuarioController extends Controller
{
    use EvaluacionExTrait;
    use PersonaTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }



    public function index()
    {

        if (auth()->user()->can('crear-usuario')) {
            $usuarios = DB::table('users')
                ->join('empresas', 'users.empresa_id', '=', 'empresas.id')
                ->where('users.estado', '=', 'ACTIVO')
                ->select('users.*', 'empresas.nombre as nombreEmpresa')
                ->orderBy('users.id', 'desc')
                ->get();

            return view('usuarios.listar_usuarios', ['usuarios' => $usuarios]);
        }
        return view('home');

    }

    public function usuariosInactivos()
    {

        if (auth()->user()->can('crear-usuario')) {
            $usuarios = DB::table('users')
                ->join('empresas', 'users.empresa_id', '=', 'empresas.id')
                ->where('users.estado', '=', 'INACTIVO')
                ->select('users.*', 'empresas.nombre as nombreEmpresa')
                ->orderBy('users.id', 'desc')
                ->get();

            return view('usuarios.listar_usuarios_inactivos', ['usuarios' => $usuarios]);
        }
        return view('home');

    }

    public function create()
    {

        $empresas = DB::table('empresas')
            ->orderBy('nombre')
            ->select('nombre', 'id')
            ->get();

        $empresas = $empresas->pluck('nombre', 'id')->toArray();

        $roles = DB::table('roles')
            ->orderBy('name')
            ->select('name', 'id')
            ->where('id', '!=', 3)
            ->where('id', '!=', 4)
            ->get();
        $roles = $roles->pluck('name', 'name')->toArray();



        return view('usuarios.crear_usuario', ['empresas' => $empresas, 'roles' => $roles]);



    }

    //CREAR USUARIO
    public function store(CrearUsuario $request)
    {
        $usuario = DB::table('users')
            ->where('email', '=', trim($request->input('email')))
            ->select('users.*')
            ->first();

        $validatedData = $request->validate([
            'empresa_id' => 'required',
            'name' => 'required|max:50',
            'identificacion' => 'required|max:13',
            // 'email'             => 'required|email:rfc,dns',
            'email' => 'required|email',
            'rol' => 'required',

        ]);

        $dt = Carbon::now();
        //$passTmp = Str::random(10);
        $passTmp = $this->generarClave();

        $usuario = User::create([
            'empresa_id' => $request->input('empresa_id'),
            'slug' => $dt->timestamp,
            'name' => strtoupper($request->input('name')),
            'identificacion' => $request->input('identificacion'),
            'email' => trim($request->input('email')),
            'password' => Hash::make($passTmp),
            'genero' => '',
            'departamento' => 0,
            'jefe' => 0,
            'test' => 0,
            'estado' => 'ACTIVO',
            'rol' => $request->input('rol')

        ]);

        $usuario->assignRole($request->input('rol'));

        $actualizacion = DB::table('personas')
            ->where('email', trim($request->input('email')))
            ->where('estado', 'ACTIVO')
            ->update([
                'password' => Hash::make($passTmp),
                'pass' => $passTmp,
                'f_cambio_password' => Carbon::now()
            ]);


        $details = [
            'nombre' => $usuario->name,
            'password' => $passTmp,
            'email' => $usuario->email,
        ];

        //\Mail::to($usuario->email)->send(new \App\Mail\UsuarioCreado($details));
        //\Mail::to('diegocamposec@gmail.com')->send(new \App\Mail\UsuarioCreado($details));

        \Mail::to($usuario->email)
            ->send(new \App\Mail\UsuarioCreado($details));

        Session::flash('message', 'Administrador registrado correctamente');

        return redirect('usuario');
    }


    public function formInactivaUsuario(Request $request, $idUsuario)
    {
        $usuario = DB::table('users')
            ->where('id', '=', $idUsuario)
            ->select('name', 'email')
            ->first();

        $request->session()->put('tipo_edit', 'eliminar');

        return view('usuarios.inactivar', ['usuario' => $usuario, 'idUsuario' => $idUsuario]);
    }


    public function show(Request $request, $id)
    {
        $usuario = DB::table('users')
            ->where('id', '=', $id)
            ->select('name', 'email')
            ->first();


        $request->session()->put('tipo_edit', 'show');

        return view('usuarios.password', ['usuario' => $usuario, 'id' => $id]);
    }


    public function edit($id)
    {
        $dt = Carbon::now();

        $usuario = DB::table('users')
            ->where('id', '=', $id)
            ->select('name', 'email', 'id')
            ->first();

        DB::table('users')
            ->where('id', $id)
            ->update([
                'estado' => 'ACTIVO',
                'updated_at' => $dt
            ]);

        // Log::create(['tipo' => 'Actualizacion','descripcion'   => 'Actualizacion de Administrador','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
        $descripcion = 'Administrador activado ' . $usuario->name;
        Log::create(['tipo' => 'Activar', 'descripcion' => $descripcion, 'usuario_crea' => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id]);

        Session::flash('message', 'El administrador fue activado');
        return redirect()->route('usuarios.inactivos', []);
    }


    public function update(Request $request, $id)
    {

        $dt = Carbon::now();
        $passTmp = $this->generarClave();

        $usuario = DB::table('users')
            ->where('id', $id)
            ->select('name', 'email')
            ->first();

        if ($request->session()->get('tipo_edit') == 'edit') {

            DB::table('users')
                ->where('id', $id)
                ->update([
                    'name' => strtoupper($request->input('name')),
                    'email' => $request->input('email'),
                    'estado' => $request->input('estado')
                ]);

            $descripcion = 'Datos administrador actualizados ' . $usuario->name;
            Log::create(['tipo' => 'Actualizacion', 'descripcion' => $descripcion, 'usuario_crea' => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id]);

            $request->session()->forget('tipo_edit');
            Session::flash('message', 'Usuario actualizado correctamente');
            return redirect('usuarios');
        } else {

            if ($request->session()->get('tipo_edit') == 'eliminar') {
                DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'estado' => 'INACTIVO',
                        'password' => Hash::make($passTmp),
                        'updated_at' => $dt
                    ]);

                // Log::create(['tipo' => 'Actualizacion','descripcion'   => 'Actualizacion de Administrador','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
                $descripcion = 'Administrador eliminado ' . $usuario->name;
                Log::create(['tipo' => 'Eliminar', 'descripcion' => $descripcion, 'usuario_crea' => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id]);

                $request->session()->forget('tipo_edit');
                Session::flash('message', 'Se inactivo al administrador seleccionado');

            } else {

                DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'password' => Hash::make($passTmp),
                        'f_cambio_password' => $dt
                    ]);

                $details = [
                    'nombre' => $usuario->name,
                    'password' => $passTmp,
                    'email' => $usuario->email,
                ];

                $descripcion = 'Contraseña administrador actualizada ' . $usuario->name;
                Log::create(['tipo' => 'Actualizacion', 'descripcion' => $descripcion, 'usuario_crea' => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa' => Auth::user()->empresa_id]);

                $request->session()->forget('tipo_edit');
                \Mail::to($usuario->email)->send(new \App\Mail\UsuarioCreado($details));
                Session::flash('message', 'La contraseña fue enviada al email del usuario');
            }



            return redirect('usuario');
        }
    }

    public function excelDownBGR()
    {
        return Excel::download(new UsersExport, 'lista_usuarios.xlsx');
    }

    public function excelVista()
    {
        return view('BGR.h1.usuarios.cargar_usuarios');
    }


    // public function EmpateNucleoBGRN1()
    // {
    //     $evaluaciones = DB::select("SELECT * FROM cerebro_app.evaluaciones_ex where estado='FINALIZADA' and (v1=v2 or v2=v3 or v1=v3 or (v1=v2 and v2=v3))");


    //     foreach($evaluaciones as $evaluacion)
    //     {
    //         $v1_aux=0;
    //         $v2_aux=0;
    //         $v3_aux=0;

    //         if (($evaluacion->v1 == $evaluacion->v2) && ($evaluacion->v2 == $evaluacion->v3))
    //         {
    //             if($evaluacion->v7 > $evaluacion->v8 && $evaluacion->v7 > $evaluacion->v9)
    //             {
    //                 $v1_aux = $evaluacion->v1 + 1;

    //                 if($evaluacion->v8 > $evaluacion->v9)
    //                 {
    //                     $v2_aux = $evaluacion->v2;
    //                     $v3_aux = $evaluacion->v3 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v2_aux = $evaluacion->v2 - 1;
    //                     $v3_aux = $evaluacion->v3;
    //                 }
    //             }

    //             if($evaluacion->v8 > $evaluacion->v7 && $evaluacion->v8 > $evaluacion->v9)
    //             {
    //                 $v2_aux = $evaluacion->v2 + 1;

    //                 if($evaluacion->v7 > $evaluacion->v9)
    //                 {
    //                     $v1_aux = $evaluacion->v1;
    //                     $v3_aux = $evaluacion->v3 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v1_aux = $evaluacion->v1 - 1;
    //                     $v3_aux = $evaluacion->v3;
    //                 }
    //             }

    //             if($evaluacion->v9 > $evaluacion->v7 && $evaluacion->v9 > $evaluacion->v8)
    //             {
    //                 $v3_aux = $evaluacion->v3 + 1;

    //                 if($evaluacion->v7 > $evaluacion->v8)
    //                 {
    //                     $v1_aux = $evaluacion->v1;
    //                     $v2_aux = $evaluacion->v2 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v1_aux = $evaluacion->v1 -1;
    //                     $v2_aux = $evaluacion->v2;
    //                 }
    //             }

    //         }
    //         else
    //         {
    //             if ($evaluacion->v1 == $evaluacion->v2)
    //             {
    //                 $v3_aux = $evaluacion->v3;

    //                 if($evaluacion->v7 > $evaluacion->v8)
    //                 {
    //                     $v1_aux = $evaluacion->v1 + 1;
    //                     $v2_aux = $evaluacion->v2 - 1;
    //                 }
    //                 else{
    //                     $v1_aux = $evaluacion->v1 - 1;
    //                     $v2_aux = $evaluacion->v2 + 1;
    //                 }

    //             }
    //             if ($evaluacion->v2 == $evaluacion->v3)
    //             {
    //                 $v1_aux = $evaluacion->v1;

    //                 if($evaluacion->v8 > $evaluacion->v9)
    //                 {
    //                     $v2_aux = $evaluacion->v2 + 1;
    //                     $v3_aux = $evaluacion->v3 - 1;
    //                 }
    //                 else{
    //                     $v2_aux = $evaluacion->v2 - 1;
    //                     $v3_aux = $evaluacion->v3 + 1;
    //                 }
    //             }

    //             if ($evaluacion->v1 == $evaluacion->v3)
    //             {
    //                 $v2_aux = $evaluacion->v2;
    //                 if($evaluacion->v7 > $evaluacion->v9)
    //                 {
    //                     $v1_aux = $evaluacion->v1 + 1;
    //                     $v3_aux = $evaluacion->v3 - 1;
    //                 }
    //                 else{
    //                     $v1_aux = $evaluacion->v1 - 1;
    //                     $v3_aux = $evaluacion->v3 + 1;
    //                 }
    //             }
    //         }


    //         $affected = DB::table('evaluaciones_ex')
    //                 ->where('id', $evaluacion->id)
    //                 ->update(['v1' => $v1_aux,
    //                           'v2' => $v2_aux,
    //                           'v3' => $v3_aux ]);


    //     }

    //     Session::flash('message','Finalizo Análisis de Empates EmpateNucleoBGRN1');
    //     return redirect('home');
    // }

    // public function EmpateNucleoBGRN2()
    // {
    //     $evaluaciones = DB::select("SELECT * FROM cerebro_app.evaluaciones_ex where estado='FINALIZADA' and (v4=v5 or v5=v6 or v4=v6 or (v4=v5 and v5=v6))");

    //     foreach($evaluaciones as $evaluacion)
    //     {
    //         $v4_aux=0;
    //         $v5_aux=0;
    //         $v6_aux=0;

    //         if (($evaluacion->v4 == $evaluacion->v5) && ($evaluacion->v5 == $evaluacion->v6))
    //         {
    //             if($evaluacion->v10 > $evaluacion->v11 && $evaluacion->v10 > $evaluacion->v12)
    //             {
    //                 $v4_aux = $evaluacion->v4 + 1;

    //                 if($evaluacion->v11 > $evaluacion->v12)
    //                 {
    //                     $v5_aux = $evaluacion->v5;
    //                     $v6_aux = $evaluacion->v6 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v5_aux = $evaluacion->v5 - 1;
    //                     $v6_aux = $evaluacion->v6;
    //                 }
    //             }

    //             if($evaluacion->v11 > $evaluacion->v10 && $evaluacion->v11 > $evaluacion->v12)
    //             {
    //                 $v5_aux = $evaluacion->v5 + 1;

    //                 if($evaluacion->v10 > $evaluacion->v12)
    //                 {
    //                     $v4_aux = $evaluacion->v4;
    //                     $v6_aux = $evaluacion->v6 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v4_aux = $evaluacion->v4 - 1;
    //                     $v6_aux = $evaluacion->v6;
    //                 }
    //             }

    //             if($evaluacion->v12 > $evaluacion->v10 && $evaluacion->v12 > $evaluacion->v11)
    //             {
    //                 $v6_aux = $evaluacion->v6 + 1;

    //                 if($evaluacion->v10 > $evaluacion->v11)
    //                 {
    //                     $v4_aux = $evaluacion->v4;
    //                     $v5_aux = $evaluacion->v5 - 1;
    //                 }
    //                 else
    //                 {
    //                     $v4_aux = $evaluacion->v4 - 1;
    //                     $v5_aux = $evaluacion->v5;
    //                 }
    //             }

    //         }
    //         else
    //         {
    //             if ($evaluacion->v4 == $evaluacion->v5)
    //             {
    //                 $v6_aux = $evaluacion->v6;

    //                 if($evaluacion->v10 > $evaluacion->v11)
    //                 {
    //                     $v4_aux = $evaluacion->v4 + 1;
    //                     $v5_aux = $evaluacion->v5 - 1;
    //                 }
    //                 else{
    //                     $v4_aux = $evaluacion->v4 - 1;
    //                     $v5_aux = $evaluacion->v5 + 1;
    //                 }

    //             }
    //             if ($evaluacion->v5 == $evaluacion->v6)
    //             {
    //                 $v4_aux = $evaluacion->v4;

    //                 if($evaluacion->v11 > $evaluacion->v12)
    //                 {
    //                     $v5_aux = $evaluacion->v5 + 1;
    //                     $v6_aux = $evaluacion->v6 - 1;
    //                 }
    //                 else{
    //                     $v5_aux = $evaluacion->v5 - 1;
    //                     $v6_aux = $evaluacion->v6 + 1;
    //                 }
    //             }

    //             if ($evaluacion->v4 == $evaluacion->v6)
    //             {
    //                 $v5_aux = $evaluacion->v5;
    //                 if($evaluacion->v10 > $evaluacion->v12)
    //                 {
    //                     $v4_aux = $evaluacion->v4 + 1;
    //                     $v6_aux = $evaluacion->v6 - 1;
    //                 }
    //                 else{
    //                     $v4_aux = $evaluacion->v4 - 1;
    //                     $v6_aux = $evaluacion->v6 + 1;
    //                 }
    //             }
    //         }


    //         $affected = DB::table('evaluaciones_ex')
    //                 ->where('id', $evaluacion->id)
    //                 ->update(['v4' => $v4_aux,
    //                           'v5' => $v5_aux,
    //                           'v6' => $v6_aux ]);


    //     }

    //     Session::flash('message','Finalizo Análisis de Empates EmpateNucleoBGRN1');
    //     return redirect('home');


    // }


    // public function EmpateCaosBGRN1()
    // {
    //     $evaluaciones = DB::select("SELECT * FROM cerebro_app.evaluaciones_ex where estado='FINALIZADA' and (v7=v8 or v8=v9 or v7=v9 or (v7=v8 and v8=v9))");


    //     foreach($evaluaciones as $evaluacion)
    //     {
    //         $v7_aux=0;
    //         $v8_aux=0;
    //         $v9_aux=0;

    //         if (($evaluacion->v7 == $evaluacion->v8) && ($evaluacion->v8 == $evaluacion->v9))
    //         {
    //             $v7_aux = $evaluacion->v7 + 1;
    //             $v8_aux = $evaluacion->v8;
    //             $v9_aux = $evaluacion->v9 - 1;
    //         }
    //         else
    //         {
    //             if ($evaluacion->v7 == $evaluacion->v8)
    //             {
    //                 $v7_aux = $evaluacion->v7 + 1;
    //                 $v8_aux = $evaluacion->v8 - 1;

    //                 $v9_aux = $evaluacion->v9;
    //             }
    //             if ($evaluacion->v8 == $evaluacion->v9)
    //             {
    //                 $v7_aux = $evaluacion->v7;

    //                 $v8_aux = $evaluacion->v8 + 1;
    //                 $v9_aux = $evaluacion->v9 - 1;

    //             }

    //             if ($evaluacion->v7 == $evaluacion->v9)
    //             {
    //                 $v7_aux = $evaluacion->v7 + 1 ;
    //                 $v8_aux = $evaluacion->v8;
    //                 $v9_aux = $evaluacion->v9 - 1;

    //             }
    //         }


    //         $affected = DB::table('evaluaciones_ex')
    //                 ->where('id', $evaluacion->id)
    //                 ->update(['v7' => $v7_aux,
    //                           'v8' => $v8_aux,
    //                           'v9' => $v9_aux ]);


    //     }

    //     Session::flash('message','Finalizo Análisis de Empates Caos Nivel 1');
    //     return redirect('home');

    // }

    // public function EmpateCaosBGRN2()
    // {
    //     $evaluaciones = DB::select("SELECT * FROM cerebro_app.evaluaciones_ex where estado='FINALIZADA' and (v10=v11 or v11=v12 or v10=v12 or (v10=v11 and v11=v12))");

    //     foreach($evaluaciones as $evaluacion)
    //     {
    //         $v10_aux=0;
    //         $v11_aux=0;
    //         $v12_aux=0;

    //         if (($evaluacion->v10 == $evaluacion->v11) && ($evaluacion->v11 == $evaluacion->v12))
    //         {
    //             $v10_aux = $evaluacion->v10 - 1;
    //             $v11_aux = $evaluacion->v11;
    //             $v12_aux = $evaluacion->v12 + 1;
    //         }
    //         else
    //         {
    //             if ($evaluacion->v10 == $evaluacion->v11)
    //             {
    //                 $v10_aux = $evaluacion->v10 - 1;
    //                 $v11_aux = $evaluacion->v11 + 1;

    //                 $v12_aux = $evaluacion->v12;
    //             }
    //             if ($evaluacion->v11 == $evaluacion->v12)
    //             {
    //                 $v10_aux = $evaluacion->v10;
    //                 $v11_aux = $evaluacion->v11 - 1;
    //                 $v12_aux = $evaluacion->v12 + 1;

    //             }

    //             if ($evaluacion->v10 == $evaluacion->v12)
    //             {
    //                 $v10_aux = $evaluacion->v10 - 1 ;
    //                 $v11_aux = $evaluacion->v11;
    //                 $v12_aux = $evaluacion->v12 + 1;

    //             }
    //         }


    //         $affected = DB::table('evaluaciones_ex')
    //                 ->where('id', $evaluacion->id)
    //                 ->update(['v10' => $v10_aux,
    //                           'v11' => $v11_aux,
    //                           'v12' => $v12_aux ]);


    //     }

    //     Session::flash('message','Finalizo Análisis de Empates Caos Nivel 2');
    //     return redirect('home');

    // }


    // public function reprocesoBGR()
    // {
    //     $evaluaciones = DB::table('evaluaciones_ex')
    //     ->where('evaluaciones_ex.v1', 0)
    //     ->where('evaluaciones_ex.v12', 0)
    //     ->where('evaluaciones_ex.estado', 'FINALIZADA')
    //     ->select('evaluaciones_ex.id','estado' )
    //     ->limit(10)
    //     ->get();



    //     foreach($evaluaciones as $evaluacion)
    //         {
    //             $this->evaluarNucleo($evaluacion->id,'PIONERO','v1');
    //             $this->evaluarNucleo($evaluacion->id,'ADAPTADOR TEMPRANO','v2');
    //             $this->evaluarNucleo($evaluacion->id,'MAYORIA TEMPRANA','v3');
    //             $this->evaluarNucleo($evaluacion->id,'PRAGMATICO','v4');
    //             $this->evaluarNucleo($evaluacion->id,'CONSERVADOR','v5');
    //             $this->evaluarNucleo($evaluacion->id,'ESCEPTICO','v6');

    //             $this->nucleoFinal($evaluacion->id);
    //             $this->caosFinal($evaluacion->id);
    //         }


    //     Session::flash('message','Finalizo tarea ...');
    //         return redirect('home');
    // }



    // public function usuariosBGR()
    // {

    //     session(['empresa_id' => Auth::user()->empresa_id]);

    //     $usuarios = DB::table('users')
    //     ->join('evaluaciones_ex', 'users.id', '=', 'evaluaciones_ex.usuario_id')
    //     ->join('departamentos', 'users.departamento', '=', 'departamentos.id')
    //     ->where('users.empresa_id','=',Auth::user()->empresa_id)
    //     //->where('evaluaciones_ex.estado','FINALIZADA')
    //     //->where('evaluaciones_ex.v1',0)
    //     ->orderBy('users.name', 'asc')
    //     ->select('users.identificacion','users.name','users.email','evaluaciones_ex.slug as evaluacion_slug',
    //             'evaluaciones_ex.estado as evaluacion_estado','departamentos.nombre as departamento')
    //     ->get();

    //     return view('BGR.h1.usuarios.listar_usuarios',compact('usuarios'));



    //     //        ->paginate(20);



    //     //return view('BGR.h1.usuarios.listar_usuarios',['usuarios' => $usuarios]);
    // }




}
