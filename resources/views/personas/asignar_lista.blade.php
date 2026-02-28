@extends('layouts.app')

@section('title', 'Asignar Persona a la Campaña')
@section('content')
@include('alerts.danger')
@include('alerts.errors')



<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <a class='btn' href="{{ url()->previous() }}">
                    <i class="fad fa-arrow-alt-circle-left fa-3x"></i>
                </a>
                <h2>
                    Asignar Participante en Campaña: {{ $campana }}
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">
                        <th class="text-center">ID</th>
                        <th class="text-center">Apellidos</th>
                        <th class="text-center">Nombres</th>
                        <th class="text-center">Email</th>
                        <th class="text-center"></th>
                        </thead>
                        <tbody>
                            @foreach($personas as $persona)
                            <tr>
                                <td class="text-center">{{$persona->identificacion}}</td>
                                <td class="text-left">{{$persona->apellido}}</td>
                                <td class="text-left">{{$persona->nombre}}</td>
                                <td class="text-left">{{$persona->email}}</td>

                                <td class="text-center">
                                @can('crear-campana')
                                {!! link_to_action('PersonaController@guardarPersonaAsignada', $title = 'Nuevo Test', $parameters = [$campana_slug,$persona->slug], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                {!! link_to_action('PersonaController@guardarPersonaAsignada2', $title = 'Utilizar Ultimo Test', $parameters = [$campana_slug,$persona->slug], $attributes = ['class' => 'btn btn-xs btn-success waves-effect waves-themed'])  !!}
                                @endcan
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
