<?php

namespace App\Imports;

use App\Persona;
use Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class PersonasImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $dt = Carbon::now();

        $Persona=Persona::create([
            'identificacion'        => $row[3],
            'slug'                  => Str::random(5).$dt->timestamp,
            'id_empresa'            => session('empresa_id'),
            'nombre'                => strtoupper($row[1]),
            'apellido'              => strtoupper($row[0]),
            'sexo'                  => $row[4],
            'email'                 => trim($row[2]),
            'password'              => '',
            'estado'                => 'PROCESO',
            'acceso_capacitacion'   => session('capacitacion'),           

        ]);

        return $Persona;


    }
}
