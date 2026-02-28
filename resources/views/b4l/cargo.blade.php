@extends('layouts.app')

@section('title', 'Cargos')

    @section('css')
    {!!Html::style('css/estilos-impresion.css')!!}

    @stop
@section('content')


        <div class="container">
            <div data-size="A4">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="text-center fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
                            CUADRANTES DEL CARGO
                        </div>
                        <div class="text-center fw-900 fs-xl color-fusion-500 keep-print-font pt-1 l-h-n m-0">
                            {{ $nombreCargo }}
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="text-left fs-xl fw-900 color-primary-500 keep-print-font pt-1 l-h-n m-0">
                            Área: {{$departamento}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-right fs-xl fw-900 color-primary-500 keep-print-font pt-1 l-h-n m-0">
                            Nivel: {{ $nivel }}
                        </div>
                    </div>
                </div>
                <br><br>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <br><br>
                                <div class="row">
                                    <div class="col-sm-6 text-center">
                                        <div class="js-easy-pie-chart color-primary-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="100" data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-primary-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{ (($PO_NUCLEO_AZ*100)/150) }}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex fw-900 align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs">{{ $PO_NUCLEO_AZ }} % </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-6 text-center">
                                        <div class="js-easy-pie-chart color-fusion-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="100" data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-fusion-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{(($PO_NUCLEO_VE * 100)/150)}}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex fw-900 align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs ">{{ $PO_NUCLEO_VE }} %</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <canvas id="comportamienton" width="400px" height="400px"></canvas>
                            </div>
                            <div class="col-sm-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-6 text-center">
                                        <div class="js-easy-pie-chart color-warning-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="100"  data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-warning-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{(($PO_NUCLEO_AM * 100)/150)}}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex fw-900 align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-dark">{{ $PO_NUCLEO_AM }} %</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-6 text-center">
                                        <div class="js-easy-pie-chart color-danger-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="100" data-piesize="180" data-linewidth="20" data-scalelength="10">
                                            <div class="js-easy-pie-chart color-danger-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{(($PO_NUCLEO_RO * 100)/150)}}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                                <span class="d-flex fw-900 align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs">{{ $PO_NUCLEO_RO }} %</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br><br>
                <div class="row">
                    <div class="col-sm-3 text-center">
                    </div>
                    <div class="col-sm-6 text-center">
                            <br><br>
                            <div class="row">
                                <div class="col-sm-3">
                                    <img src="{{ asset('img/brain/cz1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                                        {{ $PT_NUCLEO_AZ }}  pts
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <img src="{{ asset('img/brain/cv1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                                        {{ $PT_NUCLEO_VE }}  pts
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <img src="{{ asset('img/brain/cr1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                                        {{ $PT_NUCLEO_RO }}  pts
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <img src="{{ asset('img/brain/ca1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                                        {{ $PT_NUCLEO_AM }}  pts
                                    </div>
                                </div>
                            </div>

                    </div>
                    <div class="col-sm-3 text-center">
                    </div>
                </div>
                <hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="text-center fs-xxl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
                            RESULTADOS
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-2">
                    </div>
                    <div class="col-sm-8">
                        <table class="table m-0 table-striped table-sm">
                            <thead>
                            <th class="text-left">POSTULANTE</th>
                            <th class="text-center">PORCENTAJE DE COMPATIBILIDAD</th>
                            </thead>
                            <tbody>
                                @foreach($resultados as $resultado)
                                <tr>
                                    <td class="text-left">{{ $resultado->apellidop . ' ' . $resultado->nombrep}}</td>
                                    <td class="text-center">{{ $resultado->porcentaje_cargo}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-sm-2">
                    </div>
                </div>
            </div>
        </div>





@stop

@section('scripts')
    <script src="{{ asset('js/statistics/easypiechart/easypiechart.bundle.js')}}"></script>








<script>

            $(document).ready(function()
            {
                nucleo();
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
                    ctx.font = "bold 34px sans-serif";
                    ctx.fillText("Q",50,40);
                    ctx.fillText("D",340,40);
                    ctx.fillText("U",50,380);
                    ctx.fillText("A",340,380);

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
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++) {
                    ctx.beginPath();
                    ctx.arc(200, 200, 66 * i, 0, Math.PI * 2, true);
                    ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //$PT_NUCLEO_AZ
                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ *2) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE *2) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO *2) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM *2) ?? 0}}, 2)/2);
                    //alert (ptu);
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
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -5 ,ptqY -5);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -10 ,ptuY +10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY +5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +5 ,ptdY -5);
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
            }

</script>

@stop

