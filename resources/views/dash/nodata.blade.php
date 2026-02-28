
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Cerebro360 - Dashboard</title>
        <meta name="description" content="Cerebro360">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no, minimal-ui">
        <!-- Call App Mode on ios devices -->
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <!-- Remove Tap Highlight on Windows Phone IE -->
        <meta name="msapplication-tap-highlight" content="no">
        <link rel="icon" type="image/png" href="{{URL('img/favicon.png')}}">


        {!!Html::style('../css/vendors.bundle.css')!!}
        {!!Html::style('../css/app.bundle.css')!!}
        <!-- base css -->
        {!!Html::style('css/fa-duotone.css')!!}
        {!!Html::style('css/theme-demo.css')!!}
        {!!Html::style('css/statistics/chartjs/chartjs.css')!!}
        {!!Html::style('css/statistics/c3/c3.css')!!}
        {!!Html::style('css/statistics/chartist/chartist.css')!!}
        {!!Html::style('css/datagrid/datatables/datatables.bundle.css')!!}
        {!!Html::style('css/formplugins/bootstrap-datepicker/bootstrap-datepicker.css')!!}



    </head>
    <!-- BEGIN Body -->

    <body class="mod-bg-1 mod-nav-link ">
        <!-- DOC: script to save and load page settings -->
        <script>

            'use strict';

            var classHolder = document.getElementsByTagName("BODY")[0],
                /**
                 * Load from localstorage
                 **/
                themeSettings = (localStorage.getItem('themeSettings')) ? JSON.parse(localStorage.getItem('themeSettings')) :
                {},
                themeURL = themeSettings.themeURL || '',
                themeOptions = themeSettings.themeOptions || '';
            /**
             * Load theme options
             **/
            if (themeSettings.themeOptions)
            {
                classHolder.className = themeSettings.themeOptions;
                console.log("%c✔ Theme settings loaded", "color: #148f32");
            }
            else
            {
                console.log("%c✔ Heads up! Theme settings is empty or does not exist, loading default settings...", "color: #ed1c24");
            }
            if (themeSettings.themeURL && !document.getElementById('mytheme'))
            {
                var cssfile = document.createElement('link');
                cssfile.id = 'mytheme';
                cssfile.rel = 'stylesheet';
                cssfile.href = themeURL;
                document.getElementsByTagName('head')[0].appendChild(cssfile);

            }
            else if (themeSettings.themeURL && document.getElementById('mytheme'))
            {
                document.getElementById('mytheme').href = themeSettings.themeURL;
            }
            /**
             * Save to localstorage
             **/
            var saveSettings = function()
            {
                themeSettings.themeOptions = String(classHolder.className).split(/[^\w-]+/).filter(function(item)
                {
                    return /^(nav|header|footer|mod|display)-/i.test(item);
                }).join(' ');
                if (document.getElementById('mytheme'))
                {
                    themeSettings.themeURL = document.getElementById('mytheme').getAttribute("href");
                };
                localStorage.setItem('themeSettings', JSON.stringify(themeSettings));
            }
            /**
             * Reset settings
             **/
            var resetSettings = function()
            {
                localStorage.setItem("themeSettings", "");
            }

        </script>
        <!-- BEGIN Page Wrapper -->
        <div class="page-wrapper">
            <div class="page-inner">
            <aside class="page-sidebar">
                    <div class="page-logo">
                        <a>
                            <i class="fad fa-brain fa-4x"></i>
                        <h1>
                            Cerebro360 - Panel de Administración
                        </h1>
                        </a>
                    </div>
                    <!-- BEGIN PRIMARY NAVIGATION -->
                    <nav id="js-primary-nav" class="primary-nav" role="navigation">
                        <div class="nav-filter">
                            <div class="position-relative">
                                <input type="text" id="nav_filter_input" placeholder="Filter menu" class="form-control" tabindex="0">
                                <a href="#" onclick="return false;" class="btn-primary btn-search-close js-waves-off" data-action="toggle" data-class="list-filter-active" data-target=".page-sidebar">
                                    <i class="fal fa-chevron-up"></i>
                                </a>
                            </div>
                        </div>



                    </nav>
                    <!-- END PRIMARY NAVIGATION -->


                </aside>
                <div class="page-content-wrapper">
                    <!-- BEGIN Page Header -->
                    <header class="page-header text-white" role="banner">
                    <div class="page-logo">
                            <a href="#" class="page-logo-link press-scale-down d-flex align-items-center position-relative" data-toggle="modal" data-target="#modal-shortcut">
                                <i class="fad fa-brain fa-4x text-white"></i>
                                <span class="page-logo-text mr-1">Cerebro360</span>
                                <span class="position-absolute text-white opacity-50 small pos-top pos-right mr-2 mt-n2"></span>
                            </a>
                        </div>
                    </header>

                    <main id="js-page-content" role="main" class="page-content">

                        <div class="container">
                            <div class="row">
                                <div class="col-sm-2">
                                </div>
                                <div class="col-sm-8">
                                    <div class="p-3 bg-primary rounded overflow-hidden position-relative text-white mb-g">
                                        <div class="">
                                        <div class="text-center">
                                            <h3 class="display-4 d-block l-h-n m-0 fw-500"  >
                                            No existen datos para el Dashboard
                                            </h3>
                                            <br>

                                        <a class='btn btn-sm btn-success waves-effect waves-themed' href="{{  url()->previous() }}">Retornar</a>
                                            </div>

                                        </div>

                                        <i class="fal fa-analytics position-absolute pos-left pos-bottom opacity-30  mb-n1 mr-n4" style="font-size: 4rem;"></i>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                </div>
                            </div>

                        </div>
                    </main>
                    <!-- this overlay is activated only when mobile menu is triggered -->
                    <div class="page-content-overlay" data-action="toggle" data-class="mobile-nav-on"></div> <!-- END Page Content -->
                    <!-- BEGIN Page Footer -->
                    <footer class="page-footer" role="contentinfo">
                        <div class="d-flex align-items-center flex-1 text-muted">
                        </div>
                        <div>
                        <span class="hidden-md-down fw-700">2023 © Dashboard by&nbsp;<a href='https://cerebro360.com/' class='text-primary fw-500' title='gotbootstrap.com' target='_blank'>cerebro360.com</a></span>
                        </div>
                    </footer>


                    <p id="js-color-profile" class="d-none">
                        <span class="color-primary-50"></span>
                        <span class="color-primary-100"></span>
                        <span class="color-primary-200"></span>
                        <span class="color-primary-300"></span>
                        <span class="color-primary-400"></span>
                        <span class="color-primary-500"></span>
                        <span class="color-primary-600"></span>
                        <span class="color-primary-700"></span>
                        <span class="color-primary-800"></span>
                        <span class="color-primary-900"></span>
                        <span class="color-info-50"></span>
                        <span class="color-info-100"></span>
                        <span class="color-info-200"></span>
                        <span class="color-info-300"></span>
                        <span class="color-info-400"></span>
                        <span class="color-info-500"></span>
                        <span class="color-info-600"></span>
                        <span class="color-info-700"></span>
                        <span class="color-info-800"></span>
                        <span class="color-info-900"></span>
                        <span class="color-danger-50"></span>
                        <span class="color-danger-100"></span>
                        <span class="color-danger-200"></span>
                        <span class="color-danger-300"></span>
                        <span class="color-danger-400"></span>
                        <span class="color-danger-500"></span>
                        <span class="color-danger-600"></span>
                        <span class="color-danger-700"></span>
                        <span class="color-danger-800"></span>
                        <span class="color-danger-900"></span>
                        <span class="color-warning-50"></span>
                        <span class="color-warning-100"></span>
                        <span class="color-warning-200"></span>
                        <span class="color-warning-300"></span>
                        <span class="color-warning-400"></span>
                        <span class="color-warning-500"></span>
                        <span class="color-warning-600"></span>
                        <span class="color-warning-700"></span>
                        <span class="color-warning-800"></span>
                        <span class="color-warning-900"></span>
                        <span class="color-success-50"></span>
                        <span class="color-success-100"></span>
                        <span class="color-success-200"></span>
                        <span class="color-success-300"></span>
                        <span class="color-success-400"></span>
                        <span class="color-success-500"></span>
                        <span class="color-success-600"></span>
                        <span class="color-success-700"></span>
                        <span class="color-success-800"></span>
                        <span class="color-success-900"></span>
                        <span class="color-fusion-50"></span>
                        <span class="color-fusion-100"></span>
                        <span class="color-fusion-200"></span>
                        <span class="color-fusion-300"></span>
                        <span class="color-fusion-400"></span>
                        <span class="color-fusion-500"></span>
                        <span class="color-fusion-600"></span>
                        <span class="color-fusion-700"></span>
                        <span class="color-fusion-800"></span>
                        <span class="color-fusion-900"></span>
                    </p>
                    <!-- END Color profile -->
                </div>
            </div>
        </div>
        <!-- END Page Wrapper -->



        <script src="{{ asset('js/vendors.bundle.js')}}"></script>
        <script src="{{ asset('js/app.bundle.js')}}"></script>

        <script src="{{ asset('js/statistics/easypiechart/easypiechart.bundle.js')}}"></script>
        <script src="{{ asset('js/statistics/chartjs/chartjs.bundle.js')}}"></script>
        <script src="{{ asset('js/statistics/chartist/chartist.js')}}"></script>
        <script src="{{ asset('js/statistics/d3/d3.js')}}"></script>
        <script src="{{ asset('js/statistics/c3/c3.js')}}"></script>
        <script src="{{ asset('js/statistics/flot/flot.bundle.js')}}"></script>



    </body>
    <!-- END Body -->
</html>
