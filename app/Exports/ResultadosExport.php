<?php

namespace App\Exports;

use App\Persona;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResultadosExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {

        $campana = DB::table('campanas')
        ->join('herramientas', 'campanas.herramienta_id', '=', 'herramientas.id')
        ->where('campanas.slug','=',session('campanaSlug'))
        ->select('campanas.*','herramientas.nombre as herramienta')
        ->first();

        $evaluaciones = DB::table('evaluaciones')
        ->join('personas', 'evaluaciones.persona_id', '=', 'personas.id')
        ->select(
                 'personas.apellido',
                 'personas.nombre',
                 'personas.email',
                 'v1','v2','v3','v4','v5','v6','v7','v8',
                 'h_izqquierdo',
                 'h_derecho',
                 'neocortex',
                 'limbica',
                 'evaluaciones.estado'
                 )
        ->where('campana_id',$campana->id)
        ->get();

        //dd($evaluaciones);
        return $evaluaciones;
    }

    public function headings(): array
        {
            // Títulos de las columnas
            return [
                 'apellido',
                 'nombre',
                 'email',
                 'Q','U','A','D',
                 'Qc','Uc','Ac','Dc',
                 'HI',
                 'HD',
                 'Neocortex',
                 'Limbica',
                 'Estado'
                ];
        }
}
