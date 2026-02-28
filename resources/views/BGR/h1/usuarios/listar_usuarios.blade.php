@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    USUARIOS BGR
                </h2>
                {{-- <div class="panel-toolbar">
                    <a href="{{ URL::to('nuevoBGR') }}" class="btn btn-sm btn-primary waves-effect waves-themed">
                        <span> Nuevo Usuario</span>
                    </a>
                </div> --}}
            </div>
        <div class="panel-container show">
            <div class="panel-content">
                <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-info-900">
                      <th class="text-center">Nombre</th>
                      <th class="text-center">Identificación</th>
                      <th class="text-center">Email</th>
                      <th class="text-center">Departamento</th>
                      <th class="text-center">Evaluación</th>
                      <th class="text-center"></th>
                    </thead>
                    <tbody>
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td class="text-center">{{$usuario->name}}</td>
                        <td class="text-center">{{$usuario->identificacion}}</td>
                        <td class="text-center">{{$usuario->email}}</td>
                        <td class="text-center">{{$usuario->departamento}}</td>
                        <td class="text-center">{{$usuario->evaluacion_estado}}</td>
                        <td class="text-center">
                            @if($usuario->evaluacion_estado == 'FINALIZADA')
                                {!! link_to_action('EvaluacionExController@resultadoEva', $title = 'Resultado', $parameters = [$usuario->evaluacion_slug], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
                </table>
                <br />
                {{-- <div class="pagination justify-content-end">
                    {{ $usuarios->appends(Request::only(['id']))->setPath('')->render() }}
                </div> --}}

            </div>
        </div>
    </div>

    </div>
</div>

@endsection



