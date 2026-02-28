@extends('layouts.app')

@section('title', 'Levatamiento Cargos')
@section('content')


<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>{{ $cargo->empresa .' - '. $cargo->nombre_cargo }} </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                            RESPONSABLES DE LA DEFINICIÓN DEL CARGO
                    </div>
                    <br>
                    <table class="table m-0 table-striped table-sm">
                        <thead class="bg-info-900">
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Evaluador</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">...</th>
                        </thead>
                        <tbody>
                            @foreach($evaluaciones as $evaluacion)
                            <tr>
                                <td class="text-center">{{$evaluacion->evaluador}}</td>
                                <td class="text-left">  {{$evaluacion->apellido . ' '. $evaluacion->nombre}}</td>
                                <td class="text-center">{{$evaluacion->estado}}</td>
                                <td class="text-center">
                                    @if($evaluacion->estado == 'ABANDONADA')
                                        {!! link_to_route('evaluacioncargo.reiniciar', $title = 'Reiniciar Test', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-warning  waves-effect waves-themed'])  !!}
                                    @endif
                                    @if($evaluacion->estado == 'PENDIENTE')
                                        {!! link_to_action('CargoController@formCambiarEvaluador', $title = 'Cambiar Evaluador', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-info  waves-effect waves-themed'])  !!}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br/>


                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
    </div>
</div>

@endsection
