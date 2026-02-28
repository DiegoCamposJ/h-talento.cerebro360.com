@extends('layouts.app')
@section('title', 'Empresas')
@section('content')
@include('alerts.success')
@include('alerts.danger')
@include('alerts.errors')
<div class="row">

    <div class="col-sm-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <a class='btn' href="{{ url()->previous() }}">
                    <i class="fad fa-chevron-double-left fa-2x"></i>
                </a>
                <h2>
                PANEL DE ADMINISTRACIÓN
                </h2>
                <div class="panel-toolbar">
                    @can('crear-empresa')
                    <a href="{{route('empresa.create')}}" class="btn btn-sm btn-info waves-effect waves-themed">
                        <span> Nueva Empresa</span>
                    </a>
                    @endcan
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                            <thead class="bg-info-900">
                                <th class="text-center">Empresa</th>
                                <th class="text-center">Ciudad</th>

                                @can('crear-empresa')
                                <th class="text-center">Ver Contraseña</th>
                                <th class="text-center">Contabilidad</th>
                                @endcan

                                <th class="text-center"></th>
                                <th class="text-center"></th>
                                <th class="text-center"></th>
                            </thead>
                            <tbody>
                                @foreach($empresas as $empresa)
                                <tr>
                                    <td class="text-left">{{$empresa->nombre}}</td>
                                    <td class="text-center">{{$empresa->ciudad}}</td>

                                    @can('crear-empresa')
                                    <td class="text-center">{{$empresa->pass_visible}}</td>
                                    <td class="text-center">{{$empresa->factura_individual}}</td>
                                    @endcan


                                    <td class="text-center">
                                        {!! link_to_action('CampanaController@listarCampanas', $title = 'Campañas', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-primary '])  !!}
                                    </td>
                                    <td class="text-center">
                                        {!! link_to_action('CargoController@listarCargos', $title = 'Levantamiento de Cargos', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-primary '])  !!}
                                        {!! link_to_action('DepartamentoController@listarDepartamentos', $title = 'Departamentos', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-secondary '])  !!}
                                    </td>
                                    <td class="text-center">
                                        {!! link_to_route('persona.show', $title = 'Personal Empresa', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-warning '])  !!}
                                        @can('crear-empresa')
                                        {!! link_to_route('empresa.edit', $title = 'Datos Empresa', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-outline-secondary'])  !!}
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@stop

@section('scripts')
<script src="{{ asset('js/datagrid/datatables/datatables.bundle.js')}}"></script>
<script>
    $(document).ready(function()
    {
        $('#dt-basic-example').dataTable(
        {
            responsive: true
        });

        $('.js-thead-colors a').on('click', function()
        {
            var theadColor = $(this).attr("data-bg");
            console.log(theadColor);
            $('#dt-basic-example thead').removeClassPrefix('bg-').addClass(theadColor);
        });

        $('.js-tbody-colors a').on('click', function()
        {
            var theadColor = $(this).attr("data-bg");
            console.log(theadColor);
            $('#dt-basic-example').removeClassPrefix('bg-').addClass(theadColor);
        });

    });
</script>

@stop
