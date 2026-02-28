@extends('layouts.app')
@section('title', 'Nueva Carrera')
@section('content')


{!!Form::open(['class'=>'form-horizontal', 'route' => 'carrera.store', 'method' => 'POST','files' => false])!!}

     @csrf
    <div class="row">

        <div class="col-lg-4">
        </div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Nueva Carrera
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Carrera</label>
                                <input type="text" name="carrera" id="carrera" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Azul</label>
                                <input type="text" name="azul" id="azul" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Verde</label>
                                <input type="text" name="verde" id="verde" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Rojo</label>
                                <input type="text" name="rojo" id="rojo" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Amarillo</label>
                                <input type="text" name="amarillo" id="amarillo" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>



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
        <div class="col-lg-4">
        </div>
    </div>
{!!Form::close()!!}
@endsection
