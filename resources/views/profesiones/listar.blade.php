@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="row">
    <div class="col-sm-1">
    </div>
    <div class="col-sm-10">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    CARRERAS Y PROFESIONES
                </h2>
                <div class="panel-toolbar">
                    @can('crear-usuario')
                    <a href="{{route('profesion.create')}}" class="btn btn-sm btn-info waves-effect waves-themed">
                        <span> Nueva Profesión</span>
                    </a>
                    @endcan
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">
                        <th class="text-center">Profesión</th>
                        <th class="text-center">Azul</th>
                        <th class="text-center">Verde</th>
                        <th class="text-center">Rojo</th>
                        <th class="text-center">Amarillo</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center"></th>
                      
                        </thead>
                        <tbody>
                            @foreach($profesiones as $profesion)
                            <tr>
                                <td class="text-left">  {{$profesion->descripcion}}</td>
                                <td class="text-center">{{$profesion->azul}}</td>
                                <td class="text-center">{{$profesion->verde}}</td>
                                <td class="text-center">{{$profesion->rojo}}</td>
                                <td class="text-center">{{$profesion->amarillo}}</td>
                                <td class="text-center">{{$profesion->tipo}}</td>
                                <td class="text-center">
                                    {!! link_to_route('profesion.edit', $title = 'Editar', $parameters = [$profesion->slug], $attributes = ['class' => 'btn btn-xs btn-secondary  waves-effect waves-themed'])  !!}
                                
                                    {!! link_to_action('ProfesionController@eliminarProfesion', $title = 'Eliminar', $parameters = [$profesion->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!}
                                
                                    {!! link_to_route('profesion.show', $title = 'Universidades', $parameters = [$profesion->slug], $attributes = ['class' => 'btn btn-xs btn-info  waves-effect waves-themed'])  !!}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-1">
    </div>
</div>

@stop

@section('scripts')
<script src="{{ asset('js/datagrid/datatables/datatables.bundle.js')}}"></script>
<script>
    /* demo scripts for change table color */
    /* change background */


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
