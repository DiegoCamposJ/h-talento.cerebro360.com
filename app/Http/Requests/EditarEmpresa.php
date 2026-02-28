<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditarEmpresa extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [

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
            'nombre.required'  => 'Ingrese el Nombre de la Empresa',
            'representante.required'  => 'Ingrese el representante de la Empresa',
            'ciudad.required'  => 'Ingrese la ciudad de la Empresa',
            // 'tarifa1.required'  => 'Ingrese la tarifa de los test de esta empresa',
        ];
    }
}
