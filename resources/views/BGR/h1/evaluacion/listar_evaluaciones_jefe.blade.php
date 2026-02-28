@extends('layouts.app')
@section('title', 'Evaluación')
@section('content')


<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    EVALUACIÓN AL PERSONAL
                </h2>
            </div>

            <div class="panel-container show">
                <div class="panel-content">
                    <table class="table m-0 table-striped table-sm">
                        <thead class="bg-info-900">
                        <th class="text-center">Evaluacion</th>
                        <th class="text-center">Colaborador</th>
                        <th class="text-center"></th>
                        </thead>
                        <tbody>
                        @foreach($evaluaciones as $evaluacion)
                        <tr>
                            <td class="text-center">{{$evaluacion->nombre}}</td>
                            <td class="text-center">{{$evaluacion->evaluado}}</td>
                            <td class="text-center">
                                {!! link_to_action('EvaluacionExController@preguntasEvaluado', $title = 'Evaluar', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                    </table>
                    <br />
                    <div class="pagination justify-content-end">
                        {{ $evaluaciones->appends(Request::only(['id']))->setPath('')->render() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
