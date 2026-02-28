<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Auth;

class LogController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (auth()->user()->can('crear-empresa'))
        {
            
            $logs = DB::table('logs')
            ->join('empresas', 'logs.id_empresa', '=', 'empresas.id')
            ->join('users', 'logs.usuario_crea', '=', 'users.email')
            ->select('logs.*','empresas.nombre as empresa','users.name as usuario')
            ->orderBy('logs.created_at', 'desc')
            ->take(1000)
            ->get();            
            
            //dd($logs);                     
            
            return view('logs.listar',['logs' => $logs]);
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

    
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
