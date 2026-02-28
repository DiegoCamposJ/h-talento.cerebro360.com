@extends('layouts.app')

@section('title', 'Personal')
@section('content')

<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                        TEST - {{ $persona->apellido . ' ' . $persona->nombre}}
                </h2>
                <div class="panel-toolbar">                   
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">                    
                    <table  class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">
                            <th class="text-center">Campaña</th>
                            <th class="text-center">Test</th>
                            <th class="text-center">F. Inicio</th>
                            <th class="text-center">F. Fin</th>
                            <th class="text-center">Estado</th>                                                    
                            <th class="text-center"></th>
                        </thead>
                        <tbody>
                            @foreach($evaluaciones as $evaluacion)
                            <tr>
                                <td class="text-center">{{$evaluacion->campana}}</td>
                                <td class="text-center">{{$evaluacion->herramienta}}</td>
                                <td class="text-center">{{$evaluacion->f_inicio}}</td>
                                <td class="text-center">{{$evaluacion->f_fin}}</td>
                                <td class="text-center">{{$evaluacion->estado}}</td>
                                <td class="text-center">
                                    @if($evaluacion->estado == 'FINALIZADA')
                                        {!! link_to_route('evaluacion.show', $title = 'Reporte', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
                                    @else
                                        @if($evaluacion->estado == 'ABANDONADA' || $evaluacion->estado == 'PROCESO')
                                        {!! link_to_route('evaluacion.edit', $title = 'REINICIAR', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!}
                                        @endif
                                        @if($evaluacion->estado == 'PENDIENTE')
                                        {!! link_to_route('evaluacion.eliminar', $title = 'ELIMINAR', $parameters = [$evaluacion->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!}
                                        @endif

                                        
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br/>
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
