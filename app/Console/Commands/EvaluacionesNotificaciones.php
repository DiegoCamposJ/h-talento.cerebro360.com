<?php
namespace App\Console\Commands;

use App\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class EvaluacionesNotificaciones extends Command
{

  protected $signature = 'notificaciones:evaluaciones';


  protected $description = 'Email a usuarios';


  public function __construct()
  {
    parent::__construct();
  }


  public function handle()
  {
    // $collection = collect([2,5,8,10]);
    // $nlis = $collection->random();
    // $personas = DB::table('personas')
    // ->where('estado','PROCESO')
    //         ->select('personas.*')
    //         ->limit($nlis)
    //         ->get();

    // foreach($personas as $persona)
    // {
    //    $details = [
    //      'nombre'    => $persona->nombre,
    //      'password'  => $persona->pass,
    //      'email'     => trim($persona->email)
    //    ];

    //    \Mail::to(strtolower($persona->email))
    //    //->bcc('news@cerebro360.com')
    //    ->send(new \App\Mail\PersonaCreada($details));

    //    DB::table('personas')
    //                   ->where('id', $persona->id)
    //                   ->update(['notificado' => 1,
    //                             'estado'    => 'ACTIVO'
    //                 ]);

    // }

        $campana_batch = DB::table('campanas_batch')
        ->where('estado','!=','FINALIZADA')
        ->select('campanas_batch.*')
        ->first();

        $horaActual = Carbon::now();
        \Log::info('Hora actual: ' . $horaActual->format('H:i:s'));

        if($horaActual->format('H:i:s') > "18:00:00" && $campana_batch !== null)
        {
            $evaluaciones = DB::table('evaluaciones')
            ->where('campana_id', $campana_batch->campana_id)
            ->where('estado','PENDIENTE')
            ->where('tipo_creacion','BATCH')
            ->where('preguntas_creadas','NO')
            ->select('evaluaciones.*')
            ->limit(4)
            ->get();

            if ($evaluaciones->count() > 0)
            {
              $cnt = DB::table('preguntas')->count();


              foreach($evaluaciones as $evaluacion)
              {
                  $variables = DB::table('variables')
                  ->where('herramienta_id', $evaluacion->herramienta_id)
                  ->select('variables.*')
                  ->get();

                  $persona = DB::table('personas')
                  ->where('id',$evaluacion->persona_id)
                  ->select('personas.*')
                  ->first();

                  foreach($variables as $variable)
                  {
                      $cnt++;
                      DB::table('preguntas')->insert([
                          'slug'              => 'pr'.Str::random(6).strval($cnt),
                          'evaluacion_id'     => $evaluacion->id,
                          'variable_id'       => $variable->id,
                          'descripcion'       => $variable->descripcion,
                          'valor'             => 0,
                          'estado'            => 'ACTIVO',
                          'color'             => $variable->color,
                          'tipo'              => $variable->tipo,
                          'pareja'            => $variable->pareja,
                      ]);
                  }

                  $total_creadas = ($campana_batch->total_creadas + 1);

                  DB::table('campanas_batch')
                  ->where('id', $campana_batch->id)
                  ->update([
                          'estado'        => 'PROCESO',
                          'total_creadas' => $total_creadas
                        ]);

                  DB::table('evaluaciones')
                        ->where('slug', $evaluacion->slug)
                        ->update(['preguntas_creadas' => 'SI']);

                    $details = [
                          'nombre'    => $persona->nombre,
                          'password'  => $persona->pass,
                          'email'     => trim($persona->email)
                      ];

                      \Mail::to(strtolower($persona->email))
                      ->bcc('diego.campos@cerebro360.com')
                      ->send(new \App\Mail\PersonaCreada($details));



              }
            }
            else
            {
              DB::table('campanas_batch')
              ->where('id', $campana_batch->id)
              ->update([
                'estado' => 'FINALIZADA',
                'fecha_finalizacion' => Carbon::now()
              ]);
            }






        }
  }

}
