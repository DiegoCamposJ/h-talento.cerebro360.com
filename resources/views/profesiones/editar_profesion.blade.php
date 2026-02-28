@extends('layouts.app')
@section('title', 'Editar Profesión')
@section('content')



{!! Form::model($profesion,['class'=>'form-horizontal', 'route' => ['profesion.update',$profesion->slug], 'method' => 'PUT']) !!}

     @csrf
    <div class="row">

        <div class="col-lg-4">
        </div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Editar Profesión</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Descripción</label>
                                <input type="text" name="descripcion" id="descripcion" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$profesion->descripcion}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Azul</label>
                                <input type="text" name="azul" id="azul" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$profesion->azul}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Verde</label>
                                <input type="text" name="verde" id="verde" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$profesion->verde}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Rojo</label>
                                <input type="text" name="rojo" id="rojo" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$profesion->rojo}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Amarillo</label>
                                <input type="text" name="amarillo" id="amarillo" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$profesion->amarillo}}">
                            </div>
                            <div class="form-group" id="selectTipo">
                                        <label class="form-label" for="simpleinput">Tipo</label>
                                        {!!Form::select('tipo', ['PROFESION' => 'PROFESION', 'TECNOLOGIA' => 'TECNOLOGIA', 'NUEVA' => 'NUEVA'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>


                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Actualizar') }}
                                </button>

                                {!! link_to_action('ProfesionController@index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
