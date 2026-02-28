@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

    <div class="row">
        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-2" class="panel">
                <div class="panel-hdr">
                    <h2>
                        DEPARTAMENTOS
                    </h2>
                    <div class="panel-toolbar">
                        @can('crear-campana')
                            {!! link_to_action('DepartamentoController@crearDepartamento', $title = 'Nuevo Departamento', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-sm btn-info']) !!}
                        @endcan
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <table class="table m-0 table-striped table-sm">
                            <thead class="bg-info-900">
                                <th class="text-center">Nombre</th>
                                <th class="text-center"></th>
                            </thead>
                            <tbody>
                                @foreach($departamentos as $departamento)
                                    <tr>
                                        <td class="text-left">{{$departamento->nombre}}</td>
                                        <td class="text-right">
                                            <a href="{{ route('dep.eliminar', $departamento->id) }}"
                                                class="btn btn-xs btn-danger"
                                                onclick="return confirm('¿Está seguro de eliminar este departamento? ')">
                                                Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br />
                        <div class="d-flex justify-content-end">
                            {!! $departamentos->appends(Request::only(['id']))->links('vendor.pagination.custom') !!}
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
        </div>
    </div>

@endsection