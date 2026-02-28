<br><br><br>
<div class="row">
    <div class="col-sm-6">

        <div class="fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
            QUAD® LEP
        </div>
        <div class="fs-xl keep-print-font pt-1 l-h-n m-0">
            <br>
            <span class="text-justify">
                Las 6 dimensiones clave que impulsan el desempeño, la productividad y competitividad del negocio son:
            </span>
            <br><br>
            <ul>
                <li><strong>Satisfacción personal</strong> - ¿Cómo se sienten los individuos en la organización?</li>
                <li><strong>Motivación</strong> - ¿El equipo está motivado y conocen su niveles individuales de madurez con relación a la tarea?</li>
                <li><strong>Liderazgo</strong> - ¿Qué tan confiable e inspirador es su liderazgo?</li>
                <li><strong>Estrategia y Planificación</strong> - ¿Qué tan robusta y comprendida, por el equipo, es su estrategia?</li>
                <li><strong>Cultura del cambio</strong> - ¿Qué tanto el líder facilita el cambio?</li>
                <li><strong>Administración</strong> - ¿Qué tan efectivamente maneja situaciones?</li>
            </ul>

        </div>
    </div>
    <div class="col-sm-6">
        <div class="row">

                    <div class="fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                        Leyenda
                    </div>
                    <br><br><br><br>
                    <div class="fs-xl keep-print-font pt-1 l-h-n m-0">
                        <ul>
                            <li>0 - 1 = Pobre desempeño (atención inmediata requerida)</li>
                            <li>1 - 2 = Por debajo del promedio (se debe brindar atención urgente)</li>
                            <li>2 - 3 = Bueno (alta prioridad se necesita mas investigación)</li>
                            <li>3 - 4 = Muy bueno (fuerte desempeño que debe de ser llevado e impulsado al siguiente nivel)</li>
                            <li>4 - 5 = Excelente (ventaja competitiva y área de utilidades – refuerza y premia)</li>
                        </ul>
                    </div>

        </div>
    </div>
</div>
<hr style="height:2px;border-width:0px;color:#2198F3;background-color:#2198F3">

<div class="row">
        <div class="col-sm-12">
            <div class="fs-xxl fw-900 color-warning-600 keep-print-font pt-1 l-h-n m-0">
                {{ $textTipoUsuario }}
            </div>
            <div class="text-left fs-xl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                {{ $evaluacion->nombre . ' ' . $evaluacion->apellido }}
            </div>
            <div id="radarChart"></div>
        </div>

</div>
<div class="row">
    <div class="col-sm-3">
    </div>
    <div class="col-sm-6">
            <div class="text-left fs-xxl color-warning-600 keep-print-font pt-1 l-h-n m-0">
                Puntuación de las dimensiones
            </div>
            <br>
            <div id="pag2text2" class="text-justify fs-xl keep-print-font pt-1 l-h-n m-0">
                <table>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Satisfacción&nbsp;Personal</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[0] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Motivación</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[5] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Liderazgo</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[4] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Estrategia&nbsp;y&nbsp;Planificación</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[3] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Cultura&nbsp;Organizacional</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[2] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30px;">&nbsp;</td>
                        <td style="width: 100px;"><strong>Administración</strong></td>
                        <td style="width: 10px;"></td>
                        <td>{{ $valuesUsuario[1] }}</td>
                    </tr>
                </table>
            </div>
    </div>
    <div class="col-sm-3">
    </div>
</div>



