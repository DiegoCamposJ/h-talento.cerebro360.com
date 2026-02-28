@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="row">
    <div class="col-sm-7">
        <div id="panel-6" class="panel panel-sortable" data-panel-attstyle="" role="widget" style="position: relative; opacity: 1; left: 0px; top: 0px;">
            <div class="panel-hdr  " role="heading">
                <h2 class="ui-sortable-handle">BGR </h2>
            <div class="panel-saving mr-2" style="display: none;">
                <i class="fal fa-spinner-third fa-spin-4x fs-xl"></i>
            </div>

            </div>
            <div class="panel-container show" role="content"><div class="loader"><i class="fal fa-spinner-third fa-spin-4x fs-xxl"></i></div>
                <div class="panel-content p-0 mb-g">

                    <div class="alert alert-success alert-dismissible fade show border-faded border-left-0 border-right-0 border-top-0 rounded-0 m-0" role="alert">
                        Tendencias  <strong> {{$departamentoN}} </strong>
                    </div>
                </div>
                <div class="panel-content">
                    <div class="row  mb-g">

                             <div class="col-sm-6 text-center">
                                <div id="flotPie" class="w-100" style="height: 250px; padding: 0px; position: relative;">
                                    <canvas class="flot-base" width="313" height="346" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 225.676px; height: 250px;"></canvas>
                                    <canvas class="flot-overlay" width="313" height="346" style="direction: ltr; position: absolute; left: 0px; top: 0px; width: 225.676px; height: 250px;"></canvas>
                                        <span class="pieLabel" id="pieLabel0" style="position: absolute; top: 131.592px; left: 172.873px;">
                                            <div style="font-size:x-small;text-align:center;padding:2px;color:#2198f3;">Asia<br>0%</div>
                                        </span>
                                        <span class="pieLabel" id="pieLabel2" style="position: absolute; top: 105.592px; left: 22.3087px;">
                                            <div style="font-size:x-small;text-align:center;padding:2px;color:#ff9a13;">Africa<br>0%</div>
                                        </span>
                                        <span class="pieLabel" id="pieLabel4" style="position: absolute; top: 48.5923px; left: 50.0396px;">
                                            <div style="font-size:x-small;text-align:center;padding:2px;color:#195e93;">Europe<br>0%</div>
                                        </span>
                                </div>
                            {{--    <h3 class="display-5 fw-500 color-primary-600 keep-print-font pt-4 l-h-n m-0">
                                    COMPARATIVA DE CUADRANTES
                                </h3>
                                <br>
                                <div class="row">
                                    <div class="col-sm-6 text-center">
                                       101 <br>
                                        <div class="js-easy-pie-chart color-primary-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="101" data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-primary-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="66" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">66</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 text-center">
                                        80 <br>
                                        <div class="js-easy-pie-chart color-warning-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="80"  data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-warning-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="44" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">44</span>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>

                        <div class="col-md-6">
                            <div class="d-flex mt-2 mb-1 fs-xs text-primary">
                                Pionero {{ $pionero ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar" role="progressbar" style="width: {{ $pionero*100/157 ?? 50 }}%;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex mt-2 mb-1 fs-xs text-info">
                                Early Adapter {{ $early ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar bg-info-500" role="progressbar" style="width: {{ $early*100/157 ?? 50 }}%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex mt-2 mb-1 fs-xs text-warning">
                                Mayoría Temprana {{ $mayoria ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar bg-warning-500" role="progressbar" style="width: {{ $mayoria*100/157 ?? 50 }}%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex mt-2 mb-1 fs-xs text-danger">
                                Pragmático {{ $pragmatico ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar bg-danger-500" role="progressbar" style="width: {{ $pragmatico*100/157 ?? 50 }}%;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex mt-2 mb-1 fs-xs text-success">
                                Conservador  {{ $conservador ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar bg-success-500" role="progressbar" style="width: {{ $conservador*100/157 ?? 50 }}%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex mt-2 mb-1 fs-xs text-dark">
                                Escéptico {{ $esceptico ?? 50 }}
                            </div>
                            <div class="progress progress-xs mb-3">
                                <div class="progress-bar bg-fusion-500" role="progressbar" style="width: {{ $esceptico*100/157 ?? 50 }}%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-5">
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

                        <th class="text-center">Nombre</th>
                        <th class="text-right"></th>
                        </thead>
                        <tbody>
                            @foreach($departamentos as $departamento)
                            <tr>
                                <td class="text-left">{{$departamento->nombre}}</td>
                                <td class="text-center">
                                    {!! link_to_action('EvaluacionExController@evaluacionArea', $title = 'Ver', $parameters = [$departamento->id], $attributes = ['class' => 'btn btn-xs btn-secondary waves-effect waves-themed'])  !!}
                                </td>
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
</div>

@endsection
