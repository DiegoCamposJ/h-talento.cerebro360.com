<?php

namespace App\Imports;

use App\PersonasCargas;
use Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class EvaluacionesImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    private $rowNumber = 1;
    public function model(array $row)
    {
        $dt = Carbon::now();

        if ($this->rowNumber  <=  session('nparticipantes') )
        {
            $Persona=PersonasCargas::create([
                'identificacion'        => $row[3],
                'id_campana'            => session('campana_id'),
                'nombre'                => strtoupper($row[1]),
                'apellido'              => strtoupper($row[0]),
                'sexo'                  => $row[4],
                'email'                 => trim($row[2]),

            ]);

            $this->rowNumber++;

            return $Persona;

        }

        return null;


    }
}
