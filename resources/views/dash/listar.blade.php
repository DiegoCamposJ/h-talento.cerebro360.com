@extends('layouts.app')

@section('title', 'Empresas')
@section('content')


<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    DASHBOARDS GENERADOS
                </h2>
                <div class="panel-toolbar">
                    @can('crear-campana')
                        @if($empresa->estado == 'ACTIVO')
                        {!! link_to_action('DashboardController@crearDash', $title = 'Nuevo Dashboard', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-sm btn-info waves-effect waves-themed'])  !!}
                        @endif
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

                        <th class="text-center">Dashboard</th>
                        <th class="text-right"></th>

                        </thead>
                        <tbody>
                            @foreach($dashs as $dash)
                            <tr>
                                <td class="text-left">{{$dash->descripcion}}</td>
                                <td class="text-right">
                                    {!! link_to_action('DashboardController@visualizarDash', $title = 'Visualizar Dashboard', $parameters = ['todos', 1, 200, $dash->slug], $attributes = ['class' => 'btn btn-xs btn-success'])  !!}
                                    {!! link_to_action('DashboardController@listarParticipantes', $title = 'Participantes', $parameters = [$dash->slug], $attributes = ['class' => 'btn btn-xs btn-primary '])  !!}
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br/>
                    <div class="pagination justify-content-end">
                        {{ $dashs->appends(Request::only(['id']))->setPath('')->render() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
    </div>
</div>

@endsection
