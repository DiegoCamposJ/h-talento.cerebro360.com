<?php
namespace App\Traits;

use App\Log;
use App\Pregunta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Auth;



trait LoginTrait
{
    public function comprobarEstado($idUsuario)
    {
        $estadoActivo = true;
        
        $usuario = DB::table('users')        
        ->where('id','=',$idUsuario)
        ->select('estado')
        ->first();

        if ($usuario->estado == 'INACTIVO')
        {
            $estadoActivo = false;
        }


        return $estadoActivo;        
    }



}
