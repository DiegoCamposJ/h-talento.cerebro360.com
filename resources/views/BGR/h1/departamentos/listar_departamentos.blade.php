@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="row">
    <div class="col-lg-4">
    </div>
    <div class="col-lg-4">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    DEPARTAMENTOS
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                <table class="table m-0 table-striped table-sm">
                    <thead class="bg-info-900">
                      <th class="text-center">Codigo</th>
                      <th class="text-center">Nombre</th>
                    </thead>
                    <tbody>
                    @foreach($departamentos as $departamento)
                    <tr>
                        <td class="text-center">{{$departamento->codigo}}</td>
                        <td class="text-center">{{$departamento->nombre}}</td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
                <br />
                <div class="pagination justify-content-end">
                    {{ $departamentos->appends(Request::only(['id']))->setPath('')->render() }}
                </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
    </div>
</div>

@endsection
