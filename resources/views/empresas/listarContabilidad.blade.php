@extends('layouts.app')
@section('title', 'Contabilidad')
@section('content')
@include('alerts.danger')
@include('alerts.errors')

<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    CONTABILIDAD
                </h2>
            </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                <div class="text-center">
                {{$empresa->nombre}}
                </div>
                <div class="text-right">
                {{' Pendientes: ' . $evalPendientes }} &nbsp;&nbsp;&nbsp;
                {{' Pagados: ' . $evalPagados }}
                </div>

                </div>
                <br>
                <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-info-900">
                      <th class="text-center">Campaña</th>
                      <th class="text-center">Evaluado</th>
                      <th class="text-center">Herramienta</th>
                      <th class="text-center">Finaliza Test</th>
                      <th class="text-center">Estado Pago</th>
                      <th class="text-center">Registro Pago</th>
                      <th class="text-center"></th>

                    </thead>
                    <tbody>
                    @foreach($evaluaciones as $evaluacion)
                    <tr>
                        <td class="text-center">{{$evaluacion->campana}}</td>
                        <td class="text-left">{{$evaluacion->apellido . ' ' .$evaluacion->nombre}}</td>
                        <td class="text-center">{{$evaluacion->herramienta}}</td>
                        <td class="text-center">{{$evaluacion->f_fin}}</td>
                        <td class="text-center">{{$evaluacion->estado_pago}}</td>

                        <td class="text-center">{{$evaluacion->fecha_pago}}</td>
                        <td class="text-center">
                            @if($evaluacion->estado_pago == 'PENDIENTE')
                                {!! link_to_action('EmpresaController@confirmacionPago', $title = 'Registrar Pago', $parameters = [$evaluacion->slug_evaluacion], $attributes = ['class' => 'btn btn-xs btn-primary '])  !!}
                            @endif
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


