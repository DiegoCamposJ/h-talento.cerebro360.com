<?php

namespace App\Http\Controllers;

use App\Variable;
use App\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Auth;

class VariableController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (auth()->user()->can('crear-empresa'))
        {
        
            $variables = DB::table('variables')
            ->join('herramientas', 'variables.herramienta_id', '=', 'herramientas.id')
            ->where('variables.estado','=','ACTIVO')            
            ->where('herramientas.estado','=','ACTIVO')            
            ->select('variables.*','herramientas.descripcion as herramienta')
            ->orderBy('variables.herramienta_id','ASC')
            ->orderBy('variables.tipo','ASC')
            
            ->get();
            
            
            
            return view('variables.listar',['variables' => $variables]);
        }
    }

    
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        //
    }

    
    public function show(Variable $variable)
    {
        //
    }

    
    public function edit($slugVariable)
    {
        if(auth()->user()->can('crear-empresa'))
        {
           $variable = DB::table('variables')
            ->join('herramientas', 'variables.herramienta_id', '=', 'herramientas.id')            
            ->where('variables.slug', $slugVariable)
            ->select('variables.*','herramientas.descripcion as herramienta')            
            ->first();
            
            return view('variables.editar',['variable' => $variable]);
        }


        //abort(403);
        return redirect('/home');
    }

    
    public function update(Request $request, $slug)
    {
        if (auth()->user()->can('crear-empresa'))
        {
            $validatedData = $request->validate([
                'descripcion' => 'required|max:200',
                'detalle'        => 'required|max:250'    
            ]);            
            
            DB::table('variables')
            ->where('slug', $slug)
            ->update(['descripcion'             => strtoupper($request->input('descripcion')),
                      'descripcion2'            => strtoupper($request->input('detalle')),                      
                      'usuario_actualiza'       => Auth::user()->email,                      
                      'updated_at'              => Carbon::now(),                      
                    ]);

            Session::flash('message','Variable actualizada correctamente');
            return redirect('variable');
        }
        return redirect('/home');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Variable  $variable
     * @return \Illuminate\Http\Response
     */
    public function destroy(Variable $variable)
    {
        //
    }
}
