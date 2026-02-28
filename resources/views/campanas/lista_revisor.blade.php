@extends('layouts.app')

@section('title', 'Empresas')
@section('content')


<div class="row">
    <div class="col-sm-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    CAMPAÑAS REGISTRADAS
                </h2>
            </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                    {{ $empresa->nombre }}
                </div>
                <br>
                <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-info-900">

                      <th class="text-center">Campaña</th>
                      <th class="text-center">Herramienta</th>
                      <th class="text-center">No. Participantes</th>

                      <th class="text-center"></th>
                    </thead>
                    <tbody>
                        @foreach($campanas as $campana)
                        <tr>
                            <td class="text-left">{{$campana->descripcion}}</td>
                            <td class="text-center">{{$campana->herramienta}}</td>
                            <td class="text-center">{{$campana->participantes}}</td>
                            <td class="text-center">
                                    {!! link_to_action('EvaluacionController@listarEvaluaciones', $title = 'Evaluaciones', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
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

