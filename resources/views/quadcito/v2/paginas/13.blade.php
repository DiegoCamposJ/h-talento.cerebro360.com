<div class="row">

    <div class="col-sm-12 text-center">
        <div class="text-center fs-xxl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
        RECOMENDACIONES SEGÚN TU PERFIL CEREBRAL
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-6">
        <br><br>
        <div class="text-left fs-xxl color-primary-600 keep-print-font pt-1 l-h-n m-0">
            ORIENTACIÓN VOCACIONAL
        </div>
        <div class="text-left fs-xxl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
            CEREBRAL
        </div>
    </div>
    <div class="col-sm-6">
        <div class="row">
            <div class="col-sm-12">
                    <br>
                    <img id="cnvpag8_img1" src="{{ asset('img/brain/brainGrade.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 40%;">
            </div>
        </div>
    </div>
</div>

<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">
<!-- NÚCLEO vs PROFESIONES -->
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
             NÚCLEO vs PROFESIONES
        </div>
        <br><br>
        <div class="row text-center">
            <div class="col-sm-3">
                <b><span id="pag8profesion1"  class="text-info">{{$profesiones[0]->orden . '  ' . $profesiones[0]->profesion . '  ' .  $profesiones[0]->evaluacion }}</span></b><br><br>
                <canvas id="profesion1" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8profesion2" class="text-info">{{$profesiones[1]->orden . '  ' .$profesiones[1]->profesion . '  ' .  $profesiones[1]->evaluacion}}</span></b><br><br>
                <canvas id="profesion2" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8profesion3" class="text-info">{{$profesiones[2]->orden . '  ' . $profesiones[2]->profesion . '  ' .  $profesiones[2]->evaluacion}}</span></b><br><br>
                <canvas id="profesion3" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8profesion4" class="text-info">{{$profesiones[3]->orden . '  ' . $profesiones[3]->profesion . '  ' .  $profesiones[3]->evaluacion}}</span></b><br><br>
                <canvas id="profesion4" width="200px" height="200px"></canvas>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-sm-12">
                <canvas id="leyendacarreras" width="400px" height="30px"></canvas>
            </div>
        </div>




    </div>
</div>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">
<!-- NÚCLEO vs TECNOLOGÍAS -->
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
             NÚCLEO vs TECNOLOGÍAS
        </div>
        <br><br>
        <div class="row text-center">
            <div class="col-sm-3">
                <b><span id="pag8tecnologia1" class="text-info">{{$tecnologias[0]->orden . '  ' . $tecnologias[0]->profesion . '  ' .  $tecnologias[0]->evaluacion }}</span></b><br><br>
                <canvas id="tecnologia1" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8tecnologia2" class="text-info">{{$tecnologias[1]->orden . '  ' .$tecnologias[1]->profesion . '  ' .  $tecnologias[1]->evaluacion}}</span></b><br><br>
                <canvas id="tecnologia2" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8tecnologia3" class="text-info">{{$tecnologias[2]->orden . '  ' . $tecnologias[2]->profesion . '  ' .  $tecnologias[2]->evaluacion}}</span></b><br><br>
                <canvas id="tecnologia3" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8tecnologia4" class="text-info">{{$tecnologias[3]->orden . '  ' . $tecnologias[3]->profesion . '  ' .  $tecnologias[3]->evaluacion}}</span></b><br><br>
                <canvas id="tecnologia4" width="200px" height="200px"></canvas>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-sm-12">
                <canvas id="leyendacarreras2" width="400px" height="30px"></canvas>
            </div>
        </div>




    </div>
</div>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">

<!-- NÚCLEO vs NUEVAS -->
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
             NÚCLEO vs CARRERAS NUEVAS
        </div>
        <br><br>
        <div class="row text-center">
            <div class="col-sm-3">
                <b><span id="pag8nueva1" class="text-info">{{$nuevas[0]->orden . '  ' . $nuevas[0]->profesion . '  ' .  $nuevas[0]->evaluacion }}</span></b><br><br>
                <canvas id="nueva1" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8nueva2" class="text-info">{{$nuevas[1]->orden . '  ' .$nuevas[1]->profesion . '  ' .  $nuevas[1]->evaluacion}}</span></b><br><br>
                <canvas id="nueva2" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8nueva3" class="text-info">{{$nuevas[2]->orden . '  ' . $nuevas[2]->profesion . '  ' .  $nuevas[2]->evaluacion}}</span></b><br><br>
                <canvas id="nueva3" width="200px" height="200px"></canvas>
            </div>
            <div class="col-sm-3">
                <b><span id="pag8nueva4" class="text-info">{{$nuevas[3]->orden . '  ' . $nuevas[3]->profesion . '  ' .  $nuevas[3]->evaluacion}}</span></b><br><br>
                <canvas id="nueva4" width="200px" height="200px"></canvas>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-sm-12">
                <canvas id="leyendacarreras3" width="400px" height="30px"></canvas>
            </div>
        </div>




    </div>
</div>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">

<!-- NÚCLEO vs SELECCIONADAS -->
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
             NÚCLEO vs TUS CARRERAS SELECCIONADAS
        </div>
        <br><br>
        <div class="row text-center">
            <div class="col-sm-3">

                <b><span id="pag8seleccionada1" class="text-info">{{ $seleccionadas[0]->profesion . '  ' .  $seleccionadas[0]->evaluacion }}</span></b><br><br>
                <canvas id="seleccionada1" width="200px" height="200px"></canvas>

            </div>
            <div class="col-sm-3">

                <b><span id="pag8seleccionada2" class="text-info">{{ $seleccionadas[1]->profesion . '  ' .  $seleccionadas[1]->evaluacion}}</span></b><br><br>
                <canvas id="seleccionada2" width="200px" height="200px"></canvas>

            </div>
            <div class="col-sm-3">

                <b><span id="pag8seleccionada3" class="text-info">{{ $seleccionadas[2]->profesion . '  ' .  $seleccionadas[2]->evaluacion}}</span></b><br><br>
                <canvas id="seleccionada3" width="200px" height="200px"></canvas>

            </div>
            <div class="col-sm-3">

                <b><span id="pag8seleccionada4" class="text-info">{{ $seleccionadas[3]->profesion . '  ' .  $seleccionadas[3]->evaluacion}}</span></b><br><br>
                <canvas id="seleccionada4" width="200px" height="200px"></canvas>

            </div>
        </div>

        <div class="row text-center">
            <div class="col-sm-12">
                <canvas id="leyendacarreras4" width="400px" height="30px"></canvas>
            </div>
        </div>




    </div>
</div>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">

