@extends('layouts.app')
@section('title', 'Empresas')
@section('content')
@include('alerts.danger')
@include('alerts.errors')



{!! Form::open(array('action' => array('EmpresaController@registrarPago', $evaluacion->slug_evaluacion), 'method' => 'POST', 'files' => true))  !!}
@csrf
    <div class="row">
        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-2" class="panel">
                <div class="panel-hdr">
                    <h2>
                    CONTABILIZAR EVALUACIÓN
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <b>Empresa:</b> <label for=""> {{ $evaluacion->empresa }}</label> <br>
                        <b>Campaña:</b> <label for=""> {{ $evaluacion->campana }}</label> <br>
                        <b>Evaluado:</b> <label for="">{{ $evaluacion->apellido . ' ' . $evaluacion->nombre}}</label> <br>
                        <b>F.Finalización:</b> <label for="">{{ $evaluacion->f_fin }}</label>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>
                                &nbsp;
                                {!! link_to_action('EmpresaController@listarContabilidad', $title = 'Cancelar', $parameters = [$evaluacion->slug_empresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                            </div>
                        </div>
                    </div>
                    <br>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
        </div>
    </div>
{!!Form::close()!!}
@stop
