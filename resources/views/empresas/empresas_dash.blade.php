@extends('layouts.app')
@section('title', 'Empresas')
@section('content')
@include('alerts.success')
@include('alerts.danger')
@include('alerts.errors')
<div class="row">
    <div class="col-sm-3">
    </div>
    <div class="col-sm-6">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                PANEL DE ADMINISTRACIÓN DASHBOARD
                </h2>
            </div>
        <div class="panel-container show">
            <div class="panel-content">
                <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-info-900">
                      <th class="text-center">Razón Social</th>
                      <th class="text-center">Ciudad</th>


                      <th class="text-center"></th>

                    </thead>
                    <tbody>
                        @foreach($empresas as $empresa)
                        <tr>
                            <td class="text-left">{{$empresa->nombre}}</td>
                            <td class="text-center">{{$empresa->ciudad}}</td>

                            <td class="text-center">
                                @if($empresa->acceso_dashboard == 'SI')
                                    {!! link_to_action('DashboardController@listarDash', $title = 'Dashboards', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-info '])  !!}
                                @endif
                            </td>


                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
    </div>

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
