@extends('layouts.app')
@section('content')
    @include('alerts.danger')
    @include('alerts.errors')

    {!! Form::open(['route' => ['cambiaEvaluador.update', $evaluacion->slugEvaluacion], 'method' => 'PUT', 'class' => 'form-horizontal']) !!}
    @csrf
    <div class="row">
        <div class="col-sm-3"></div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Cambiar Evaluador</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="form-group">
                            <label class="form-label">Cargo: {{$evaluacion->Cargo}}</label>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Evaluador actual:
                                {{$evaluacion->Apellido . ' ' . $evaluacion->Nombre}}</label>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="persona_id">Nuevo Evaluador</label>
                            {!! Form::select('persona_id', $personas, null, ['class' => 'form-control form-control-sm']) !!}
                        </div>
                    </div>
                    <br>
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-info waves-effect waves-themed">Guardar</button>
                        {!! link_to_action('CargoController@verResponsables', $title = 'Cancelar', $parameters = [$evaluacion->CargoSlug], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                    </div>
                    <br>
                </div>
            </div>
        </div>
        <div class="col-sm-3"></div>
    </div>
    {!! Form::close() !!}
@endsection