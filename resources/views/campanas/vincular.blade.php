@extends('layouts.app')
@section('title', 'Registrar Campaña')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


 {!!Form::open(['class'=>'form-horizontal', 'route' => 'campana.store', 'method' => 'POST','files' => false])!!}
     @csrf
    <div class="row">

        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Vincular Campaña - {{ $campana->descripcion }}
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Campañas de la Empresa</label>
                                {!!Form::select('campana_id', $campanas_empresa, null, [ 'id'=>'campana_id', 'class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>


                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Vincular') }}
                                </button>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                {!! link_to_action('CampanaController@listarCampanas', $title = 'Cancelar', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                            </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-sm-4">
        </div>
    </div>
{!!Form::close()!!}
@stop


