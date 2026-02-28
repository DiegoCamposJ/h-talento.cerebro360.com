@extends('layouts.app')
@section('title', 'Editar Persona')
@section('content')
@include('alerts.danger')
@include('alerts.errors')

{!! Form::model($persona,['class'=>'form-horizontal', 'route' => ['persona.actualizar',$persona->slug], 'method' => 'PUT']) !!}
    @csrf
    <div class="row">
        <div class="col-lg-4"></div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Editar Persona</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="form-group">
                            <label class="form-label" for="nombre">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{$persona->nombre}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="apellido">Apellido</label>
                            <input type="text" name="apellido" id="apellido" class="form-control" value="{{$persona->apellido}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="identificacion">Identificación</label>
                            <input type="text" name="identificacion" id="identificacion" class="form-control" value="{{$persona->identificacion}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <input type="text" name="email" id="email" class="form-control" value="{{$persona->email}}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="empresa_id">Empresa</label>
                            {!!Form::select('empresa_id', $empresas, $persona->id_empresa, ['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0'])!!}
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="estado">Estado</label>
                            {!!Form::select('estado', ['ACTIVO' => 'ACTIVO', 'INACTIVO' => 'INACTIVO'], $persona->estado, ['class' => 'form-control'])!!}
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-secondary">{{ __('Actualizar') }}</button>
                            {!! link_to_route('personas.activas', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4"></div>
    </div>
{!!Form::close()!!}
@endsection
