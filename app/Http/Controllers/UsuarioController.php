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

        if (auth()->user()->can('crear-usuario'))
        {
            $usuarios = DB::table('users')
            ->join('empresas', 'users.empresa_id', '=', 'empresas.id')
            ->where('users.estado','=','ACTIVO')
            ->select('users.*','empresas.nombre as nombreEmpresa')
            ->orderBy('users.id', 'desc')
            ->get();

            return view('usuarios.listar_usuarios',['usuarios' => $usuarios]);
        }
        return view('home');

    }


    public function create()
    {

        $empresas = DB::table('empresas')
                      ->orderBy('nombre')
                      ->select('nombre','id')
                      ->get();

        $empresas = $empresas->pluck('nombre', 'id')->toArray();

        $roles = DB::table('roles')
                        ->orderBy('name')
                        ->select('name','id')
                        ->where('id','!=',3)
                        ->where('id','!=',4)
                        ->get();
        $roles = $roles->pluck('name', 'name')->toArray();



        return view('usuarios.crear_usuario',['empresas' => $empresas,'roles'=>$roles]);



    }

    //CREAR USUARIO
    public function store(CrearUsuario $request)
    {
        $usuario = DB::table('users')
        ->where('email','=',trim($request->input('email')))
        ->select('users.*')
        ->first();

        // $validatedData = $request->validate([
        //     'empresa_id'        => 'required',
        //     'name'              => 'required|max:50',
        //     'identificacion'    => 'required|max:13',
        //     'email'             => 'required|email',
        //     'rol'               => 'required',

        // ]);

        $dt = Carbon::now();
        //$passTmp = Str::random(10);
        $passTmp = $this->generarClave();

        $usuario = User::create([
            'empresa_id'        => $request->input('empresa_id'),
            'slug'              => $dt->timestamp,
            'name'              => strtoupper($request->input('name')),
            'identificacion'    => $request->input('identificacion'),
            'email'             => trim($request->input('email')),
            'password'          => Hash::make($passTmp),
            'genero'            => '',
            'departamento'      => 0,
            'jefe'              => 0,
            'test'              => 0,
            'estado'            => 'ACTIVO',
            'rol'               => $request->input('rol')

             ]);

        $usuario->assignRole($request->input('rol'));

        $actualizacion = DB::table('personas')
                        ->where('email', trim($request->input('email')))
                        ->where('estado','ACTIVO')
                        ->update(['password' => Hash::make($passTmp),
                                   'pass' => $passTmp,
                                   'f_cambio_password' => Carbon::now()
                                ]);


        $details = [
            'nombre'    => $usuario->name,
            'password'  =>  $passTmp,
            'email'     => $usuario->email,
         ];

         //\Mail::to($usuario->email)->send(new \App\Mail\UsuarioCreado($details));
         //\Mail::to('diegocamposec@gmail.com')->send(new \App\Mail\UsuarioCreado($details));

        \Mail::to($usuario->email)
                       ->send(new \App\Mail\UsuarioCreado($details));

        Session::flash('message','Administrador registrado correctamente');

        return redirect('usuario');
    }

    public function show(Request $request, $id)
    {
        $usuario = DB::table('users')
        ->where('id','=',$id)
        ->select('name','email')
        ->first();


        $request->session()->put('tipo_edit', 'show');

        return view('usuarios.password',['usuario' => $usuario,'id' => $id]);
    }


    public function edit($id)
    {
        $dt = Carbon::now();

        $usuario = DB::table('users')
        ->where('id','=',$id)
        ->select('name','email','id')
        ->first();

        DB::table('users')
                ->where('id', $id)
                ->update([
                            'estado' => 'ACTIVO',
                            'updated_at' => $dt]);

                // Log::create(['tipo' => 'Actualizacion','descripcion'   => 'Actualizacion de Administrador','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
                $descripcion =  'Administrador activado ' . $usuario->name;
                Log::create(['tipo' => 'Activar','descripcion'   => $descripcion,'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

                Session::flash('message','El administrador fue activado');
                return redirect()->route('usuarios.inactivos', []);
    }


    public function update(Request $request, $id)
    {

        $dt = Carbon::now();
        $passTmp = $this->generarClave();

        $usuario = DB::table('users')
                ->where('id',$id)
                ->select('name','email')
                ->first();

        if ($request->session()->get('tipo_edit') == 'edit' )
        {

            DB::table('users')
            ->where('id', $id)
            ->update(['name' => strtoupper($request->input('name')),
                      'email' => $request->input('email'),
                      'estado'    => $request->input('estado')
                    ]);

            $descripcion =  'Datos administrador actualizados ' . $usuario->name;
            Log::create(['tipo' => 'Actualizacion','descripcion'   => $descripcion,'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

            $request->session()->forget('tipo_edit');
            Session::flash('message','Usuario actualizado correctamente');
            return redirect('usuarios');
        }
        else
        {

            if ($request->session()->get('tipo_edit') == 'eliminar' )
            {
                DB::table('users')
                ->where('id', $id)
                ->update([
                'estado' => 'INACTIVO',
                'password'      => Hash::make($passTmp),
                'updated_at' => $dt]);

                // Log::create(['tipo' => 'Actualizacion','descripcion'   => 'Actualizacion de Administrador','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
                $descripcion =  'Administrador eliminado ' . $usuario->name;
                Log::create(['tipo' => 'Eliminar','descripcion'   => $descripcion,'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

                $request->session()->forget('tipo_edit');
                Session::flash('message','Se inactivo al administrador seleccionado');

            }
            else{

                DB::table('users')
                ->where('id', $id)
                ->update([
                'password'          => Hash::make($passTmp),
                'f_cambio_password' => $dt]);

                $details = [
                    'nombre'    => $usuario->name,
                    'password'  =>  $passTmp,
                    'email'     => $usuario->email,
                ];

                $descripcion =  'Contraseña administrador actualizada ' . $usuario->name;
                Log::create(['tipo' => 'Actualizacion','descripcion'   => $descripcion,'usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);

                $request->session()->forget('tipo_edit');
                \Mail::to($usuario->email)->send(new \App\Mail\UsuarioCreado($details));
                Session::flash('message','La contraseña fue enviada al email del usuario');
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

    public function formInactivaUsuario(Request $request,$idUsuario)
    {
        $usuario = DB::table('users')
        ->where('id','=',$idUsuario)
        ->select('name','email')
        ->first();

        $request->session()->put('tipo_edit', 'eliminar');

        return view('usuarios.inactivar',['usuario' => $usuario,'idUsuario' => $idUsuario]);
    }

    public function usuariosInactivos()
    {

        if (auth()->user()->can('crear-usuario'))
        {
            $usuarios = DB::table('users')
            ->join('empresas', 'users.empresa_id', '=', 'empresas.id')
            ->where('users.estado','=','INACTIVO')
            ->select('users.*','empresas.nombre as nombreEmpresa')
            ->orderBy('users.id', 'desc')
            ->get();

            return view('usuarios.listar_usuarios_inactivos',['usuarios' => $usuarios]);
        }
        return view('home');

    }



}
