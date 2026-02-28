<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearUsuario extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'empresa_id'        => 'integer',
            'name'              => 'required|max:100',
            'identificacion'    => 'string|max:13',
            'email' => 'required|email|unique:users,email',
            'rol'               => 'required|max:20',
            //'password' => ['required', 'string', 'min:8', 'confirmed'],
            //'email'        => 'required|email:rfc,dns',


        ];
    }

    public function messages()
    {
        return [
            'name.required'             => 'Ingrese el nombre del administrador',
            'identificacion.required'   => 'Ingrese la identificación del administrador',
            'email.required'            => 'Ingrese el email del administrador',
            'email.unique'              => 'El email ya se encuentra registrado, verifique que no se encuentre en la lista de ADMINISTRADORES INACTIVOS',
            'empresa_id.required'       => 'Seleccione la empresa a la que pertenece el administrador',

            'rol.required'              => 'Ingrese el rol del administrador',
        ];
    }
}
