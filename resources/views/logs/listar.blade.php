@extends('layouts.app')
@section('title', 'Monitor')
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
                    MONITOR DE ACTIVIDADES DEL SISTEMA
                </h2>                
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                            <thead class="bg-info-900">                            
                            <th class="text-center">ID</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Descripción</th>
                            <th class="text-center">Empresa</th>
                            <th class="text-center">Usuario</th>                            
                            <th class="text-center">IP</th>                            
                            <th class="text-center">Fecha</th>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td class="text-center">{{$log->id}}</td>
                                    <td class="text-center">{{$log->tipo}}</td>
                                    <td class="text-left">{{$log->descripcion}}</td>
                                    <td class="text-center">{{$log->empresa}}</td>
                                    <td class="text-center">{{$log->usuario}}</td>
                                    <td class="text-center">{{$log->ip}}</td>
                                    <td class="text-center">{{$log->created_at}}</td>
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
