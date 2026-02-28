<?php

namespace App\Http\Controllers;

use App\Profesion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;


class ProfesionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        if (auth()->user()->can('crear-usuario'))
        {
            $profesiones = DB::table('profesiones')
            ->where('profesiones.estado','=','ACTIVO')
            ->select('profesiones.*')
            ->get();

            //dd($profesiones);

            return view('profesiones.listar',['profesiones' => $profesiones]);
        }
        return view('home');
    }


    public function create()
    {
        return view('profesiones.crear_profesion');
    }


    public function store(Request $request)
    {
        $dt = Carbon::now();

        $validatedData = $request->validate([
            'descripcion' => 'required',
            'azul'        => 'required',
            'verde'       => 'required',
            'rojo'        => 'required',
            'amarillo'    => 'required',
            'tipo'        => 'required',

        ]);

        $profesion = Profesion::create([
            'slug'              => 'pro'.Str::random(5).$dt->timestamp,
            'descripcion'       => strtoupper($request->input('descripcion')),
            'azul'              => $request->input('azul'),
            'verde'             => $request->input('verde'),
            'rojo'              => $request->input('rojo'),
            'amarillo'          => $request->input('amarillo'),
            'tipo'              => $request->input('tipo'),
            'estado'            => 'ACTIVO',
            'usuario_registra'  => Auth::user()->email,
             ]);



        Session::flash('message','Profesión registrada correctamente');

        return redirect('profesion');
    }


    public function show($slugProfesion)
    {
        $profesion = DB::table('profesiones')
                      ->where('slug',$slugProfesion)
                      ->select('profesiones.*')
                      ->first();        

        $universidades = DB::table('universidades')
        ->join('profesiones_universidad', 'universidades.id', '=', 'profesiones_universidad.id_universidad')
        ->where('universidades.estado','=','ACTIVO')
        ->where('profesiones_universidad.id_profesion','=',$profesion->id)
        ->select('universidades.nombre','universidades.tipo','universidades.slug')
        ->get();

        $uni_pro = DB::table('profesiones_universidad')
        ->where('id_profesion','=',$profesion->id)        
        ->pluck('id_universidad')->toArray();


        $universidades2 = DB::table('universidades')        
        ->where('estado','=','ACTIVO')
        ->whereNotIn('id', $uni_pro)        
        ->orderBy('nombre')
        ->pluck('nombre', 'slug');

        $universidades2->prepend('--Seleccione--',0);
       
        return view('profesiones.universidades',[   'profesion'         => $profesion, 
                                                    'universidades'     => $universidades,
                                                    'universidades2'    => $universidades2
                                                    ]);
    }


    public function edit($slugProfesion)
    {
        $profesion = DB::table('profesiones')
                      ->where('slug',$slugProfesion)
                      ->select('profesiones.*')
                      ->first();

        return view('profesiones.editar_profesion',['profesion' => $profesion]);
    }


    public function update(Request $request, $slugProfesion)
    {
        $validatedData = $request->validate([
            'descripcion' => 'required',
            'azul'        => 'required',
            'verde'       => 'required',
            'rojo'        => 'required',
            'amarillo'    => 'required',
            'tipo'        => 'required',

        ]);


        DB::table('profesiones')
            ->where('slug', $slugProfesion)
            ->update(['descripcion'  => strtoupper($request->input('descripcion')),
                      'azul'     => $request->input('azul'),
                      'verde'    => $request->input('verde'),
                      'rojo'     => $request->input('rojo'),
                      'amarillo' => $request->input('amarillo'),
                      'tipo'     => $request->input('tipo'),
                    ]);

            Session::flash('message','Profesión actualizada correctamente');
            return redirect('profesion');
    }


    public function destroy(Profesion $profesion)
    {
        //
    }

    public function eliminarProfesion($slugProfesion)
    {
        DB::table('profesiones')
        ->where('slug', $slugProfesion)
        ->update(['estado'            => 'INACTIVO',
                  'usuario_actualiza'  => Auth::user()->email,
                ]);

        Session::flash('message','Profesión elimanda correctamente');
        return redirect('profesion');
    }

    public function incluirUniversidad(Request $request, $slugProfesion)
    {
        $validatedData = $request->validate([
            'universidades2' => 'required|max:60'
        ]);

        $profesion = DB::table('profesiones')
                      ->where('slug',$slugProfesion)
                      ->select('profesiones.*')
                      ->first();
    
        $universidad = DB::table('universidades')
                      ->where('slug',$request->input('universidades2'))
                      ->select('universidades.*')
                      ->first();

        

        DB::table('profesiones_universidad')->insert([
            'id_profesion'      => $profesion->id,
            'id_universidad'    => $universidad->id
        ]);

        return redirect()->route('profesion.show', [$profesion->slug]);        

    }
    public function eliminarUniversidadProfesion($slugProfesion,$slugUniversidad)
    {
        $profesion = DB::table('profesiones')
                      ->where('slug',$slugProfesion)
                      ->select('profesiones.*')
                      ->first();
    
        $universidad = DB::table('universidades')
                      ->where('slug',$slugUniversidad)
                      ->select('universidades.*')
                      ->first();

        DB::table('profesiones_universidad')
        ->where('id_profesion',   $profesion->id)
        ->where('id_universidad', $universidad->id)
        ->delete();

       
        return redirect()->route('profesion.show', [$profesion->slug]);        
    }



    
}
