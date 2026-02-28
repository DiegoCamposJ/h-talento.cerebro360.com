<?php

namespace App\Http\Controllers;

use App\Universidad;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class UniversidadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (auth()->user()->can('crear-usuario'))
        {
            $universidades = DB::table('universidades')
            ->where('estado','=','ACTIVO')
            ->select('universidades.*')
            ->get();

            //dd($universidades);

            return view('universidades.listar',['universidades' => $universidades]);
        }
        return view('home');
    }


    public function create()
    {
        return view('universidades.crear');
    }


    public function store(Request $request)
    {
        $dt = Carbon::now();

        $validatedData = $request->validate([
            'nombre'     => 'required',
            'ciudad'     => 'required',
            'tipo'       => 'required',

        ]);

        $universidad = Universidad::create([
            'slug'              => 'pro'.Str::random(5).$dt->timestamp,
            'nombre'            => strtoupper($request->input('nombre')),
            'ciudad'            => strtoupper($request->input('ciudad')),
            'tipo'              => $request->input('tipo'),
            'estado'            => 'ACTIVO',
            'usuario_registra'  => Auth::user()->email,
             ]);



        Session::flash('message','Centro educativo registrado correctamente');

        return redirect('universidad');
    }


    public function show(Universidad $universidad)
    {
        //
    }


    public function edit($slugUniversidad)
    {
        $universidad = DB::table('universidades')
        ->where('slug',$slugUniversidad)
        ->select('universidades.*')
        ->first();

return view('universidades.editar',['universidad' => $universidad]);
    }


    public function update(Request $request, $slugUniversidad)
    {
        $validatedData = $request->validate([
            'nombre' => 'required',
            'ciudad' => 'required',
            'tipo'        => 'required',

        ]);


        DB::table('universidades')
            ->where('slug', $slugUniversidad)
            ->update(['nombre'          => strtoupper($request->input('nombre')),
                      'ciudad'          => strtoupper($request->input('ciudad')),
                      'tipo'            => $request->input('tipo'),
                      'usuario_actualiza'  => Auth::user()->email,
                    ]);

            Session::flash('message','Centro actualizado correctamente');
            return redirect('universidad');
    }


    public function destroy($slugUniversidad)
    {
        DB::table('universidades')
        ->where('slug', $slugUniversidad)
        ->update(['estado'            => 'INACTIVO',
                  'usuario_actualiza'  => Auth::user()->email,
                ]);

        Session::flash('message','Centro elimando correctamente');
        return redirect('universidad');
    }

    public function eliminarUniversidad($slugUniversidad)
    {
        DB::table('universidades')
        ->where('slug', $slugUniversidad)
        ->update(['estado'            => 'INACTIVO',
                  'usuario_actualiza'  => Auth::user()->email,
                ]);

        Session::flash('message','Centro elimando correctamente');
        return redirect('universidad');
    }
}
