@extends('layouts.app')
@section('title', 'Variables')
@section('content')
@include('alerts.success')
@include('alerts.danger')
@include('alerts.errors')
<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    PREGUNTAS DE LOS REPORTES
                </h2>                
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                            <thead class="bg-info-900">
                            <th class="text-center">ID_H</th>
                            <th class="text-center">Herramienta</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Descripción</th>
                            <th class="text-center">Detalle</th>                            
                            <th class="text-center"></th>
                            </thead>
                            <tbody>
                                @foreach($variables as $variable)
                                <tr>
                                    <td class="text-left">{{$variable->herramienta_id}}</td>
                                    <td class="text-left">{{$variable->herramienta}}</td>
                                    <td class="text-center">{{$variable->tipo}}</td>
                                    <td class="text-left">{{$variable->descripcion}}</td>
                                    <td class="text-center">{{$variable->descripcion2}}</td>                                    
                                    <td class="text-center">
                                        {!! link_to_route('variable.edit', $title = 'Editar', $parameters = [$variable->slug], $attributes = ['class' => 'btn btn-xs btn-warning '])  !!}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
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
