@extends('layouts.app')
@section('title', 'Crear Persona')
@section('content')

{!! Form::model($persona,['class'=>'form-horizontal', 'route' => ['persona.update',$persona->slug], 'method' => 'PUT']) !!}
     @csrf
    <div class="row">

        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Editar Persona
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Nombre</label>
                                <input type="text" name="nombre" id="nombre" class="form-control" value="{{$persona->nombre}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Apellido</label>
                                <input type="text" name="apellido" id="nombre" class="form-control" value="{{$persona->apellido}}">
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Identificación</label>
                                        <input type="text" name="identificacion" id="identificacion" class="form-control " value="{{$persona->identificacion}}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Sexo</label>
                                        {!!Form::select('sexo', ['M' => 'Masculino', 'F' => 'Femenino'], null,['class' => 'form-control']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Correo electrónico</label>
                                <input type="text" name="email" id="email" class="form-control" value="{{$persona->email}}">
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- <div class="form-group">
                                        <label class="form-label" for="simpleinput">Vinculado a la Empresa</label>
                                        {!!Form::select('colaborador', ['SI' => 'SI', 'NO' => 'NO'], null,['class' => 'form-control']) !!}
                                    </div> -->

                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Departamento de la Empresa</label>
                                        {!!Form::select('id_departamento', $departamentos, null, ['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Lider Departamento</label>
                                        {!!Form::select('lider', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Fecha de Nacimiento</label>
                                        <input type="date" name="fcertificado" id="fcertificado" class="form-control" >
                                    </div>

                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Estado</label>
                                        {!!Form::select('estado', ['ACTIVO' => 'ACTIVO', 'INACTIVO' => 'INACTIVO'], null,['class' => 'form-control']) !!}
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Actualizar') }}
                                </button>
                                &nbsp;  &nbsp;
                                {!! link_to_route('persona.show', $title = 'Cancelar', $parameters = [$empresa_slug], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}

                            </div>



                    </div>
                </div>
            </div>

        </div>
        <div class="col-sm-3">
        </div>
    </div>
{!!Form::close()!!}
@endsection
