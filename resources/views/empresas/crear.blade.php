@extends('layouts.app')
@section('content')
@section('title', 'Registrar Empresa')
@include('alerts.danger')
@include('alerts.errors')


{!!Form::open(['class'=>'form-horizontal', 'route' => 'empresa.store', 'method' => 'POST','files' => false])!!}

     @csrf
    <div class="row">

        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Registrar Empresa
                    </h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel waves-effect waves-themed" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">RUC</label>
                                    <input type="text" name="ruc" id="ruc" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" >
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Ciudad</label>
                                    <input type="text" name="ciudad" id="ciudad" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                                </div>
                                <div class="form-group" id="selectCapacitacion">
                                        <label class="form-label" for="simpleinput">Visualizar contraseñas</label>
                                        {!!Form::select('visualiza', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                <div class="form-group" id="selectConsultor">
                                        <label class="form-label" for="simpleinput">Es consultor</label>
                                        {!!Form::select('consultor', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Representante de la empresa</label>
                                    <input type="text" name="representante" id="representante" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                                </div>



                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Razon Social</label>
                                    <input type="text" name="nombre" id="nombre" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Telefono</label>
                                    <input type="text" name="telefono" id="telefono" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                                </div>

                                <div class="form-group" id="selectFacturacion">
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
                                <!-- <div class="form-group">
                                    <label class="form-label" for="simpleinput">Tarifa Test (USD)</label>
                                    <input type="number" name="tarifa1" id="tarifa1" value="0"
                                    class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                                </div> -->

                            </div>
                        </div>
                        <br><br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-secondary">
                                        {{ __('Registrar') }}
                                    </button>
                                    {!! link_to_route('empresa.index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                                </div>
                            </div>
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
