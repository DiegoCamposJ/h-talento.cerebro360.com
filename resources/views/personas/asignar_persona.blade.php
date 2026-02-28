@extends('layouts.app')
@section('title', 'Asignar Persona a la Campaña')
@section('content')
@include('alerts.danger')

{!! Form::open(array('action' => array('PersonaController@guardarPersonaAsignada', $campana_slug), 'method' => 'POST'))  !!}
     @csrf
    <div class="row">

        <div class="col-lg-4">
        </div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Personas registradas en el sistema
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                        <div class="form-group">
                            <label class="form-label" for="simpleinput">Personas</label>
                            {!!Form::select('slug', $personas, null, ['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                        </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>



                                {!! link_to_action('EvaluacionController@listarEvaluaciones', $title = 'Cancelar', $parameters = [ $campana_slug], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                            </div>



                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-4">
        </div>
    </div>
{!!Form::close()!!}
@endsection
