@extends('layouts.app')

@section('title', 'Evaluación')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">

                    <div class="col-sm-6">
                        <h2>
                            {{ $situacion->titulo  }}
                        </h2>
                    </div>
                    <div class="col-sm-6 text-right">
                        {{ $tiempo ?? '' }}
                    </div>


            </div>

            <div class="panel-container show">
                <div class="panel-content">

                    @if($situacion->nombre == 'SITUACION1')
                        <span class="text-justify">
                            En un bosque muy antiguo habitan 6 animales:  La mariposa, el caballo, la golondrina, el toro, el elefante y el gato. <br><br>
                            A continuación encontrarás 4 situaciones especiales, cada uno de estos personajes tomará un rol protagónico con una sugerencia para resolver cada situación. Te pedimos que vayas escogiendo una a una en orden de importancia las soluciones que podrían ser más aplicables.
                        </span>
                        <br><br>
                    @endif
                    <span class="text-justify">
                        @if( $situacion->nombre  == 'SITUACION5' || $situacion->nombre == 'SITUACION6')
                            @if( Auth::user()->genero  == "F")
                                <strong>{{ $situacion->descripcion2  }}</strong>
                            @else
                                <strong>{{ $situacion->descripcion  }}</strong>
                            @endif

                        @else
                            <strong>{{ $situacion->descripcion  }}</strong>
                        @endif





                    </span>
                 <br><br>
                 <table class="table m-0 table-striped">
                    <thead class="bg-info-900">
                        <th class="text-center"><strong>{{ $situacion->mensaje  }}</strong></th>
                        <th class="text-center"></th>
                        </thead>
                    <tbody>
                        @foreach($preguntas as $pregunta)
                        <tr>

                            <td class="text-justify"><strong>{!!$pregunta->descripcion!!}</strong></td>
                            @if($situacion->nombre == 'SITUACION9')
                                <td class="text-center">
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'Totalmente Acuerdo', $parameters = [$pregunta->slug,'TDC'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'De Acuerdo', $parameters = [$pregunta->slug,'DC'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'Neutral', $parameters = [$pregunta->slug,'NE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'En Desacuerdo', $parameters = [$pregunta->slug,'DE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'Totalmente Desacuerdo', $parameters = [$pregunta->slug,'TDE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}

                                </td>

                            @else
                                <td class="text-center">
                                    {!! link_to_action('PreguntaExController@respuestaPregunta', $title = 'Seleccionar', $parameters = [$pregunta->slug,'parametroDC'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                </td>
                            @endif



                        </tr>
                        @endforeach
                    </tbody>
                </table>

                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
    </div>
</div>

@endsection


