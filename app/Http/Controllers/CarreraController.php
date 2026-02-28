<?php

namespace App\Http\Controllers;

use App\Carrera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;


class CarreraController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        if (auth()->user()->can('crear-usuario'))
        {
            $carreras = DB::table('carreras')
            ->join('listas', 'carreras.tipo', '=', 'listas.valor')
            ->where('carreras.estado','=','ACTIVO')
            ->where('listas.tipo','=','TIPO_CARRERA')
            ->select('carreras.*','listas.descripcion as tipo_carrera')
            ->orderBy('id', 'desc')
            ->get();

            return view('carreras.listar_carreras',['carreras' => $carreras]);
        }
        return view('home');
    }


    public function create()
    {
        return view('carreras.crear_carrera');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'carrera'     => 'required',
            'azul'        => 'required',
            'verde'       => 'required',
            'rojo'        => 'required',
            'amarillo'    => 'required',

        ]);

        $carrera = Carrera::create([
            'carrera'     => $request->input('carrera'),
            'azul'        => $request->input('azul'),
            'verde'       => $request->input('verde'),
            'rojo'        => $request->input('rojo'),
            'amarillo'    => $request->input('amarillo'),
            'estado'      => 'ACTIVO'
             ]);



        Session::flash('message','Carrera registrada correctamente');

        return redirect('carrera');
    }


    public function show(Carrera $carrera)
    {
        //
    }


    public function edit($id)
    {
        $carrera = DB::table('carreras')
                      ->where('id',$id)
                      ->select('carreras.*')
                      ->first();

                 $tipo_carrera = DB::table('listas')
                      ->select('descripcion','valor')
                      ->where('estado','ACTIVO')
                      ->where('tipo','TIPO_CARRERA')
                      ->orderBy('descripcion')
                      ->pluck('descripcion', 'valor');

                  $tipo_carrera->prepend('--Seleccione--',0);


        return view('carreras.editar_carrera',['carrera' => $carrera,'tipo_carrera' => $tipo_carrera]);
    }


    public function update(Request $request, $id)
    {
        DB::table('carreras')
            ->where('id', $id)
            ->update(['carrera'  => strtoupper($request->input('carrera')),
                      'azul'     => $request->input('azul'),
                      'verde'    => $request->input('verde'),
                      'rojo'     => $request->input('rojo'),
                      'amarillo' => $request->input('amarillo'),
                      'tipo'     => $request->input('id_tipo'),


                    ]);

            Session::flash('message','Carrera actualizada correctamente');
            return redirect('carrera');
    }


    public function destroy($id)
    {

    }

    public function eliminarCarrera($id)
    {


        DB::table('carreras')
        ->where('id', $id)
        ->update(['estado'  => 'INACTIVO']);

        Session::flash('message','Carrera eliminada correctamente');
        return redirect('carrera');
    }




}
