<div class="row">
    <div class="col-sm-6">
        <div class="row">
            <div class="col-sm-12">
                    <br><br><br>
                    <img id="cnvpag4_img1" src="{{ asset('img/brain/logo.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 70%;">
            </div>
        </div>

    </div>
    <div class="col-sm-6">
        <div class="text-center fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            BRAIN QUAD THEORY
        </div>
        <br><br>
        <div id="pag4text1" class="text-justify fs-xl keep-print-font pt-1 l-h-n m-0">
            La teoría QUAD divide al cerebro en cuatro cuadrantes específicos.  Esta definición se obtiene de haber separado primero a tu cerebro en dos hemisferio (teoría Sperry), para luego fraccionarlo en capas (teoría Maclean), tomando en cuenta solo las dos primeras (neocortex, límbico). Todas estas definiciones científicas se simplifican en una metáfora que asigna un color y un grupo de capacidades a cada zona. <br/>
            A continuación descubriremos tus calificaciones en cada cuadrancia.
        </div>
    </div>
</div>

<br><br>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">
<br>
<div class="row">
    <div class="col-sm-12">
        <div class="text-left fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
            AHORA ANALIZAREMOS TU PUNTAJE
        </div>
        <div class="text-left fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            NÚCLEO …
        </div>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-sm-12">
        <div class="text-center fw-900 fs-xl color-primary-600 keep-print-font pt-1 l-h-n m-0">
            TUS PUNTAJES
        </div>
        <div class="row">
            <div class="col-sm-3">
                <br><br><br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <div id="barComparativaAzulN">
                            <canvas  id = "cnvComAzulN" style="width:40%; height:80px;"></canvas>
                        </div>

                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <div id="barComparativaVerdeN">
                            <canvas  id = "cnvComVerdeN" style="width:40%; height:80px;"></canvas>
                        </div>

                    </div>
                </div>

            </div>
            <div class="col-sm-6">
                <br><br>
                <canvas id="comportamienton" width="400px" height="400px"></canvas>
            </div>
            <div class="col-sm-3">
                <br><br><br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <div id="barComparativaAmarilloN">
                            <canvas  id = "cnvComAmarilloN" style="width:40%; height:80px;"></canvas>
                        </div>


                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <div id="barComparativaRojoN">
                            <canvas  id = "cnvComRojoN" style="width:40%; height:80px;"></canvas>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br><br>
<div class="row">
    <div class="col-sm-6">
        <br>
        <div id="pag4text2" class="text-justify fs-xl keep-print-font pt-1 l-h-n m-0">
            Esta puntuación nos muestra cómo el cerebro de la persona evaluada construye la realidad de forma normal (el 95% del pensamiento de un ser humano). Ello significa que el órgano rector del pensamiento en esta instancia no está sometido a presión o cambios súbitos que generen sensaciones de amenaza o inestabilidad.  {{$evaluacion->nombre}} a continuación veremos los puntajes que obtuviste y por tanto la ecuación que determina el orden de tus dominancias:
        </div>
        <br/>
    </div>
    <div class="col-sm-6 text-center">
            <br><br>
            <div class="row">
                <div class="col-sm-3">
                    <img id="pag4imgnz" src="{{ asset('img/brain/cz1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                        {{ $PT_NUCLEO_AZ }}  pts
                    </div>
                </div>
                <div class="col-sm-3">

                    <img id="pag4imgnv" src="{{ asset('img/brain/cv1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                        {{ $PT_NUCLEO_VE }}  pts
                    </div>
                </div>
                <div class="col-sm-3">

                    <img id="pag4imgnr" src="{{ asset('img/brain/cr1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                         {{ $PT_NUCLEO_RO }}  pts
                    </div>
                </div>
                <div class="col-sm-3">

                    <img id="pag4imgna" src="{{ asset('img/brain/ca1.png') }}" style=" display: block;margin-left: auto;margin-right: auto;width: 90%; height: 80%;">
                    <div class="text-center fs-xl fw-900 color-black keep-print-font pt-1 l-h-n m-0">
                         {{ $PT_NUCLEO_AM }}  pts
                    </div>
                </div>
            </div>

    </div>
</div>
