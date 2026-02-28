<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactoEmail extends FormRequest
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
            'fname'     => 'required|min:5|max:30',            
            'email'     => ['required', 'string', 'email', 'max:30'],
            'subject'   => 'required|max:50',
            'message'   => 'required|max:300',
            'phone'     => 'required|min:7|max:10',

        ];
    }

    public function messages()
    {
        return [
            'fname.required'    => 'Ingrese su nombre',
            'lname.required'    => 'Ingrese su apellido',
            'email.required'    => 'Ingrese un email de contacto',
            'subject.required'  => 'Ingrese el asunto para la comunicación',
            'message.required'  => 'Ingrese el mensaje de la comunicación',
            'phone.required'    => 'Ingrese un número telefónico de contacto.',
        ];
    }
}
