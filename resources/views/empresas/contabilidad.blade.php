@extends('layouts.app')
@section('title', 'Empresas')
@section('content')
<div class="row">
    <div class="col-sm-3">
    </div>
    <div class="col-sm-6">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <a class='btn' href="{{ url()->previous() }}">
                    <i class="fad fa-chevron-double-left fa-2x"></i>
                </a>
                <h2>
                CONTABILIDAD
                </h2>
            </div>
        <div class="panel-container show">
            <div class="panel-content">
                <table class="table m-0 table-striped table-sm">
                    <thead class="bg-info-900">
                      <th class="text-center">Razón Social</th>
                      <th class="text-center"></th>
                    </thead>
                    <tbody>
                        @foreach($empresas as $empresa)
                        <tr>
                            <td class="text-left">{{$empresa->nombre}}</td>
                            <td class="text-center">
                                {!! link_to_action('EmpresaController@listarContabilidad', $title = 'Test Pendientes de Pago', $parameters = [$empresa->slug], $attributes = ['class' => 'btn btn-xs btn-primary '])  !!}

                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
                <br/>
                <div class="pagination justify-content-end">
                    {{ $empresas->appends(Request::only(['ruc']))->setPath('')->render() }}
                </div>

            </div>
        </div>
    </div>
    <div class="col-sm-3">
    </div>
</div>

@endsection
