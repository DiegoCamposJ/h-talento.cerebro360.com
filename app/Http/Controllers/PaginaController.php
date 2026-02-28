<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Route;
use App\Http\Requests\ContactoEmail;
use App\Http\Requests\VendedorEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Traits\PersonaTrait;
use Mail;
use App\Mail\UACMail;



class PaginaController extends Controller
{

    use PersonaTrait;

    public function index()
    {
        return redirect('/');
    }

    public function masterMind(Request $request)
    {


        $rules = ['captcha' => 'required|captcha'];
        $validator = validator()->make(request()->all(), $rules);

        if ($validator->fails())
        {
            Session::flash('message-error','El campo de verificación es incorrecto');
            return redirect('master');
        }

        $details = [
            'nombre'    => strtoupper ($request->input('fname') . ' ' . $request->input('lname')),
            'asunto'    => strtoupper ($request->input('subject')),
            'mensaje'   => $request->input('message'),
            'email'     => $request->input('email'),
            'telefono'  => $request->input('phone')
                ];

        \Mail::to('paola.saenz@cerebro360.com')
        ->bcc('brenda.ortega@cerebro360.com')
        ->send(new \App\Mail\MasterMail($details));

        Session::flash('message','Consulta registrada correctamente');
        return redirect('master');
    }


    public function store(ContactoEmail $request)
    {

        $rules = ['captcha' => 'required|captcha'];
        $validator = validator()->make(request()->all(), $rules);

        if ($validator->fails())
        {
            Session::flash('message-error','El campo de verificación es incorrecto');
            return redirect('/#contact-section');
        }

        $details = [
            'nombre'    => strtoupper ($request->input('fname') . ' ' . $request->input('lname')),
            'asunto'    => strtoupper ($request->input('subject')),
            'mensaje'   => $request->input('message'),
            'email'     => $request->input('email'),
            'telefono'  => $request->input('phone')
                ];

        // \Mail::to('pilar.espinosa@cerebro360.com')
        // ->cc('brenda.ortega@cerebro360.com')
        \Mail::to('brenda.ortega@cerebro360.com')
        ->send(new \App\Mail\PaginaMail($details));

        Session::flash('message','Formulario de contacto registrado correctamente');
        return redirect('/#contact');
    }



    //public function mailVentas(VendedorEmail $request)
    public function mailVentas(Request $request)
    {

        // $rules = ['captcha' => 'required|captcha'];
        //$validator = validator()->make(request()->all(), $rules);



        $rules = ['captcha' => 'required|captcha'];
        $validator = validator()->make(request()->all(), $rules);

        if ($validator->fails())
        {
            Session::flash('message-error','El campo de verificación es incorrecto');
            return redirect('/#registro');
        }

         $validatedData = $request->validate([
            'fname'     => 'required|min:5|max:30',
            'email'     => ['required', 'string', 'email', 'max:35'],
            'phone'     => 'required|min:7|max:10'
        ]);




        $details = [
            'nombre'    => strtoupper ($request->input('fname') . ' ' . $request->input('lname')),
            'asunto'    => 'INSCRIPCION CROMOSOMA DEL VENDEDOR',
            'mensaje'   => 'Solicita información sobre el curso, contactar',
            'email'     => $request->input('email'),
            'telefono'  => $request->input('phone')
                ];

        // \Mail::to('pilar.espinosa@cerebro360.com')
        // ->cc('brenda.ortega@cerebro360.com')
        \Mail::to('brenda.ortega@cerebro360.com')
        ->send(new \App\Mail\PaginaMail($details));

        Session::flash('message','Formulario de contacto registrado correctamente');
        return redirect('vendedor/#registro');
    }

    public function recuperarClave()
    {
        Auth::logout();
        if (is_null(auth()->user()))
            return view('auth.recuperar');
        else
            return redirect('/');
    }

    public function generaNuevaClave(Request $request)
    {
        $validatedData = $request->validate([
            //'email'  => 'required|email:rfc,dns',
            'email'  => 'required|email',

        ]);

        $usuario = DB::table('users')
        ->select('users.*')
        ->where('email', $request->input('email'))
        ->where('estado','ACTIVO')
        ->first();


        if (is_null($usuario))
            {
            Session::flash('message-error', 'La cuenta no se encuentra registrada');
            return view('auth.recuperar');
            }
       else
           {
                $respuestaclave = $this->nuevaClave($request->input('email'));
                Session::flash('message', $respuestaclave);
                return redirect('/login');
           }
    }


}
