@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
@include('alerts.success')
@include('alerts.danger')


<div class="row">
    <div class="col-lg-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    ADMINISTRADORES DEL SISTEMA
                </h2>
                <div class="panel-toolbar">
                    @can('crear-usuario')
                    <a href="{{route('usuario.create')}}" class="btn btn-sm btn-info waves-effect waves-themed">
                        <span> Nuevo Administrador</span>
                    </a>
                    @endcan
                </div>
            </div>

        <div class="panel-container show">
            <div class="panel-content">
                <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-info-900">
                      <th class="text-center">Nombre</th>
                      <th class="text-center">Email</th>
                      <th class="text-center">Empresa</th>
                      <th class="text-center">Estado</th>
                      <th class="text-center">Rol</th>
                      <th class="text-center"></th>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                        <tr>
                            <td class="text-left">  {{$usuario->name}}</td>
                            <td class="text-left">{{$usuario->email}}</td>
                            <td class="text-center">{{$usuario->nombreEmpresa}}</td>
                            <td class="text-center">{{$usuario->estado}}</td>
                            <td class="text-center">{{ Str::upper($usuario->rol) }}</td>
                            <td class="text-center">
                                {{-- {!! link_to_route('usuario.edit', $title = 'Editar', $parameters = [$usuario->id], $attributes = ['class' => 'btn btn-xs btn-secondary  waves-effect waves-themed'])  !!} --}}
                                {!! link_to_route('usuario.show', $title = 'Contraseña', $parameters = [$usuario->id], $attributes = ['class' => 'btn btn-xs btn-secondary  waves-effect waves-themed'])  !!}
                                {!! link_to_route('usuario.eliminar', $title = 'Inactivar', $parameters = [$usuario->id], $attributes = ['class' => 'btn btn-xs btn-danger  waves-effect waves-themed'])  !!}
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
