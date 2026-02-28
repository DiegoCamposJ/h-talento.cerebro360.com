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
            <div class="row">
                <div class="col-sm-12">
                    <div id="panel-15" class="panel">
                        <div class="panel-hdr">
                            <h2>
                            ANÁLISIS GRUPAL DE RESULTADOS
                            </h2>
                        </div>
                        <div class="panel-container show">
                            <div class="panel-content">
                                <div class="panel-tag">
                                    {{$participantes[0]->descripcion}}
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div id="barChart">
                                            <canvas style="width:100%; height:300px;"></canvas>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-2">
                                            </div>
                                            <div class="col-sm-10">
                                                <br><br><br>
                                                <canvas id="comportamienton" width="400px" height="400px"></canvas>
                                            </div>
                                        </div>



                                    </div>
                                    <div class="col-sm-6">
                                        <div id="barChartC">
                                            <canvas style="width:100%; height:300px;"></canvas>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>



            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-4">
                    <div class="p-3 {{$CLASEN}} rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-4 d-block l-h-n m-0 fw-500">
                               {{$FCOLORN }} &nbsp;&nbsp;  {{$PorColorN}}%
                            <small class="m-0 l-h-n">Color del equipo</small>
                            </h3>
                        </div>
                        <i class="fal fa-user position-absolute pos-right pos-bottom opacity-15 mb-n1 mr-n1" style="font-size:6rem"></i>
                    </div>
                </div>
                <div class="col-sm-2">
                </div>
                <div class="col-sm-4">
                    <div class="p-3 {{$CLASEC}} rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-4 d-block l-h-n m-0 fw-500">
                            {{$FCOLORC}} &nbsp;&nbsp;  {{$PorColorC}}%
                            <small class="m-0 l-h-n">Color del equipo</small>
                            </h3>
                        </div>
                        <i class="fal fa-user position-absolute pos-right pos-bottom opacity-15 mb-n1 mr-n1" style="font-size:6rem"></i>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <br>

                </div>
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <br>
                    <canvas id="comportamientoc" width="400px" height="400px"></canvas>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-1">
                    <div class="p-3 bg-primary-300 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                {{$cntAZn}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="p-3 bg-warning-400 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                            {{$cntVEn}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="p-3 bg-success-200 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                            {{$cntROn}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1 col-xl-1">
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
                <div class="col-sm-1">
                    <div class="p-3 bg-primary-300 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                {{$cntAZc}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="p-3 bg-warning-400 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                {{$cntVEc}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="p-3 bg-success-200 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                {{$cntROc}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1 col-xl-1">
                    <div class="p-3 bg-info-200 rounded overflow-hidden position-relative text-white mb-g">
                        <div class="">
                            <h3 class="display-5 d-block l-h-n m-0 fw-500">
                                {{$cntAMc}}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <br><br><br>
            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <div class="text-center fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                        CUADRANTES NÚCLEO
                    </div>
                </div>
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <div class="text-center fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                        CUADRANTES CIRCUSTANCIAL
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <br>
                    <canvas id="cuadrantesn" width="400px" height="400px"></canvas>
                </div>
                <div class="col-sm-1">
                </div>
                <div class="col-sm-5">
                    <br>
                    <canvas id="cuadrantesc" width="400px" height="400px"></canvas>
                </div>
            </div>
    <hr>
            <br><br>
            <div class="row">
                <div class="col-sm-12">
                    <div class="text-center fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                        EQUIPO
                    </div>
                    <div id="dt-basic-example_wrapper" class="dataTables_wrapper dt-bootstrap4">
                        <div class="row mb-3"><div class="col-sm-12 col-md-6 d-flex align-items-center justify-content-start">
                            <div id="dt-basic-example_filter" class="dataTables_filter">
                                <label><div class="input-group-text d-inline-flex width-3 align-items-center justify-content-center border-bottom-right-radius-0 border-top-right-radius-0 border-right-0">
                                    <i class="fal fa-search"></i></div>
                                    <input type="search" class="form-control border-top-left-radius-0 border-bottom-left-radius-0 ml-0 width-lg shadow-inset-1" placeholder="Search" aria-controls="dt-basic-example"></label></div></div><div class="col-sm-12 col-md-6 d-flex align-items-center justify-content-end"><div class="dataTables_length" id="dt-basic-example_length"><label>Show <select name="dt-basic-example_length" aria-controls="dt-basic-example" class="form-control custom-select"><option value="10">10</option><option value="15">15</option><option value="25">25</option><option value="50">50</option><option value="100">100</option><option value="-1">All</option></select> entries</label></div>
                                </div>
                                </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                        <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100 dataTable dtr-inline" role="grid" aria-describedby="dt-basic-example_info" style="width: 1096px;">
                                                <thead>
                                                    <tr role="row">
                                                        <th class="sorting_asc" tabindex="0" aria-controls="dt-basic-example" rowspan="1" colspan="1" style="width: 172px;" aria-sort="ascending" aria-label="Name: activate to sort column descending">Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($equipos as $equipo)
                                                    <tr role="row" class="odd">
                                                        <td class="dtr-control sorting_1" tabindex="0">{{$equipo->apellido . ' ' .  $equipo->nombre  }}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>

                                            </table></div></div><div class="row"><div class="col-sm-12 col-md-5"><div class="dataTables_info" id="dt-basic-example_info" role="status" aria-live="polite">Showing 1 to 10 of 57 entries</div></div><div class="col-sm-12 col-md-7"><div class="dataTables_paginate paging_simple_numbers" id="dt-basic-example_paginate"><ul class="pagination"><li class="paginate_button page-item previous disabled" id="dt-basic-example_previous"><a href="#" aria-controls="dt-basic-example" data-dt-idx="0" tabindex="0" class="page-link"><i class="fal fa-chevron-left"></i></a></li><li class="paginate_button page-item active"><a href="#" aria-controls="dt-basic-example" data-dt-idx="1" tabindex="0" class="page-link">1</a></li><li class="paginate_button page-item "><a href="#" aria-controls="dt-basic-example" data-dt-idx="2" tabindex="0" class="page-link">2</a></li><li class="paginate_button page-item "><a href="#" aria-controls="dt-basic-example" data-dt-idx="3" tabindex="0" class="page-link">3</a></li><li class="paginate_button page-item "><a href="#" aria-controls="dt-basic-example" data-dt-idx="4" tabindex="0" class="page-link">4</a></li><li class="paginate_button page-item "><a href="#" aria-controls="dt-basic-example" data-dt-idx="5" tabindex="0" class="page-link">5</a></li><li class="paginate_button page-item "><a href="#" aria-controls="dt-basic-example" data-dt-idx="6" tabindex="0" class="page-link">6</a></li><li class="paginate_button page-item next" id="dt-basic-example_next"><a href="#" aria-controls="dt-basic-example" data-dt-idx="7" tabindex="0" class="page-link"><i class="fal fa-chevron-right"></i></a></li></ul></div></div></div></div>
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

