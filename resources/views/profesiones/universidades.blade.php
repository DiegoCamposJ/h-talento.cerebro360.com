@extends('layouts.app')
@section('title', 'Incluir Universidad')
@section('content')

{!! Form::open(array('action' => array('ProfesionController@incluirUniversidad', $profesion->slug), 'method' => 'POST', 'files' => true))  !!}
     @csrf
    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>{{$profesion->descripcion}}</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="row">
                            <div class="col-sm-8">
                                <label class="form-label" for="simpleinput">Centro de Educación</label>
                                {!!Form::select('universidades2', $universidades2, null, ['class' => 'form-control form-control-sm']) !!}
                                
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="simpleinput">&nbsp;  </label><br>
                                <button type="submit" class="btn-sm btn-secondary">
                                    {{ __('Incluir Centro de Educación') }}
                                </button>
                            </div>
                        </div>
                        
                        <br>
                        <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-300">
                            <thead class="bg-info-900">
                            <th class="text-center">Centro de Educación</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center"></th>
                            </thead>
                            <tbody>
                                @foreach($universidades as $universidad)
                                <tr>
                                    <td class="text-left">  {{$universidad->nombre}}</td>
                                    <td class="text-left">  {{$universidad->tipo}}</td>
                                    <td class="text-center">
                                        {!! link_to_action('ProfesionController@eliminarUniversidadProfesion', $title = 'Eliminar', $parameters = [$profesion->slug,$universidad->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!}
                                    </td>
                                    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="form-group text-center">
                            {!! link_to_action('ProfesionController@index', $title = '&nbsp;&nbsp;Cerrar&nbsp;&nbsp;', $parameters = [], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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
