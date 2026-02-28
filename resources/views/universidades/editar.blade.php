@extends('layouts.app')
@section('title', 'Editar Centro')
@section('content')



{!! Form::model($universidad,['class'=>'form-horizontal', 'route' => ['universidad.update',$universidad->slug], 'method' => 'PUT']) !!}

     @csrf
    <div class="row">

        <div class="col-lg-4">
        </div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Editar Centro Educativo</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">

                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Nombre</label>
                                <input type="text" name="nombre" id="nombre" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$universidad->nombre}}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Ciudad</label>
                                <input type="text" name="ciudad" id="ciudad" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0" value="{{$universidad->ciudad}}">
                            </div>

                            <div class="form-group" id="selectTipo">
                                        <label class="form-label" for="simpleinput">Tipo</label>
                                        {!!Form::select('tipo', ['INSTITUTO' => 'INSTITUTO', 'UNIVERSIDAD' => 'UNIVERSIDAD'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>


                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Actualizar') }}
                                </button>

                                {!! link_to_action('UniversidadController@index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
