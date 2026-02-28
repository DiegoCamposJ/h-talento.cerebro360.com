@extends('layouts.app')

@section('title', 'Reporte QUADCITO')

@section('content')
        <br><br>
        <div class="row">
            <div class="col-sm-5">
            </div>
            <div class="col-sm-2">
                <button class="btn btn-warning btn-pills btn-block waves-effect waves-themed" onclick="quadcitov2pdf('{{ $datos['nombreCompleto']  }}','{{ $datos['fechareporte']  }}' , '{{ $evaluacion->sexo }}' , '{{ $PT_NUCLEO_AZ }} pts' , '{{ $PT_NUCLEO_VE }} pts' , '{{ $PT_NUCLEO_RO }} pts' , '{{ $PT_NUCLEO_AM }} pts', '{{ $PT_CIRCUN_AZ }} pts' , '{{ $PT_CIRCUN_VE }} pts' , '{{ $PT_CIRCUN_RO }} pts' , '{{ $PT_CIRCUN_AM }} pts', '{{ $COD_CE }}' )"> <strong>Descargar en PDF</strong> </button>
            </div>
            <div class="col-sm-5">
            </div>
        </div>
        <br>
        <div class="container">
            <div data-size="A4">
                     <!--PÁGINA 1 -->
                    @include('quadcito.v2.paginas.1')
                    <!--PÁGINA 2-->
                    <br><br><br><br>
                    <br><br><br><br>
                    @include('quadcito.v2.paginas.2')
                    <!--PÁGINA 3-->
                    <br><br><br><br><br><br><br>
                    @include('quadcito.v2.paginas.3')
                    <!--PÁGINA 4-->
                    <br><br><br><br><br><br>
                    @include('quadcito.v2.paginas.4')
                    <div class="saltoDePagina"></div>
                    <br><br>

                    <!--PÁGINA 5-->
                    @include('quadcito.v2.paginas.5')
                    <div class="saltoDePagina"></div>
                    <br><br>
                    @include('quadcito.v2.paginas.6')
                    <div class="saltoDePagina"></div>

                    @include('quadcito.v2.paginas.7')
                    <div class="saltoDePagina"></div>

                    @include('quadcito.v2.paginas.13')
                    <div class="saltoDePagina"></div>

                    @include('quadcito.v2.paginas.13_1')
                    <div class="saltoDePagina"></div>

                    @include('quadcito.v2.paginas.14')
                    <div class="saltoDePagina"></div>


            </div>
        </div>





@stop

@section('scripts')
    <script src="{{ asset('js/statistics/easypiechart/easypiechart.bundle.js') }}"></script>
    <script src="{{ asset('js/statistics/chartjs/chartjs.bundle.js') }}"></script>
    <script src="{{ asset('js/statistics/chartist/chartist.js') }}"></script>
    <script src="{{ asset('js/statistics/d3/d3.js') }}"></script>
    <script src="{{ asset('js/statistics/c3/c3.js') }}"></script>
    <script src="{{ asset('js/statistics/flot/flot.bundle.js') }}"></script>
    <script src="{{ asset('js/datagrid/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('js/downquadcitov2.js') }}"></script>




