
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fs-xxl fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
            CEREBRO360
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="text-left fs-xl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
                    {{ $evaluacion->nombre . ' ' . $evaluacion->apellido}}
                </div>
            </div>
            <div class="col-sm-6 text-right">
                Fecha Emisión: {{ $fecha}}
            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="text-left fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            PERFIL CIRCUNSTANCIAL
        </div>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
            COMPARATIVA PUNTAJE POR CUADRANTE
        </div>
        <div class="row">
            <div class="col-sm-3">
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        {{ $PT_CIRCUN_AZ }} <br>
                        <div class="js-easy-pie-chart color-primary-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="{{ (($PT_CIRCUN_AZ * 100)/150) }}" data-piesize="180" data-linewidth="20" data-scalelength="10">
                            <div class="js-easy-pie-chart color-primary-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{(( $PT_NUCLEO_AZ * 100)/150) }}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">{{ $PT_NUCLEO_AZ }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        {{ $PT_CIRCUN_VE }} <br>
                        <div class="js-easy-pie-chart color-fusion-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="{{ (($PT_CIRCUN_VE * 100) / 150) }}" data-piesize="180" data-linewidth="20" data-scalelength="10">
                            <div class="js-easy-pie-chart color-fusion-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{(($PT_NUCLEO_VE * 100) / 150)}}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">{{$PT_NUCLEO_VE}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <br>
                <canvas id="comportamientoc" width="400px" height="400px"></canvas>
                <canvas id="leyendacomportamientoc" width="400px" height="30px"></canvas>
                <canvas id="leyendacomparativa" width="400px" height="30px"></canvas>
            </div>
            <div class="col-sm-3">
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        {{  $PT_CIRCUN_AM }} <br>
                        <div class="js-easy-pie-chart color-warning-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="{{  (($PT_CIRCUN_AM * 100) / 150) }}"  data-piesize="180" data-linewidth="20" data-scalelength="10">
                            <div class="js-easy-pie-chart color-warning-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{ (($PT_NUCLEO_AM * 100) / 150) }}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">{{$PT_NUCLEO_AM}}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        {{$PT_CIRCUN_RO }} <br>
                        <div class="js-easy-pie-chart color-danger-50 position-relative d-inline-flex align-items-center justify-content-center" data-percent="{{ (($PT_CIRCUN_RO * 100 ) / 150) }}" data-piesize="180" data-linewidth="20" data-scalelength="10">
                            <div class="js-easy-pie-chart color-danger-500 position-relative position-absolute pos-left pos-right pos-top pos-bottom d-flex align-items-center justify-content-center" data-percent="{{ (($PT_NUCLEO_RO * 100) / 150)}}" data-piesize="140" data-linewidth="25" data-scalelength="10" data-scalecolor="#fff">
                                <span class="d-flex align-items-center justify-content-center position-absolute pos-left pos-right pos-top pos-bottom fw-300 fs-xs text-primary">{{$PT_NUCLEO_RO}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br><br><br><br>
<div class="row">
    <div class="col-sm-1">
    </div>
    <div class="col-sm-6">
        <div class="text-left fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            FLUJO DEL PENSAMIENTO
        </div>
        TIPO DE FLUJO: <b>{{ $FLUJO_PENSAMIENTO }}</b>
        <br><br>
        <canvas id="flujoPensamiento" width="300px" height="300px"></canvas>
        <canvas id="flujoLeyenda" width="300px" height="30px"></canvas>
    </div>

    <div class="col-sm-5 text-center">
        <div class="text-left fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            8 INTELIGENCIAS
        </div>
        <br><br><br><br>
        <div class="row">
            <div class="col-sm-1">
            </div>
            <div class="col-sm-8">
                <div id="inteligencias">
                    <canvas id="inteligenciascnv" style="width:50px; height:50px;"></canvas>
                </div>
                <br><br>
                <canvas id="leyendainteligencias" width="400px" height="90px"></canvas>
            </div>
        </div>
    </div>


</div>
