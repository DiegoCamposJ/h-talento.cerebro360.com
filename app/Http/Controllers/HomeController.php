<?php

namespace App\Http\Controllers;

use App\Log;
use Auth;
use Illuminate\Http\Request;
use App\Traits\LoginTrait;

class HomeController extends Controller
{

    use LoginTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        // $clientIP = \Request::ip();
        // dd($clientIP);


        $estado = $this->comprobarEstado(Auth::user()->id);


        if ($estado == true)
        {
            Log::create(['tipo' => 'Acceso','descripcion'   => 'Ingreso al sistema','usuario_crea'  => Auth::user()->email, 'ip' => \Request::ip(), 'id_empresa'    => Auth::user()->empresa_id ]);
            return view('home');
        }
        else
        {
            auth()->logout();
            return redirect('/');
        }


    }
}
