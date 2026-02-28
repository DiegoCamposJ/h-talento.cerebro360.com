@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="row">
    <div class="col-lg-2">
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>
                    Caos
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <div class="panel-tag">
                        <strong>{{ $evaluacion->v7 ?? '' }}</strong> PIONERO <br>
                        <strong>{{ $evaluacion->v8 ?? '' }}</strong> EARLY ADAPTER <br>
                        <strong>{{ $evaluacion->v9 ?? '' }}</strong> MAYORÍA TEMP. <br>
                        <strong>{{ $evaluacion->v10 ?? '' }}</strong> PRAGMÁTICO  <br>
                        <strong>{{ $evaluacion->v11 ?? '' }}</strong> CONSERVADOR <br>
                        <strong>{{ $evaluacion->v12 ?? '' }}</strong> ESCÉPTICO <br>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div id="panel-11" class="panel">
            <div class="panel-hdr">
                <h2>
                    Resultado <span class="fw-300"><i>{{ $usuario ?? '' }}</i></span>
                </h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel waves-effect waves-themed" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Pantalla Completa"></button>
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <div id="polarBgr"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
                        <canvas style="width: 505px; height: 300px; display: block;" width="560" height="333" class="chartjs-render-monitor"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-2">
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>
                    Núcleo
                </h2>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
                    <div class="panel-tag">
                        <strong>{{ $evaluacion->v1 ?? '' }}</strong> PIONERO <br>
                        <strong>{{ $evaluacion->v2 ?? '' }}</strong> EARLY ADAPTER <br>
                        <strong>{{ $evaluacion->v3 ?? '' }}</strong> MAYORÍA TEMP. <br>
                        <strong>{{ $evaluacion->v4 ?? '' }}</strong> PRAGMÁTICO  <br>
                        <strong>{{ $evaluacion->v5 ?? '' }}</strong> CONSERVADO <br>
                        <strong>{{ $evaluacion->v6 ?? '' }}</strong> ESCÉPTICO <br>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
