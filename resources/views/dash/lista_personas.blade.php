@extends('layouts.app')

@section('title', 'Asignar Persona a la Campaña')
@section('content')



<div class="row">
    <div class="col-sm-2">
    </div>
    <div class="col-sm-8">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    Asignar Participante - {{ $empresa->descripcion }}
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">

                        <th class="text-center">Participante</th>
                        <th class="text-center"></th>
                        </thead>
                        <tbody>
                            @foreach($personas as $persona)
                            <tr>
                                <td class="text-left">{{$persona->apellido . ' ' .$persona->nombre}}</td>
                                <td class="text-center">
                                    {!! link_to_action('DashboardController@registrarParticipante', $title = 'Asignar Participante', $parameters = [$empresa->dash_slug,$persona->id], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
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
