@extends('layouts.app')
@section('title', 'Nuevo Centro')
@section('content')


{!!Form::open(['class'=>'form-horizontal', 'route' => 'universidad.store', 'method' => 'POST','files' => false])!!}

     @csrf
    <div class="row">
        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Nuevo Centro
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Nombre</label>
                                <input type="text" name="nombre" id="nombre" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Ciudad</label>
                                <input type="text" name="ciudad" id="ciudad" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>


                            <div class="form-group" id="selectTipo">
                                        <label class="form-label" for="simpleinput">Tipo</label>
                                        {!!Form::select('tipo', ['INSTITUTO' => 'INSTITUTO', 'UNIVERSIDAD' => 'UNIVERSIDAD'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>
                            <br>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>

                                {!! link_to_action('UniversidadController@index', $title = 'Cancelar', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
