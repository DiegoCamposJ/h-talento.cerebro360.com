@extends('layouts.app')
@section('title', ' Dashboard')
@section('content')

<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    DASHBOARD
                </h2>
                <div class="panel-toolbar">
                    {!! link_to_action('DashboardController@asignarParticipante', $title = 'Agregar Participante', $parameters = [$dash->slug], $attributes = ['class' => 'btn btn-sm btn-secondary waves-effect waves-themed'])  !!}
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                                {{ $dash->nombre }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-center fs-xl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                                {{ $dash->descripcion }}
                            </div>
                        </div>
                    </div>
                    <br><br>
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">
                        <th class="text-center">Participante</th>
                        <th class="text-center"></th>
                        </thead>
                        <tbody>
                            @foreach($dashParticipantes as $participante)
                            <tr>
                                <td class="text-left">{{$participante->apellido . ' ' . $participante->nombre }}</td>
                                <td class="text-center">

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

