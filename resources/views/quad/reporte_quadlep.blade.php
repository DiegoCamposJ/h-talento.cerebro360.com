@extends('layouts.app')

@section('title', 'Reporte QUAD LEP')

    @section('css')
    {!!Html::style('css/estilos-impresion.css')!!}
    {!!Html::style('css/caratula.css')!!}
    {!!Html::style('css/app-divider.css')!!}
    {!!Html::style('css/saltopagina.css')!!}

@stop
@section('content')

        <div class="row">
            <div class="col-sm-4">
            </div>
            <!-- <div class="col-sm-4">

            </div> -->
            <div class="col-sm-4">
            </div>
        </div>
        <br><br>
        <div class="container">
            <div data-size="A4">
                    <!--PÁGINA 1 -->
                    @include('quad.paginaslep.1')
                    <div class="saltoDePagina"></div>
                        <!--PÁGINA 2-->
                        @include('quad.paginaslep.2')
                        <div class="saltoDePagina"></div>
                        <br>
                        @include('quad.paginaslep.2_1')

                        <div class="saltoDePagina"></div>
                        <br><br>

                        @include('quad.paginaslep.3')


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
    <script src="{{ asset('js/down.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
    const labels = @json($labels);
    // Asegurar rango 0–5 y números
    const valueUsuario  = @json($valuesUsuario).map(v => Math.max(0, Math.min(5, Number(v) || 0)));

    const valueLider = @json($valuesLider).map(v => Math.max(0, Math.min(5, Number(v) || 0)));
    const valueEquipo = @json($valuesEquipo).map(v => Math.max(0, Math.min(5, Number(v) || 0)));

    const optionsUsuario = {
        chart: {
        type: 'radar',
        height: 680,
        toolbar: { show: false }
        },
        series: [{
        name: 'Usuario',
        data: valueUsuario
        }
    ],
        labels: labels,                 // Ejes (radiales)
        xaxis: {
        categories: labels,
        labels: { style: { fontSize: '13px', colors: '#000' } }
        },
        yaxis: {                        // Escala 0–5
        min: 0,
        max: 5,
        tickAmount: 5,
        labels: { formatter: (v) => v.toFixed(0) }
        },
        plotOptions: {
        radar: {
            polygons: {
            strokeColors: '#e0e0e0', // color de las líneas de la cuadrícula
            fill: { colors: ['transparent'] } // cuadrículas claras, como la imagen
            }
        }
        },
        stroke: { width: 2, curve: 'straight' },
        markers: { size: 5 },
        fill: { opacity: 0.35 },
        dataLabels: { enabled: true },
       colors: ['#6f42c1'],         // morado similar
        tooltip: {
        y: { formatter: (v) => v.toFixed(2) }
        }
    };

    const optionsEquipo = {
        chart: {
        type: 'radar',
        height: 680,
        toolbar: { show: false }
        },
        series: [{
        name: 'Lider',
        data: valueLider
        },
        {
            name: 'Equipo',
            data: valueEquipo
        }
    ],
        labels: labels,                 // Ejes (radiales)
        xaxis: {
        categories: labels,
        labels: { style: { fontSize: '13px', colors: '#000' } }
        },
        yaxis: {                        // Escala 0–5
        min: 0,
        max: 5,
        tickAmount: 5,
        labels: { formatter: (v) => v.toFixed(0) }
        },
        plotOptions: {
        radar: {
            polygons: {
            strokeColors: '#e0e0e0', // color de las líneas de la cuadrícula
            fill: { colors: ['transparent'] } // cuadrículas claras, como la imagen
            }
        }
        },
        stroke: { width: 2, curve: 'straight' },
        markers: { size: 5 },
        fill: { opacity: 0.35 },
        dataLabels: { enabled: true },
       colors: ['#6f42c1', '#FF5733'],         // morado similar
        tooltip: {
        y: { formatter: (v) => v.toFixed(2) }
        }
    };

    new ApexCharts(document.querySelector('#radarChart'), optionsUsuario).render();

    new ApexCharts(document.querySelector('#radarChartEquipo'), optionsEquipo).render();


    // const labels   = @json($labels);
    //  const actual   = @json($valuesEquipo).map(v => Math.max(0, Math.min(5, Number(v)||0)));
    //  const objetivo = @json($valuesLider).map(v => Math.max(0, Math.min(5, Number(v)||0)));

    // const optionsEquipo = {
    //     chart: { type: 'radar', height: 420, toolbar: { show: false } },
    //     series: [
    //     { name: 'Equipo',   data: actual },
    //     { name: 'Lider', data: objetivo },
    //     ],
    //     labels: labels,
    //     yaxis: { min: 0, max: 5, tickAmount: 5, labels: { formatter: v => v.toFixed(0) } },
    //     plotOptions: {
    //     radar: {
    //         polygons: {
    //         strokeColors: '#e0e0e0',
    //         fill: { colors: ['transparent'] }
    //         }
    //     }
    //     },
    //     markers: { size: 5 },
    //     stroke: { width: 3 },
    //     fill: [
    //     { opacity: 0.28 },     // Actual
    //     { opacity: 0.18 },     // Objetivo (un poco más claro)
    //     ],
    //     colors: ['#6f42c1', '#9a7bd8'],  // tonos morados
    //     legend: { position: 'top' },
    //     tooltip: {
    //     shared: true,
    //     y: {
    //         formatter: (val, { seriesIndex, dataPointIndex, w }) => {
    //         // Delta contra la primera serie (Actual)
    //         const base = w.config.series[0].data[dataPointIndex];
    //         const delta = seriesIndex === 0 ? 0 : (val - base);
    //         const sign = delta > 0 ? '+' : '';
    //         return `${val.toFixed(2)}${seriesIndex === 0 ? '' : ` (${sign}${delta.toFixed(2)})`}`;
    //         }
    //     }
    //     }
    // };






</script>



@stop

