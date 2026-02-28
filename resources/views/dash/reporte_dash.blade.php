@extends('layouts.app')

@section('title', 'Dashboard QUAD')

    @section('css')
    {!!Html::style('css/estilos-impresion-dash.css')!!}
    {!!Html::style('css/caratula.css')!!}
    {!!Html::style('css/app-divider.css')!!}
    {!!Html::style('css/saltopagina.css')!!}

@stop
@section('content')
        <div class="container">
            <!-- BARRAS -->
            <div class="row">
                <div class="col-sm-12">
                <div class="text-center">
                    <h1>DASHBOARD ANÁLISIS DE EQUIPOS</h1>
                    <h2>{{$participantes[0]->descripcion}}</h2>
                </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Cuadrancias cerebrales del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                    En la gráfica podemos apreciar la distribución porcentual de cuadrancias cerebrales del equipo.
                                </div>
                            </div>
                            <div id="barChart">
                                <canvas style="width:100%; height:300px;"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Cuadrancias circustanciales del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                El la gráfica podemos apreciar cuáles son los  cuadrantes a los que el equipo se desplaza en momentos de estrés o circunstancias de cambio.

                                </div>
                            </div>

                            <div id="barChartC">
                                <canvas style="width:100%; height:300px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DISTRIBUCION -->
            <div class="row">
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Distribución cerebral del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                    {{$txtDistribucion}}
                                </div>
                                <div class="text-center">
                                    <canvas id="comportamienton" width="400px" height="400px"></canvas>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-2">
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-primary-300 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                    {{$cntAZn}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-warning-400 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                {{$cntVEn}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-success-200 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                {{$cntROn}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-info-200 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                {{$cntAMn}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Distribución circustanciales del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                En la gráfica podemos ver los desplazamientos del equipo en momentos de estrés o circunstancias de cambio.
                                </div>
                                <div class="text-center">
                                    <canvas id="comportamientoc" width="400px" height="400px"></canvas>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-2">
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-primary-300 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                    {{$cntAZc}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-warning-400 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                    {{$cntVEc}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-success-200 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                    {{$cntROc}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="p-3 bg-info-200 rounded overflow-hidden position-relative text-white mb-g">
                                            <div class="">
                                                <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                                    {{$cntAMc}}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PUNTAJE -->
            <div class="row">
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Perfiles cerebrales consolidados del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                    <div class="text-justify">
                                    {{$txtPuntaje}}
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <canvas id="cuadrantesn" width="400px" height="400px"></canvas>
                                <br><br>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Perfiles circustanciales consolidados del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                    <div class="text-justify">
                                        {{$txtPuntajeC}}
                                     </div>
                                </div>
                            </div>
                            <div class="text-center">
                            <canvas id="cuadrantesc" width="400px" height="400px"></canvas>
                                <br><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- CRECIMIENTO -->
            <div class="row">
                <div class="col-sm-12">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Análisis de desplazamiento del equipo
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <br>
                                        <img  src="{{ asset('img/dash/' . $txtImgDesplazamiento . '.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 32%; height: 70%;">
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-center">
                                            <br><br>
                                            <b>{{ $txtDesplazamiento}}</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-sm-12">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            Grupo de Análisis
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">



                                <div class="row">
                                    <div class="col-sm-12">

                                        <table class="table m-0 table-striped table-sm">
                                            <tbody>
                                                @foreach($equipos as $equipo)
                                                <tr>
                                                    <td class="text-left">{{$equipo->apellido . ' ' .  $equipo->nombre  }}</td>

                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
















@stop

@section('scripts')
    <script src="{{ asset('js/statistics/easypiechart/easypiechart.bundle.js')}}"></script>
    <script src="{{ asset('js/statistics/chartjs/chartjs.bundle.js')}}"></script>
    <script src="{{ asset('js/statistics/chartist/chartist.js')}}"></script>
    <script src="{{ asset('js/statistics/d3/d3.js')}}"></script>
    <script src="{{ asset('js/statistics/c3/c3.js')}}"></script>
    <script src="{{ asset('js/statistics/flot/flot.bundle.js')}}"></script>

    <script>
            $(document).ready(function()
            {
                nucleo();
                circustancial();
                quadnucleo();
                quadcircustancial();
                barChartNucleo();
                barChartCircustancial();

            });

            function nucleo()
            {

                var ctx = document.getElementById('comportamienton').getContext('2d');

                roundedRect(ctx, 0, 0, 200, 200, 20,"#1F68AF");
                roundedRect(ctx, 0, 200, 200, 200, 20,"#0B8F3B");
                roundedRect(ctx, 200, 0, 200, 200, 20,"#F5E517");
                roundedRect(ctx, 200, 200, 200, 200, 20,"#E12C2B");

                ctx.globalAlpha = 1;
                ctx.fillStyle = "#FFFFFF";
                ctx.font = "bold 25px sans-serif";
                ctx.fillText("Q",15,30);
                ctx.fillText("D",365,30);
                ctx.fillText("U",15,390);
                ctx.fillText("A",365,390)
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth=1.5;

                //EJEy
                ctx.beginPath();
                ctx.moveTo(200,0);
                ctx.lineTo(200,400);
                ctx.stroke();
                ctx.closePath();
                //EJE X
                ctx.beginPath();
                ctx.moveTo(0,200);
                ctx.lineTo(400,200);
                ctx.stroke();
                ctx.closePath();
                ctx.lineWidth=0.5;
                ctx.fillStyle = "#FFFFFF";
                // set transparency value
                ctx.globalAlpha = 0.1;

                for (var i = 1; i < 4; i++)
                {
                    ctx.beginPath();
                    ctx.arc(200, 200, 66 * i, 0, Math.PI * 2, true);
                    ctx.fill();
                }

                ctx.globalAlpha = 1;
                ctx.stroke();
                ctx.closePath();
                var pointSize = 8;
                ctx.fillStyle = "#000";
                ctx.beginPath();
                var app = @json($participantes);

                for (var j = 0; j < app.length; j++)
                        {
                            var ptqX = 0;
                            var ptqY = 0;
                            if (app[j].colorn == 'AZ')
                            {
                                ptqX = 200 - app[j].puntaje1;
                                ptqY = 200 - app[j].puntaje1;
                            }
                            if (app[j].colorn == 'VE')
                            {
                                ptqX = 200 - app[j].puntaje1;
                                ptqY = 200 + app[j].puntaje1;
                            }
                            if (app[j].colorn == 'RO')
                            {
                                ptqX = 200 + app[j].puntaje1;
                                ptqY = 200 + app[j].puntaje1;
                            }
                            if (app[j].colorn == 'AM')
                            {
                                ptqX = 200 + app[j].puntaje1;
                                ptqY = 200 - app[j].puntaje1;
                            }
                            ctx.arc(ptqX, ptqY, 8, 0, Math.PI * 2, true);
                            ctx.fill();
                            ctx.closePath();
                        }




            }


            function circustancial()
            {
                    var ctx = document.getElementById('comportamientoc').getContext('2d');

                    roundedRect(ctx, 0, 0, 200, 200, 20,"#1F68AF");
                    roundedRect(ctx, 0, 200, 200, 200, 20,"#0B8F3B");
                    roundedRect(ctx, 200, 0, 200, 200, 20,"#F5E517");
                    roundedRect(ctx, 200, 200, 200, 200, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 25px sans-serif";
                    ctx.fillText("Q",15,30);
                    ctx.fillText("D",365,30);
                    ctx.fillText("U",15,390);1
                    ctx.fillText("A",365,390);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(200,400);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(400,200);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.lineWidth=0.5;
                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;

                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(200, 200, 66 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 8;
                    ctx.fillStyle = "#000";
                    ctx.beginPath();
                    var app = @json($participantes);

                     for (var j = 0; j < app.length; j++)
                     {
                        var ptqX = 0;
                        var ptqY = 0;

                        if (app[j].colorc == 'AZ')
                        {
                            ptqX = 200 - app[j].puntaje1c;
                            ptqY = 200 - app[j].puntaje1c;
                        }

                        if (app[j].colorc == 'VE')
                        {
                            ptqX = 200 - app[j].puntaje1c;
                            ptqY = 200 + app[j].puntaje1c;
                        }

                        if (app[j].colorc == 'RO')
                        {
                            ptqX = 200 + app[j].puntaje1c;
                            ptqY = 200 + app[j].puntaje1c;
                        }

                        if (app[j].colorc == 'AM')
                        {
                            ptqX = 200 + app[j].puntaje1c;
                            ptqY = 200 - app[j].puntaje1c;
                        }
                            //ctx.arc(app[j].puntaje1, app[j].puntaje1, 8, 0, Math.PI * 2, true);
                            ctx.arc(ptqX, ptqY, 8, 0, Math.PI * 2, true);
                            ctx.fill();
                            ctx.closePath();
                     }

                    ctx.closePath();

            }

            function quadnucleo()
            {
                    var ctx = document.getElementById('cuadrantesn').getContext('2d');

                    roundedRect(ctx, 0, 0, 200, 200, 20,"#1F68AF");
                    roundedRect(ctx, 0, 200, 200, 200, 20,"#0B8F3B");
                    roundedRect(ctx, 200, 0, 200, 200, 20,"#F5E517");
                    roundedRect(ctx, 200, 200, 200, 200, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 25px sans-serif";
                    ctx.fillText("Q",15,30);
                    ctx.fillText("D",365,30);
                    ctx.fillText("U",15,390);1
                    ctx.fillText("A",365,390)
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(200,400);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(400,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(400,0);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,400);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(400,400);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.globalAlpha = 0.1;
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(200, 200, 66 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;

                    var ptq =  Math.sqrt(Math.pow({{ ($pro_qn *2) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($pro_un *2) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($pro_an *2) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($pro_dn *2) ?? 0}}, 2)/2);

                    var ptqX = 200 - ptq;
                    var ptqY = 200 - ptq;

                    var ptuX = 200 - ptu;
                    var ptuY = 200 + ptu;

                    var ptaX = 200 + pta;
                    var ptaY = 200 + pta;

                    var ptdX = 200 + ptd;
                    var ptdY = 200 - ptd;

                    //NUEVA LINEA
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=2;
                    ctx.beginPath();
                    ctx.moveTo(ptqX,ptqY);
                    ctx.lineTo(ptuX,ptuY);
                    ctx.lineTo(ptaX,ptaY);
                    ctx.lineTo(ptdX,ptdY);
                    ctx.lineTo(ptqX,ptqY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 6;
                    ctx.fillStyle = "#1c74ac";

                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqX, ptqY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptuX, ptuY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptaX, ptaY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdX, ptdY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{$pro_qn ?? 0}},ptqX -5 ,ptqY -5);
                    ctx.fillText({{$pro_un ?? 0}},ptuX -10 ,ptuY +10);
                    ctx.fillText({{$pro_an ?? 0}},ptaX +5 ,ptaY +5);
                    ctx.fillText({{$pro_dn ?? 0}},ptdX +5 ,ptdY -5);
            }

            function quadcircustancial()
            {
                    var ctx = document.getElementById('cuadrantesc').getContext('2d');

                    roundedRect(ctx, 0, 0, 200, 200, 20,"#1F68AF");
                    roundedRect(ctx, 0, 200, 200, 200, 20,"#0B8F3B");
                    roundedRect(ctx, 200, 0, 200, 200, 20,"#F5E517");
                    roundedRect(ctx, 200, 200, 200, 200, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 25px sans-serif";
                    ctx.fillText("Q",15,30);
                    ctx.fillText("D",365,30);
                    ctx.fillText("U",15,390);1
                    ctx.fillText("A",365,390)
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(200,400);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(400,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(400,0);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,400);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(400,400);
                    ctx.lineTo(200,200);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.globalAlpha = 0.1;
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(200, 200, 66 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;

                    var ptq =  Math.sqrt(Math.pow({{ ($pro_qc *2) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($pro_uc *2) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($pro_ac *2) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($pro_dc *2) ?? 0}}, 2)/2);

                    var ptqX = 200 - ptq;
                    var ptqY = 200 - ptq;

                    var ptuX = 200 - ptu;
                    var ptuY = 200 + ptu;

                    var ptaX = 200 + pta;
                    var ptaY = 200 + pta;

                    var ptdX = 200 + ptd;
                    var ptdY = 200 - ptd;

                    //NUEVA LINEA
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=2;
                    ctx.beginPath();
                    ctx.moveTo(ptqX,ptqY);
                    ctx.lineTo(ptuX,ptuY);
                    ctx.lineTo(ptaX,ptaY);
                    ctx.lineTo(ptdX,ptdY);
                    ctx.lineTo(ptqX,ptqY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 6;
                    ctx.fillStyle = "#1c74ac";

                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqX, ptqY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();



                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptuX, ptuY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptaX, ptaY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdX, ptdY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{$pro_qc ?? 0}},ptqX -5 ,ptqY -5);
                    ctx.fillText({{$pro_uc ?? 0}},ptuX -10 ,ptuY +10);
                    ctx.fillText({{$pro_ac ?? 0}},ptaX +5 ,ptaY +5);
                    ctx.fillText({{$pro_dc ?? 0}},ptdX +5 ,ptdY -5);
            }

            function roundedRect(ctx,x,y,width,height,radius,color)
            {
                ctx.beginPath();
                ctx.fillStyle = color;
                ctx.moveTo(x,y+radius);
                ctx.lineTo(x,y+height-radius);
                ctx.quadraticCurveTo(x,y+height,x+radius,y+height);
                ctx.lineTo(x+width-radius,y+height);
                ctx.quadraticCurveTo(x+width,y+height,x+width,y+height-radius);
                ctx.lineTo(x+width,y+radius);
                ctx.quadraticCurveTo(x+width,y,x+width-radius,y);
                ctx.lineTo(x+radius,y);
                ctx.quadraticCurveTo(x,y,x,y+radius);
                ctx.fill();
                //ctx.stroke();
            }

             /* bar chart */
            var barChartNucleo = function()
            {
                var barChartData = {
                    labels: [""],
                    display: true,
                    datasets: [
                    {
                        label: "Azul",
                        backgroundColor:"#1F68AF",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorAZ}}
                        ]
                    },
                    {
                        label: "Verde",
                        backgroundColor: "#0B8F3B",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorVE}}
                        ]
                    },
                    {
                        label: "Rojo",
                        backgroundColor: "#E12C2B",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorRO}}
                        ]
                    },
                    {
                        label: "Amarillo",
                        backgroundColor: "#F5E517",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorAM}}
                        ]
                    }

                ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        responsive: true,
                        legend:
                        {
                            position: 'top',
                        },
                        title:
                        {
                            display: true,
                            text: 'Núcleo'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: false,
                                    labelString: '--'
                                },
                                gridLines:
                                {
                                    display: true,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: true,
                                    fontSize: 11
                                }
                            }],
                            yAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: false,
                                    labelString: 'Profit margin (approx)'
                                },
                                gridLines:
                                {
                                    display: true,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: true,
                                    fontSize: 11
                                }
                            }]
                        }
                    }
                };


                new Chart($("#barChart > canvas").get(0).getContext("2d"), config);
            }

            var barChartCircustancial = function()
            {
                var barChartData = {
                    labels: [""],
                    display: true,
                    datasets: [
                    {
                        label: "Azul",
                        backgroundColor:"#1F68AF",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorAZc}}
                        ]
                    },
                    {
                        label: "Verde",
                        backgroundColor: "#0B8F3B",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorVEc}}
                        ]
                    },
                    {
                        label: "Rojo",
                        backgroundColor: "#E12C2B",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorROc}}
                        ]
                    },
                    {
                        label: "Amarillo",
                        backgroundColor: "#F5E517",
                        borderColor: color.primary._500,
                        borderWidth: 1,
                        data: [
                            {{$PorAMc}}
                        ]
                    }

                ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        responsive: true,
                        legend:
                        {
                            position: 'top',
                        },
                        title:
                        {
                            display: true,
                            text: 'Circustancial'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: false,
                                    labelString: '--'
                                },
                                gridLines:
                                {
                                    display: true,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: true,
                                    fontSize: 11
                                }
                            }],
                            yAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: false,
                                    labelString: 'Profit margin (approx)'
                                },
                                gridLines:
                                {
                                    display: true,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: true,
                                    fontSize: 11
                                }
                            }]
                        }
                    }
                };


                new Chart($("#barChartC > canvas").get(0).getContext("2d"), config);
            }


    </script>
@stop

