@extends('layouts.app')

@section('title', 'Administracion de usuarios')

@section('content')
@include('alerts.success')
@include('alerts.danger')

<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    ADMINISTRACIÓN DE USUARIOS
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-info-900">
                            <th class="text-center">Identificación</th>
                            <th class="text-center">Apellido</th>
                            <th class="text-center">Nombre</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Empresa</th>
                            <th class="text-center"></th>
                        </thead>
                        <tbody>
                            @foreach($personas as $persona)
                            <tr>
                                <td class="text-center">{{$persona->identificacion}}</td>
                                <td class="text-left">{{$persona->apellido}}</td>
                                <td class="text-left">{{$persona->nombre}}</td>
                                <td class="text-left">{{$persona->email}}</td>
                                <td class="text-left">{{$persona->empresa}}</td>
                                <td class="text-center">
                                    {!! link_to_route('persona.editar', $title = 'Editar', $parameters = [$persona->slug], $attributes = ['class' => 'btn btn-xs btn-secondary  waves-effect waves-themed'])  !!}
                                    {!! link_to_route('persona.evaluaciones', $title = 'Evaluaciones', $parameters = [$persona->slug], $attributes = ['class' => 'btn btn-xs btn-primary  waves-effect waves-themed'])  !!}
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
@endsection

@section('scripts')
<script src="{{ asset('js/datagrid/datatables/datatables.bundle.js')}}"></script>
<script>
    $(document).ready(function() {
        $('#dt-basic-example').dataTable({
            responsive: true,
            pageLength: 100,
            order: [[1, 'asc']]
        });
    });
</script>
@endsection