<script>


            var barDescriptoresHemisferios = function()
            {
                var barHorizontalStackedData = {

                    datasets: [
                    {
                        label: "Hemisferio  Derecho",
                        backgroundColor: color.fusion._900,
                        data: [@json($PO_conceptual ?? 0),@json($PO_creativo ?? 0),@json($PO_metaforico ?? 0),@json($PO_imaginativo ?? 0),@json($PO_comunicador ?? 0),@json($PO_apasionado ?? 0),@json($PO_empatico ?? 0),@json($PO_capacitador ?? 0)]
                    },
                    {
                        label: "Hemisferio Izquierdo",
                        backgroundColor: color.warning._600,
                        data: [@json($PO_numerico ?? 0),@json($PO_racional ?? 0),@json($PO_resolutor ?? 0),@json($PO_deductivo ?? 0),@json($PO_directivo ?? 0),@json($PO_procedimental ?? 0),@json($PO_articulado ?? 0),@json($PO_estructurado ?? 0)]
                    }],
                    labels:
                         ["", "", "", "", "", "", "",""],
                    // labels:
                    //     ["Numérico", "Racional", "Resolutor", "Deductivo", "Directivo", "Procedimental", "Articulado","Estructurado"],
                };
                var config = {
                    type: 'horizontalBar',
                    data: barHorizontalStackedData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        scales:
                        {
                            yAxes: [
                            {

                                stacked: true,
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 11
                                }
                            }],
                            xAxes: [
                            {
                                display: false,
                                stacked: false,
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 11
                                }
                            }]
                        }
                    }
                }
                new Chart($("#barDescriptoresHemisferios > canvas").get(0).getContext("2d"), config);
            }

            var barCapaCerebral = function()
            {
                var barChartData = {
                    labels: ["",""],
                    datasets: [
                    {
                        label: "NEOCORTEX " + @json(round(($PO_NUCLEO_AZ + $PO_NUCLEO_AM),2)) + " %",
                        backgroundColor: color.warning._600,
                        borderWidth: 1,
                        data: [@json($PO_NUCLEO_AZ ?? 0),@json($PO_NUCLEO_AM ?? 0)]
                    },
                    {
                        label: "",
                        backgroundColor: color.fusion._900,
                        borderWidth: 1,
                        data: [- @json($PO_NUCLEO_VE ?? 0), - @json($PO_NUCLEO_RO ?? 0)]
                    }]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'Capas Cerebrales'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: true,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: true,
                                    fontSize: 20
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
                }
                new Chart($("#barCapaCerebral > canvas").get(0).getContext("2d"), config);
            }


            var barComparativaAzulN = function()
            {
                var barChartData = {
                    labels: ['Q', @json(@round($PO_NUCLEO_AZ,2))   ,'%'],
                    datasets: [
                    {
                        label:  '',
                        backgroundColor: color.primary._50,
                        borderWidth: 2,
                        data: [0,100, 0]
                    },
                    {
                        label: '',
                        backgroundColor: color.primary._500,
                        borderWidth: 2,
                        data: [0,@json(@round($PO_NUCLEO_AZ,2)),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaAzulN > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaVerdeN = function()
            {
                var barChartData = {
                    labels: ['U', @json(@round($PO_NUCLEO_VE,2))   ,'%'],
                    datasets: [
                    {
                        label:  '',
                        backgroundColor: color.fusion._50,
                        borderWidth: 2,
                        data: [0,100, 0]
                    },
                    {
                        label: 'V:' + @json($PO_NUCLEO_VE) + ' %',
                        backgroundColor: color.fusion._500,
                        borderWidth: 2,
                        data: [0,@json(@round($PO_NUCLEO_VE,2)),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaVerdeN > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaAmarilloN = function()
            {
                var barChartData = {
                    labels: ['D', @json(@round($PO_NUCLEO_AM,2))   ,'%'],
                    datasets: [
                    {
                        label:  '',
                        backgroundColor: color.warning._500,
                        borderWidth: 2,
                        data: [0,100, 0]
                    },
                    {
                        label: 'V:' + @json($PO_NUCLEO_AM) + ' %',
                        backgroundColor: color.warning._50,
                        borderWidth: 2,
                        data: [0,@json(@round($PO_NUCLEO_AM,2)),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaAmarilloN > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaRojoN = function()
            {
                var barChartData = {
                    labels: ['A', @json(@round($PO_NUCLEO_RO,2))   ,'%'],
                    datasets: [
                    {
                        label:  '',
                        backgroundColor: color.danger._50,
                        borderWidth: 2,
                        data: [0,100, 0]
                    },
                    {
                        label: 'A:' + @json($PO_NUCLEO_RO) + ' %',
                        backgroundColor: color.danger._500,
                        borderWidth: 2,
                        data: [0,@json(@round($PO_NUCLEO_RO,2)),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: false,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaRojoN > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaAzul = function()
            {
                var barChartData = {
                    labels: ['','',''],
                    datasets: [
                    {
                        label: 'N:' + @json($PT_NUCLEO_AZ),
                        backgroundColor: color.primary._50,
                        borderWidth: 1,
                        data: [0,@json($PT_NUCLEO_AZ ?? 0), 0]
                    },
                    {
                        label: 'C:' + @json($PT_CIRCUN_AZ),
                        backgroundColor: color.primary._500,
                        borderWidth: 1,
                        data: [0,@json($PT_CIRCUN_AZ ?? 0),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: true,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaAzul > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaVerde = function()
            {
                var barChartData = {
                    labels: ['','',''],
                    datasets: [
                    {
                        label: 'N:' + @json($PT_NUCLEO_VE),
                        backgroundColor: color.fusion._50,
                        borderWidth: 1,
                        data: [0,@json($PT_NUCLEO_VE ?? 0), 0]
                    },
                    {
                        label: 'C:' + @json($PT_CIRCUN_VE),
                        backgroundColor: color.fusion._500,
                        borderWidth: 1,
                        data: [0,@json($PT_CIRCUN_VE ?? 0),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: true,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaVerde > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaAmarillo = function()
            {
                var barChartData = {
                    labels: ['','',''],
                    datasets: [
                    {
                        label: 'N:' + @json($PT_NUCLEO_AM),
                        backgroundColor: color.warning._500,
                        borderWidth: 1,
                        data: [0,@json($PT_NUCLEO_AM ?? 0), 0]
                    },
                    {
                        label: 'C:' + @json($PT_CIRCUN_AM),
                        backgroundColor: color.warning._50,
                        borderWidth: 1,
                        data: [0,@json($PT_CIRCUN_AM ?? 0),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: true,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaAmarillo > canvas").get(0).getContext("2d"), config);
            }

            var barComparativaRojo = function()
            {
                var barChartData = {
                    labels: ['','',''],
                    datasets: [
                    {
                        label: 'N:' + @json($PT_NUCLEO_RO),
                        backgroundColor: color.danger._50,
                        borderWidth: 1,
                        data: [0,@json($PT_NUCLEO_RO ?? 0), 0]
                    },
                    {
                        label: 'C:' + @json($PT_CIRCUN_RO),
                        backgroundColor: color.danger._500,
                        borderWidth: 1,
                        data: [0,@json($PT_CIRCUN_RO ?? 0),0]
                    }
                    ]

                };
                var config = {
                    type: 'bar',
                    data: barChartData,
                    options:
                    {
                        legend:
                        {
                            display: true,
                            labels:
                            {
                                display: true
                            }
                        },
                        responsive: true,
                        title:
                        {
                            display: false,
                            text: 'A'
                        },
                        scales:
                        {
                            xAxes: [
                            {
                                display: true,
                                scaleLabel:
                                {
                                    display: true,
                                    labelString: ''
                                },
                                gridLines:
                                {
                                    display: false,
                                    color: "#f2f2f2"
                                },
                                ticks:
                                {
                                    beginAtZero: false,
                                    fontSize: 20
                                }
                            }],
                            yAxes: [
                            {
                                display: false,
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
                }
                new Chart($("#barComparativaRojo > canvas").get(0).getContext("2d"), config);
            }







            $(document).ready(function()
            {
                $('#dt-basic-example').dataTable(
                {
                    responsive: true
                });

                $('.js-thead-colors a').on('click', function()
                {
                    var theadColor = $(this).attr("data-bg");
                    $('#dt-basic-example thead').removeClassPrefix('bg-').addClass(theadColor);
                });

                $('.js-tbody-colors a').on('click', function()
                {
                    var theadColor = $(this).attr("data-bg");
                    $('#dt-basic-example').removeClassPrefix('bg-').addClass(theadColor);
                });

                barDescriptoresHemisferios();
                barComparativaAzulN();
                barComparativaVerdeN();
                barComparativaAmarilloN();
                barComparativaRojoN();
                barCapaCerebral();
                nucleo();
                barComparativaAzul();
                barComparativaVerde();
                barComparativaAmarillo();
                barComparativaRojo();
                circustancial();

                diagramaProfesion1();
                diagramaProfesion2();
                diagramaProfesion3();
                diagramaProfesion4();

                diagramaTecnologia1();
                diagramaTecnologia2();
                diagramaTecnologia3();
                diagramaTecnologia4();

                diagramaNueva1();
                diagramaNueva2();
                diagramaNueva3();
                diagramaNueva4();


                diagramaSeleccionada1();
                diagramaSeleccionada2();
                diagramaSeleccionada3();
                diagramaSeleccionada4();

                leyandaCapasCerebrales();
                leyandaHemisferios();










                 //
                 //circustancial();
                // leyandaCarreras();
                // leyandaCarreras2();
                // leyandaCarreras3();
                // leyandaCarreras4();
                // //leyandaCarreraPreferida();
                // leyandaComparativa();
                // leyandaCircustancial();
                // leyandaHemisferios();
                // leyandaCapasCerebrales();

                // diagramaProfesion1();
                // diagramaProfesion2();
                // diagramaProfesion3();
                // diagramaProfesion4();

                // diagramaTecnologia1();
                // diagramaTecnologia2();
                // diagramaTecnologia3();
                // diagramaTecnologia4();

                // diagramaNueva1();
                // diagramaNueva2();
                // diagramaNueva3();
                // diagramaNueva4();


                // diagramaSeleccionada1();
                // diagramaSeleccionada2();
                // diagramaSeleccionada3();
                // diagramaSeleccionada4();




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
                //ctx.stroke();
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
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ * 2) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE * 2) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO * 2) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM * 2) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($PT_CIRCUN_AZ * 2) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($PT_CIRCUN_VE * 2) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($PT_CIRCUN_RO * 2) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($PT_CIRCUN_AM * 2) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 200 - ptq;
                    var ptqY = 200 - ptq;
                    var ptuX = 200 - ptu;
                    var ptuY = 200 + ptu;
                    var ptaX = 200 + pta;
                    var ptaY = 200 + pta;
                    var ptdX = 200 + ptd;
                    var ptdY = 200 - ptd;

                    //circustancial
                    var ptqcX = 200 - ptqc;
                    var ptqcY = 200 - ptqc;
                    var ptucX = 200 - ptuc;
                    var ptucY = 200 + ptuc;
                    var ptacX = 200 + ptac;
                    var ptacY = 200 + ptac;
                    var ptdcX = 200 + ptdc;
                    var ptdcY = 200 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_CIRCUN_AZ ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{$PT_CIRCUN_VE ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{$PT_CIRCUN_RO ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{$PT_CIRCUN_AM ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion1()
            {
                    var ctx = document.getElementById('profesion1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion2()
            {
                    var ctx = document.getElementById('profesion2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion3()
            {
                    var ctx = document.getElementById('profesion3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ
                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion4()
            {
                    var ctx = document.getElementById('profesion4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ
                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia1()
            {
                    var ctx = document.getElementById('tecnologia1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia2()
            {
                    var ctx = document.getElementById('tecnologia2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia3()
            {
                    var ctx = document.getElementById('tecnologia3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia4()
            {
                    var ctx = document.getElementById('tecnologia4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva1()
            {
                    var ctx = document.getElementById('nueva1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva2()
            {
                    var ctx = document.getElementById('nueva2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva3()
            {
                    var ctx = document.getElementById('nueva3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva4()
            {
                    var ctx = document.getElementById('nueva4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada1()
            {
                    var ctx = document.getElementById('seleccionada1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada2()
            {
                    var ctx = document.getElementById('seleccionada2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada3()
            {
                    var ctx = document.getElementById('seleccionada3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada4()
            {
                    var ctx = document.getElementById('seleccionada4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->amarillo ) ?? 0}}, 2)/2);

                    // //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    // //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    // //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    // //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function leyandaHemisferios()
            {
                var ctx = document.getElementById('leyandahemisferios').getContext('2d');

                    ctx.fillStyle = color.warning._600
                    ctx.fillRect(50, 15, 15, 15);

                    ctx.fillStyle = color.fusion._900
                    ctx.fillRect(280, 15, 15, 15);


                    ctx.fillStyle = '#000000';
                    ctx.font = "bold 10px sans-serif";
                    ctx.fillText("H. IZQUIERDO " + @json(round(($HEM_IZQUIERO),2)) + " %",70,25);
                    ctx.fillText("H. DERECHO " + @json(round(($HEM_DERECHO),2)) + " %",300,25);

            }

            function leyandaCapasCerebrales()
            {
                    var ctx = document.getElementById('leyandacapascerebrales').getContext('2d');

                    ctx.fillStyle = color.warning._600
                    ctx.fillRect(20, 20, 15, 15);

                    ctx.fillStyle = color.fusion._900
                    ctx.fillRect(200, 20, 15, 15);

                    ctx.fillStyle = color.fusion._900
                    ctx.font = "bold 10px sans-serif";

                    // ctx.fillText("NEOCORTEX " + @json(round(($PO_NUCLEO_AZ + $PO_NUCLEO_AM),2)) + " %",40,30);
                    // ctx.fillText("LÍMBICA " + @json(round(($PO_NUCLEO_VE + $PO_NUCLEO_RO),2)) + " %",220,30);

                    ctx.fillText("NEOCORTEX " + @json($NEOCORTEX) + " %",40,30);
                    ctx.fillText("LÍMBICA " + @json($LIMBICA) + " %",220,30);
            }


/*


            function fnCod1Azul()
            {
                    //var ctx = document.getElementById('canvas').getContext('2d');

                    var canvas = document.getElementById("cod1Azul");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#1F68AF";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(247,60);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(247,60);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();

            }

            function fnCod1Verde()
            {
                    // #2198F3
                    // #009540
                    // #f4bc00
                    // #e40439


                    var canvas = document.getElementById("cod1Verde");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#0B8F3B";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(247,60);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(247,60);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod1Rojo()
            {

                    var canvas = document.getElementById("cod1Rojo");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#E12C2B";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(247,60);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(247,60);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod1Amarillo()
            {

                    var canvas = document.getElementById("cod1Amarillo");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#F5E517";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(247,60);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(247,60);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod2Azul()
            {
                    //var ctx = document.getElementById('canvas').getContext('2d');

                    var canvas = document.getElementById("cod2Azul");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#1F68AF";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(150,15);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(150,15);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod2Verde()
            {
                    //var ctx = document.getElementById('canvas').getContext('2d');

                    var canvas = document.getElementById("cod2Verde");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#0B8F3B";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(150,15);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(150,15);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod2Rojo ()
            {
                    //var ctx = document.getElementById('canvas').getContext('2d');

                    var canvas = document.getElementById("cod2Rojo");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#E12C2B";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(150,15);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(150,15);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();


            }

            function fnCod2Amarillo ()
            {
                    //var ctx = document.getElementById('canvas').getContext('2d');

                    var canvas = document.getElementById("cod2Amarillo");
                    var ctx = canvas.getContext('2d');

                    ctx.beginPath();

                    ctx.fillStyle = "#F5E517";
                    ctx.arc(150, 150, 150 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.fillStyle = "#FFFFFF";
                    ctx.arc(150, 150, 100 , 0, Math.PI, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#C4C9CE";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 70, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#000000";
                    ctx.beginPath(); // Iniciar trazo
                    ctx.arc(150, 150, 30, 0, Math.PI, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(4, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(296, 147, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(150, 4, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(45, 50, 3, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.arc(255, 50, 3, 0, Math.PI *2 , true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;

                    ctx.fillStyle = '#000000';
                    ctx.beginPath();
                    ctx.moveTo(150,15);
                    ctx.lineTo(145,150);
                    ctx.lineTo(155,150);
                    ctx.lineTo(150,15);
                    ctx.fill();
                    ctx.stroke();
                    ctx.closePath();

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

            function diagramaProfesion1()
            {
                    var ctx = document.getElementById('profesion1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion2()
            {
                    var ctx = document.getElementById('profesion2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion3()
            {
                    var ctx = document.getElementById('profesion3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ
                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaProfesion4()
            {
                    var ctx = document.getElementById('profesion4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ
                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($profesiones[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($profesiones[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($profesiones[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($profesiones[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($profesiones[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($profesiones[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($profesiones[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($profesiones[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia1()
            {
                    var ctx = document.getElementById('tecnologia1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia2()
            {
                    var ctx = document.getElementById('tecnologia2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia3()
            {
                    var ctx = document.getElementById('tecnologia3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaTecnologia4()
            {
                    var ctx = document.getElementById('tecnologia4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($tecnologias[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($tecnologias[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($tecnologias[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($tecnologias[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($tecnologias[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($tecnologias[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva1()
            {
                    var ctx = document.getElementById('nueva1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva2()
            {
                    var ctx = document.getElementById('nueva2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva3()
            {
                    var ctx = document.getElementById('nueva3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaNueva4()
            {
                    var ctx = document.getElementById('nueva4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($nuevas[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($nuevas[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($nuevas[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($nuevas[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($nuevas[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($nuevas[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($nuevas[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($nuevas[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada1()
            {
                    var ctx = document.getElementById('seleccionada1').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[0]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[0]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[0]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[0]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[0]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada2()
            {
                    var ctx = document.getElementById('seleccionada2').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[1]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[1]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[1]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[1]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[1]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada3()
            {
                    var ctx = document.getElementById('seleccionada3').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[2]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[2]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[2]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[2]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[2]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }

            function diagramaSeleccionada4()
            {
                    var ctx = document.getElementById('seleccionada4').getContext('2d');

                    roundedRect(ctx, 0, 0, 100, 100, 20,"#1F68AF");
                    roundedRect(ctx, 0, 100, 100, 100, 20,"#0B8F3B");
                    roundedRect(ctx, 100, 0, 100, 100, 20,"#F5E517");
                    roundedRect(ctx, 100, 100, 100, 100, 20,"#E12C2B");

                    ctx.globalAlpha = 1;
                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "bold 20px sans-serif";
                    ctx.fillText("Q",15,20);
                    ctx.fillText("D",170,20);
                    ctx.fillText("U",15,190);
                    ctx.fillText("A",170,190);

                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=1.5;

                    //EJEy
                    ctx.beginPath();
                    ctx.moveTo(100,0);
                    ctx.lineTo(100,200);
                    ctx.stroke();
                    ctx.closePath();
                    //EJE X
                    ctx.beginPath();
                    ctx.moveTo(0,100);
                    ctx.lineTo(200,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=0.5;

                    ctx.beginPath();
                    ctx.moveTo(0,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,0);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(0,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.beginPath();
                    ctx.moveTo(200,200);
                    ctx.lineTo(100,100);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    // set transparency value
                    ctx.globalAlpha = 0.1;
                    // Draw semi transparent circles
                    for (var i = 1; i < 4; i++)
                    {
                        ctx.beginPath();
                        ctx.arc(100, 100, 30 * i, 0, Math.PI * 2, true);
                        ctx.fill();
                    }

                    ctx.globalAlpha = 1;
                    //PT_CIRCUN_AZ

                    var ptq =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AZ) ?? 0}}, 2)/2);
                    var ptu =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_VE) ?? 0}}, 2)/2);
                    var pta =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_RO) ?? 0}}, 2)/2);
                    var ptd =  Math.sqrt(Math.pow({{ ($PT_NUCLEO_AM) ?? 0}}, 2)/2);

                    var ptqc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->azul ) ?? 0}}, 2)/2);
                    var ptuc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->verde ) ?? 0}}, 2)/2);
                    var ptac =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->rojo ) ?? 0}}, 2)/2);
                    var ptdc =  Math.sqrt(Math.pow({{ ($seleccionadas[3]->amarillo ) ?? 0}}, 2)/2);

                    //nucleo
                    var ptqX = 100 - ptq;
                    var ptqY = 100 - ptq;
                    var ptuX = 100 - ptu;
                    var ptuY = 100 + ptu;
                    var ptaX = 100 + pta;
                    var ptaY = 100 + pta;
                    var ptdX = 100 + ptd;
                    var ptdY = 100 - ptd;

                    //circustancial
                    var ptqcX = 100 - ptqc;
                    var ptqcY = 100 - ptqc;
                    var ptucX = 100 - ptuc;
                    var ptucY = 100 + ptuc;
                    var ptacX = 100 + ptac;
                    var ptacY = 100 + ptac;
                    var ptdcX = 100 + ptdc;
                    var ptdcY = 100 - ptdc;

                    //nucleo
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth=3;
                    ctx.setLineDash([]);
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

                    //circustancial
                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(ptqcX,ptqcY);
                    ctx.lineTo(ptucX,ptucY);
                    ctx.lineTo(ptacX,ptacY);
                    ctx.lineTo(ptdcX,ptdcY);
                    ctx.lineTo(ptqcX,ptqcY);

                    ctx.stroke();
                    ctx.closePath();
                    var pointSize = 4;

                    ctx.fillStyle = "#1c74ac";
                    ctx.beginPath(); // Punto Q
                    ctx.arc(ptqcX, ptqcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill();
                    ctx.closePath();

                    ctx.fillStyle = "#009540";
                    ctx.beginPath(); // Punto U
                    ctx.arc(ptucX, ptucY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#e40439";
                    ctx.beginPath(); // Punto A
                    ctx.arc(ptacX, ptacY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#f4bc00";
                    ctx.beginPath(); // Punto D
                    ctx.arc(ptdcX, ptdcY, pointSize, 0, Math.PI * 2, true);
                    ctx.fill(); // Terminar trazo
                    ctx.closePath();

                    ctx.fillStyle = "#FFFFFF";
                    ctx.font = "12px sans-serif";
                    ctx.fillText({{$PT_NUCLEO_AZ ?? 0}},ptqX -10 ,ptqY -10);
                    ctx.fillText({{$PT_NUCLEO_VE ?? 0}},ptuX -20 ,ptuY -10);
                    ctx.fillText({{$PT_NUCLEO_RO ?? 0}},ptaX +5 ,ptaY + 5);
                    ctx.fillText({{$PT_NUCLEO_AM ?? 0}},ptdX +10 ,ptdY -20);

                    ctx.fillStyle = "#000000";
                    ctx.font = "16px sans-serif";
                    ctx.fillText({{intval($seleccionadas[3]->azul) ?? 0}},ptqcX -5 ,ptqcY  - 5);
                    ctx.fillText({{intval($seleccionadas[3]->verde) ?? 0}},ptucX -30 ,ptucY +10);
                    ctx.fillText({{intval($seleccionadas[3]->rojo) ?? 0}},ptacX + 15 ,ptacY +5);
                    ctx.fillText({{intval($seleccionadas[3]->amarillo) ?? 0}},ptdcX + 20 ,ptdcY +20);

            }



            function leyandaCarreras()
            {
                var ctx = document.getElementById('leyendacarreras').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Carrera",270,20);
            }

            function leyandaCarreras2()
            {
                var ctx = document.getElementById('leyendacarreras2').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Carrera",270,20);
            }

            function leyandaCarreras3()
            {
                var ctx = document.getElementById('leyendacarreras3').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Carrera",270,20);
            }

            function leyandaCarreras4()
            {
                var ctx = document.getElementById('leyendacarreras4').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Carrera",270,20);
            }

            function leyandaCarreraPreferida()
            {
                var ctx = document.getElementById('leyendacarrerapre').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();

                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Carrera",270,20);
            }

            function leyandaCircustancial()
            {
                var ctx = document.getElementById('leyendacomportamientoc').getContext('2d');

                    ctx.strokeStyle = '#000000';
                    ctx.lineWidth=4;
                    ctx.beginPath();
                    ctx.moveTo(50,30);
                    ctx.lineTo(150,30);
                    ctx.stroke();
                    ctx.closePath();
                    //circustancial
                    ctx.lineWidth=2;
                    ctx.setLineDash([6, 3]);
                    ctx.beginPath();
                    ctx.moveTo(250,30);
                    ctx.lineTo(350,30);
                    ctx.stroke();
                    ctx.closePath();
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Núcleo",80,20);
                    ctx.font = "bold 12px sans-serif";
                    ctx.fillText("Circunstancial",260,20);
            }

            function leyandaComparativa()
            {
                var ctx = document.getElementById('leyendacomparativa').getContext('2d');


                    ctx.fillStyle = '#1F68AF';
                    ctx.fillRect(65, 14, 15, 15);
                    ctx.fillStyle = '#F5E517';
                    ctx.fillRect(85, 14, 15, 15);
                    ctx.fillStyle = '#0B8F3B';
                    ctx.fillRect(105, 14, 15, 15);
                    ctx.fillStyle = '#E12C2B';
                    ctx.fillRect(125, 14, 15, 15);


                    ctx.fillStyle = '#6D97CD';
                    ctx.fillRect(265, 14, 15, 15);
                    ctx.fillStyle = '#F4BD0E';
                    ctx.fillRect(285, 14, 15, 15);
                    ctx.fillStyle = '#A9A45C';
                    ctx.fillRect(305, 14, 15, 15);
                    ctx.fillStyle = '#EF7855';
                    ctx.fillRect(325, 14, 15, 15);


            }

            function drawNeedle(radius, radianAngle)
            {

                //var ctx = document.getElementById('flecha1').getContext('2d');

                var canvas = document.getElementById("flecha1");
                var ctx = canvas.getContext('2d');
                var cw = canvas.offsetWidth;
                var ch = canvas.offsetHeight;
                var cx = cw / 2;
                var cy = ch - (ch / 4);

                ctx.translate(cx, cy);
                ctx.rotate(radianAngle);
                ctx.beginPath();
                ctx.moveTo(0, -5);
                ctx.lineTo(radius, 0);
                ctx.lineTo(0, 5);
                ctx.fillStyle = 'rgba(0, 76, 0, 0.8)';
                ctx.fill();
                ctx.rotate(-radianAngle);
                ctx.translate(-cx, -cy);
                ctx.beginPath();
                ctx.arc(cx, cy, 7, 0, Math.PI * 2);
                ctx.fill();
            }

            var codigoChartQ3 = function()
            {
                new Chartist.Pie('#codigoChartQ3',
                {
                    series: [25,0,0,0,75]
                },
                {
                    donut: true,
                    donutWidth: 50,
                    donutSolid: true,
                    startAngle: 270,
                    total: 200,
                    showLabel: false
                });
            }

            var codigoChartU2 = function()
            {
                new Chartist.Pie('#codigoChartU2',
                {
                    series: [0,50,0,0,50]
                },
                {
                    donut: true,
                    donutWidth: 50,
                    donutSolid: true,
                    startAngle: 270,
                    total: 200,
                    showLabel: false
                });
            }

            var codigoChartU3 = function()
            {
                new Chartist.Pie('#codigoChartU3',
                {
                    series: [0,25,0,0,75]
                },
                {
                    donut: true,
                    donutWidth: 50,
                    donutSolid: true,
                    startAngle: 270,
                    total: 200,
                    showLabel: false
                });
            }

            var codigoChartA3 = function()
            {
                new Chartist.Pie('#codigoChartA3',
                {
                    series: [0,0,25,0,75]
                },
                {
                    donut: true,
                    donutWidth: 50,
                    donutSolid: true,
                    startAngle: 270,
                    total: 200,
                    showLabel: false
                });
            }

            var codigoChartD3 = function()
            {
                new Chartist.Pie('#codigoChartD3',
                {
                    series: [0,0,0,25,75]
                },
                {
                    donut: true,
                    donutWidth: 50,
                    donutSolid: true,
                    startAngle: 270,
                    total: 200,
                    showLabel: false
                });
            }
*/

</script>

@stop

