@extends('layouts.app')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


{!! Form::model($evaluacion,['class'=>'form-horizontal', 'route' => ['evaluacionB4L.update',$evaluacion->slugEvaluacion], 'method' => 'PUT']) !!}

     @csrf
    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Reiniciar Test de Levatamiento de Cargo
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="form-group">
                            <label class="form-label" for="simpleinput">Cargo: {{$evaluacion->Cargo}}</label>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="simpleinput">Responsable: {{$evaluacion->Apellido . ' ' . $evaluacion->Nombre}}</label>
                        </div>
                    </div>
                    <br>
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-warning waves-effect waves-themed">
                            {{ __('Reiniciar') }}
                        </button>
                        {!! link_to_action('CargoController@verResponsables', $title = 'Cancelar', $parameters = [$evaluacion->CargoSlug], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                    </div>
                    <br>
                </div>
            </div>

        </div>
        <div class="col-sm-3">
        </div>
    </div>
{!!Form::close()!!}
@endsection
