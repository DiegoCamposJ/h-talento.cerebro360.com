<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearPersona extends FormRequest
{


    public function authorize()
    {
        if (auth()->user()->rol == 'superadmin' || auth()->user()->rol == 'admin')
        {
            return true;
        }        
        return false;
    }
    
    public function rules()
    {
        return [
            'nombre'            => 'required|max:100',
            'apellido'          => 'required|max:100',
            'identificacion'    => 'string|max:13',
            'email'             => 'required|email|unique:users,email', 
        ];
    }

    public function messages()
    {
        return [
            'nombre.required'           => 'Ingrese el nombre de la persona',
            'apellido.required'         => 'Ingrese el nombre de la persona',
            'identificacion.required'   => 'Ingrese la identificación de la persona',            
            'email.required'            => 'Ingrese el email del administrador',
            'email.unique'              => 'El email ya se encuentra registrado en el sistema, utilice la opción "Seleccionar Participante" o contacte a su administrador ',
            
        ];
    }
}
