<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearEmpresa extends FormRequest
{

    public function authorize()
    {
        if(auth()->user()->can('crear-empresa'))
        {
            return true;
        }
        return false;
    }

    public function rules()
    {
        return [
            'ruc'               => 'required|unique:empresas|min:5|max:15',
            'nombre'            => 'required|max:100',
            'ciudad'            => 'required|max:30',
            'representante'     => 'required|max:100',
            'telefono'          => 'required|max:15',
            'visualiza'         => 'required|min:2|max:2',
            'facturacion'       => 'required|min:2|max:2',
            'notificacion'      => 'required|min:2|max:2',
            'consultor'         => 'required|min:2|max:2',
            'dashboard'         => 'required|min:2|max:2',


        ];
    }

    public function messages()
    {
        return [
            'ruc.required' => 'Ingrese el RUC de la Empresa',
            'nombre.required'  => 'Ingrese el Nombre de la Empresa',
            'representante.required'  => 'Ingrese el representante de la Empresa',
            'ciudad.required'  => 'Ingrese la ciudad de la Empresa',
            // 'tarifa1.required'  => 'Ingrese la tarifa de los test de esta empresa',
        ];
    }


}
