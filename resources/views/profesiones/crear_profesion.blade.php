@extends('layouts.app')
@section('title', 'Nueva Profesion')
@section('content')

@include('alerts.danger')
@include('alerts.errors')



{!!Form::open(['class'=>'form-horizontal', 'route' => 'profesion.store', 'method' => 'POST','files' => false])!!}

     @csrf
    <div class="row">
        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Nueva Profesión
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Descripción</label>
                                <input type="text" name="descripcion" id="descripcion" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                    <label class="form-label" for="simpleinput">Azul</label>
                                    <input type="text" name="azul" id="azul" class="form-control">
                                </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Verde</label>
                                        <input type="text" name="verde" id="verde" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="form-label" for="simpleinput">Rojo</label>
                                        <input type="text" name="rojo" id="rojo" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Amarillo</label>
                                    <input type="text" name="amarillo" id="amarillo" class="form-control">
                                </div>
                                </div>
                            </div>
                            <br><br>
                            <div class="form-group" id="selectTipo">
                                        <label class="form-label" for="simpleinput">Tipo</label>
                                        {!!Form::select('tipo', ['PROFESION' => 'PROFESION', 'TECNOLOGIA' => 'TECNOLOGIA', 'NUEVA' => 'NUEVA'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>
                            <br>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>

                                {!! link_to_action('CarreraController@index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                            </div>



                    </div>
                </div>
            </div>

        </div>
        <div class="col-sm-4">
        </div>
    </div>
{!!Form::close()!!}
@endsection
