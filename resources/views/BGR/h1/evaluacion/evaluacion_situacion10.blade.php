@extends('layouts.app')

@section('title', 'Evaluación')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


<div class="row">
    <div class="col-sm-1">
    </div>
    <div class="col-sm-10">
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
                    <span class="text-justify">
                        {{ $situacion->descripcion  }} <strong>  {{ $evaluado }}</strong>
                    </span>
                 <br><br>
                 <table class="table m-0 table-striped">
                    <thead class="bg-primary-500">
                        <th class="text-center"><strong>{{ $situacion->mensaje  }}</strong></th>
                        <th class="text-center"></th>
                        </thead>
                    <tbody>
                        @foreach($preguntas as $pregunta)
                        <tr>
                            <td class="text-justify" style="width: 70%"> <br><br> <strong>{{$pregunta->descripcion}}</strong></td>
                                <td class="text-center">
                                    {!! link_to_action('PreguntaExController@respuestasEvaluado', $title = 'Totalmente Acuerdo', $parameters = [$pregunta->slug,'TDC'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!} <br>
                                    {!! link_to_action('PreguntaExController@respuestasEvaluado', $title = 'De Acuerdo', $parameters = [$pregunta->slug,'DC'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!} <br>
                                    {!! link_to_action('PreguntaExController@respuestasEvaluado', $title = 'Neutral', $parameters = [$pregunta->slug,'NE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!} <br>
                                    {!! link_to_action('PreguntaExController@respuestasEvaluado', $title = 'En Desacuerdo', $parameters = [$pregunta->slug,'DE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!} <br>
                                    {!! link_to_action('PreguntaExController@respuestasEvaluado', $title = 'Totalmente Desacuerdo', $parameters = [$pregunta->slug,'TDE'], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!} <br>

                                </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-1">
    </div>
</div>

@endsection


