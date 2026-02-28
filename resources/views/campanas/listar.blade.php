@extends('layouts.app')

@section('title', 'Empresas')

@section('content')
@include('alerts.danger')
@include('alerts.errors')
@include('alerts.success')

<div class="row">
    <div class="col-sm-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <a class='btn' href="{{ url()->previous() }}">
                    <i class="fad fa-chevron-double-left fa-2x"></i>
                </a>
                <h2>
                    CAMPAÑAS REGISTRADAS
                </h2>


                <div class="panel-toolbar">
                    @can('crear-campana')
                        @if($empresa->estado == 'ACTIVO')
                        {!! link_to_action('CampanaController@crearCampanas', $title = 'Nueva Campaña', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-sm btn-info waves-effect waves-themed'])  !!}
                        @endif
                    @endcan
                </div>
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
                      <th class="text-center">Estado</th>
                      <th class="text-center">Tipo</th>
                      <th class="text-center"></th>
                      <th class="text-center"></th>
                       <th class="text-center"></th>
                      {{--<th class="text-center"></th> --}}
                      <th class="text-center"></th>
                    </thead>
                    <tbody>
                        @foreach($campanas as $campana)
                        <tr>
                            <td class="text-left">{{$campana->descripcion}}</td>
                            <td class="text-center">{{$campana->herramienta}}</td>
                            <td class="text-center">{{$campana->participantes}}</td>
                            <td class="text-center">{{$campana->estado}}</td>
                            <td class="text-center">{{$campana->tipo}}</td>
                            @if($campana->estado == 'NUEVA' && $campana->tipo == 'PERSONALIZADA')
                                <td class="text-center">
                                    <!-- {!! link_to_action('EvaluacionController@crearEvaluaciones', $title = 'Notificar', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!} -->
                                    {!! link_to_action('EvaluacionController@batchEvaluaciones', $title = 'Registro Masivo (Excel)', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                </td>
                                <td class="text-center">
                                    {!! link_to_action('EvaluacionController@listarEvaluaciones', $title = 'Registro Individual', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-success waves-effect waves-themed'])  !!}
                                </td>
                                 <td class="text-center">
                                </td>

                            @else

                                <td class="text-center">
                                    {!! link_to_action('EvaluacionController@listarEvaluaciones', $title = 'Listar Evaluaciones', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
                                </td>
                                <td class="text-center">
                                    {!! link_to_action('EvaluacionController@resultadosXLS', $title = 'Resultados (Excel)', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-primary waves-effect waves-themed'])  !!}
                                </td>
                                <td class="text-center">
                                    @if(Auth::user()->rol == "superadmin")
                                    {!! link_to_action('EvaluacionController@confirmaNotificacion', $title = 'Enviar Notificaciones', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-warning waves-effect waves-themed'])  !!}
                                    @endif

                                </td>

                            @endif
                            <td class="text-center">
                                @if ($campana->participantes > 0 && $campana->estado == 'PROCESO')
                                {!! link_to_action('CampanaController@copiarCampana', $title = 'Copiar Campaña', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-default waves-effect waves-themed'])  !!}
                                @endif
                                @if($campana->participantes == 0 && $campana->estado == 'NUEVA')
                                {!! link_to_action('CampanaController@eliminarCampana', $title = 'Eliminar Campaña', $parameters = [$campana->slug], $attributes = ['class' => 'btn btn-xs btn-danger waves-effect waves-themed'])  !!}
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
