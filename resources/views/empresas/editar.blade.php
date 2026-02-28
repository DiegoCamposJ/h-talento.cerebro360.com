@extends('layouts.app')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


{!! Form::model($empresa,['class'=>'form-horizontal', 'route' => ['empresa.update',$empresa->slug], 'method' => 'PUT']) !!}

     @csrf
    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Actualizar Empresa
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">RUC {{$empresa->ruc}}</label>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Razon Social</label>
                                        <input type="text" name="nombre" id="nombre" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$empresa->nombre}}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Ciudad</label>
                                        <input type="text" name="ciudad" id="ciudad" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$empresa->ciudad}}">
                                    </div>
                                    <div class="form-group" id="selectCapacitacion">
                                        <label class="form-label" for="simpleinput">Visualizar Contraseñas</label>
                                        {!!Form::select('visualiza', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                    </div>
                                    <div class="form-group" id="selectConsultor">
                                        <label class="form-label" for="simpleinput">Es consultor</label>
                                        {!!Form::select('consultor', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Representante de la empresa</label>
                                        <input type="text" name="representante" id="representante" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$empresa->representante}}">
                                    </div>


                                </div>
                                <div class="col-sm-6">

                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Telefono</label>
                                        <input type="text" name="telefono" id="telefono" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$empresa->telefono}}">
                                    </div>
                                    <div class="form-group" id="selectContabilizacopm">
                                        <label class="form-label" for="simpleinput">Controlar Contabilidad</label>
                                        {!!Form::select('facturacion', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                    </div>
                                    <div class="form-group" id="selectNotificacion">
                                    <label class="form-label" for="simpleinput">Notificaciones de Resultados</label>
                                    {!!Form::select('notificacion', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                <div class="form-group" id="selectDashboard">
                                    <label class="form-label" for="simpleinput">Acceso a Dashboard</label>
                                    <br>&nbsp;
                                    {!!Form::select('dashboard', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                </div>
                            </div>

                            <br><br>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Actualizar') }}
                                </button>
                                {!! link_to_route('empresa.index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
