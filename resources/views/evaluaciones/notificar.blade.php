@extends('layouts.app')
@section('content')
@section('title', 'Notificar Campaña')


{!! Form::model($campana,['class'=>'form-horizontal', 'route' => ['evaluacion.crearnoty',$campana->slug], 'method' => 'POST']) !!}

     @csrf
    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Notificar Masiva de Campaña
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                          <p>Las nuevas credenciales de acceso se enviarán por correo electrónico a cada participante de la campaña.</p>

                    </div>

                    <div class="panel-content">
                        <div class="form-group">
                            <label class="form-label" for="simpleinput">Empresa: {{$campana->empresa_nombre}}</label>
                        </div>
                    </div>
                    <div class="panel-content">
                        <div class="form-group">
                            <label class="form-label" for="simpleinput">Campaña: {{$campana->descripcion}}</label>
                        </div>
                    </div>
                    <br>
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-warning waves-effect waves-themed">
                            {{ __('Notificar') }}
                        </button>
                        {!! link_to_action('CampanaController@listarCampanas', $title = 'Cancelar', $parameters = [$campana->empresa_slug], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
