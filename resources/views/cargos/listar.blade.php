@extends('layouts.app')

@section('title', 'Levatamiento Cargos')
@section('content')


    <div class="row">
        <div class="col-lg-12">
            <div id="panel-2" class="panel">
                <div class="panel-hdr">
                    <h2>
                        LEVANTAMIENTO DE CARGOS
                    </h2>
                    <div class="panel-toolbar">
                        @can('crear-cargo')
                            {!! link_to_action('CargoController@crearCargo', $title = 'Nuevo Levantamiento', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-sm btn-info waves-effect waves-themed'])  !!}
                        @endcan
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                            {{ $empresa->nombre }}
                        </div>
                        <br>
                        <table class="table m-0 table-striped table-sm">
                            <thead class="bg-info-900">

                                <th class="text-center">Cargo</th>
                                <th class="text-center">Departamento</th>
                                <th class="text-center">Nivel</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Perspectiva</th>
                                <th class="text-center">Opciones</th>
                                <th class="text-center">...</th>
                            </thead>
                            <tbody>
                                @foreach($cargos as $cargo)
                                    <tr>
                                        <td class="text-left">{{$cargo->nombre_cargo}}</td>
                                        <td class="text-left">{{$cargo->departamento}}</td>
                                        <td class="text-center">{{$cargo->nivelc}}</td>
                                        <td class="text-center">{{$cargo->estado}}</td>
                                        <td class="text-center">{{$cargo->perspectiva}}</td>
                                        <td class="text-center">
                                            @if($cargo->estado == 'EVALUACION')
                                                {!! link_to_action('CargoController@verResponsables', $title = 'Responsables Levantamiento', $parameters = [$cargo->slug], $attributes = ['class' => 'btn btn-xs btn-primary  waves-effect waves-themed'])  !!}
                                            @endif
                                            @if($cargo->estado == 'FINALIZADO')
                                                {!! link_to_route('cargo.show', $title = 'Visualizar Cuadrantes', $parameters = [$cargo->slug], $attributes = ['class' => 'btn btn-xs btn-secondary  waves-effect waves-themed'])  !!}
                                            @endif

                                        </td>
                                        <td class="text-center">
                                            @if($cargo->estado == 'PROCESO')
                                                {!! link_to_route('eliminarcargo', $title = 'Eliminar Cargo', $parameters = [$cargo->slug], $attributes = ['class' => 'btn btn-xs btn-danger  waves-effect waves-themed'])  !!}
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br />
                        <div class="d-flex justify-content-end">
                            {!! $cargos->appends(Request::only(['id']))->links('vendor.pagination.custom') !!}
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection