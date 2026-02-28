@extends('layouts.app')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


{!! Form::model($variable,['class'=>'form-horizontal', 'route' => ['variable.update',$variable->slug], 'method' => 'PUT']) !!}
     @csrf
    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Actualizar Variable
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput"><b>Herramienta: </b> {{$variable->herramienta}}</label>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput"><b>Tipo: </b> {{$variable->tipo}}</label>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Descripción</label>
                                        <input type="text" name="descripcion" id="descripcion" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$variable->descripcion}}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Detalle</label>
                                        <input type="text" name="detalle" id="detalle" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$variable->descripcion2}}">
                                    </div>
                                </div>                              
                            </div>
                            <br><br>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Actualizar') }}
                                </button>
                                {!! link_to_route('variable.index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
