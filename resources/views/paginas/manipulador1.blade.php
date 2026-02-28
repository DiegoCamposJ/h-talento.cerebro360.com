<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Cerebro360</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="cerebro360">


  <!-- Favicons -->
  <link rel="icon" href="img/favicon.png" type="image/png" />
  <link href="img/favicon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700"
    rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="web/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="web/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="web/lib/animate/animate.min.css" rel="stylesheet">
  <link href="web/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="web/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="web/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="web/css/style.css" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="avraassets/vendor/aos/aos.css" rel="stylesheet">
  <link href="avraassets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="avraassets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="avraassets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="avraassets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="avraassets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">



  <link href="avraassets/css/style.css" rel="stylesheet">

  {{Html::style('css/vendors.bundle.css')}}
  {{Html::style('css/app.bundle.css')}}

  <style>
    .btn-flotante {
      font-size: 16px;
      /* Cambiar el tamaño de la tipografia */
      text-transform: uppercase;
      /* Texto en mayusculas */
      font-weight: bold;
      /* Fuente en negrita o bold */
      color: #ffffff;
      /* Color del texto */
      border-radius: 50px;
      /* Borde del boton */
      letter-spacing: 1px;
      /* Espacio entre letras */
      background-color: #25D366;
      /* Color de fondo */
      padding: 18px 25px;
      /* Relleno del boton */
      position: fixed;
      bottom: 40px;
      right: 40px;
      transition: all 300ms ease 0ms;
      box-shadow: 0px 10px 15px rgba(0, 0, 0, 0.1);
      z-index: 99;
    }

    .btn-flotante:hover {
      background-color: #2c2fa5;
      /* Color de fondo al pasar el cursor */
      box-shadow: 0px 15px 20px rgba(0, 0, 0, 0.3);
      transform: translateY(-7px);
    }

    @media only screen and (max-width: 50px) {
      .btn-flotante {
        font-size: 14px;
        padding: 12px 20px;
        bottom: 20px;
        right: 20px;
      }
    }
  </style>


</head>

<body>
  <!--==========================
  Header
  ============================-->
  <header id="header" class="fixed-top">
    <div class="row">
      <div class="col-sm-1">
      </div>
      <div class="col-sm-4 text-center fixed-top">
        <img width="50%" src="img/logo.png" alt="" class="img-fluid">
      </div>
      <div class="col-sm-10">
        <nav class="main-nav float-right d-none d-lg-block ">
          <ul>
            <li><a href="{{ URL::to('/') }}">Home</a></li>
            <li><a href="https://tienda.cerebro360.com/">Comprar</a></li>

          </ul>
        </nav><!-- .main-nav -->
      </div>

  </header><!-- #header -->
  <a href="https://wa.me/5930983360424?text=Hola.%20Deseo%20recibir%20información%20" class="btn-flotante">
    <div class="icon"><i class="fa fa-whatsapp fa-2x"></i></div>
  </a>

  <main id="main">
    <br><br><br><br>
    <div class="container">
      <br>
      <header class="section-header">
        <h3>COMO RECONOCER A UN MANIPULADOR</h3>
        <p>Una experiencia que te enseñara mucho sobre la mente y el cerebro, no solo de los demás, sino tambien de la
          tuya mismas</p>
      </header>
    </div>

    <!--==========================
      BRAIN 360®
    ============================-->
    <section id="cerebro360">
      <div class="container">


        <div class="row">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center align-items-stretch">
            <div class=" align-items-stretch video-box text-center"
              style='background-image: url("avraassets/img/mensajepicture.png");' data-aos="zoom-in">
              <a class="play-btn" data-toggle="modal" data-target="#default-example-modal-center"></a>
            </div>

          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <p class="text-justify">
            <div class="row">
              <div class="col-lg-12 text-justify">
                <b>CONTENIDO: 9 MODULOS</b> <br><br>

                <li>MODULO 1: Que es la mente </li>
                <li>MODULO 2: Que es, y como funciona el cerebro humano</li>
                <li>MODULO 3: Relación Mente-Cerebro</li>
                <li>MODULO 4: Que es la manipulación</li>
                <li>MODULO 5: 4 estilos de manipulación</li>
                <li>MODULO 6: El uso de la palabra en la manipulación</li>
                <li>MODULO 7: El uso de las emociones en la manipulación</li>
                <li>MODULO 8: El uso del castigo en la manipulación</li>
                <li>MODULO 9. El uso de la libertad en la manipulación</li>
                </ul>
              </div>
            </div>
            </p>
          </div>

          <!-- Modal center -->
          <div class="modal fade" id="default-example-modal-center" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-body text-center">
                  <video width="100%" controls>
                    <source src="media/video/intromanipulador.mp4" type="video/mp4">
                  </video>
                  <button type="button" class="btn btn-warning btn-block waves-effect waves-theme"
                    data-dismiss="modal">Cerrar</button>
                </div>
              </div>
            </div>
          </div>

        </div>




      </div>
    </section><!-- #cerebro -->
    <br><br>


    <!--==========================
      WEBINAR
    ============================-->
    <section id="webinar">
      <div class="container">
        <header class="text-left">
          <h2>Información</h2>
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <div class="row">
              <div class="col-lg-6 text-center">
                <br><br><br><br>
                <img src="web/img/webinar.png" width="50%" alt="">
              </div>
              <div class="col-lg-6">
                <p class="text-justify">
                  <b>Solicita información sobre nuestro próximo webinar.</b>
                  <br><br>
                <div class="row">
                  <div class="col-md-12 mb-5">

                    {{ Form::open(array('action' => array('PaginaController@masterMind'), 'method' => 'POST')) }}
                    @include('alerts.danger')
                    @include('alerts.errors')
                    @include('alerts.success')

                    @csrf

                    <div class="row form-group">
                      <div class="col-md-12 mb-3 mb-md-0">
                        <label class="text-black" for="fname">Nombre</label>
                        <input type="text" name="fname" id="fname" class="form-control">
                      </div>
                    </div>
                    <div class="row form-group">
                      <div class="col-md-6 mb-3 mb-md-0">
                        <label class="text-black" for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control">
                      </div>
                      <div class="col-md-6">
                        <label class="text-black" for="phone">Teléfono</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                      </div>
                    </div>
                    <div class="row form-group">
                      <div class="col-md-12">
                        <label class="text-black" for="message">Mensaje</label>
                        <textarea name="message" name="message" id="message" cols="30" rows="4" class="form-control"
                          placeholder="Escriba su consulta..."></textarea>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        {{ Captcha::img('flat') }}&nbsp;{{ Form::text('captcha') }}
                      </div>
                      <div class="col-md-6">
                        <div class="text-center">
                          <button type="submit" class="btn btn-secondary pull-right">
                            {{ __('Enviar') }}
                          </button>
                        </div>
                      </div>

                    </div>
                    {{Form::close()}}
                  </div>
                </div>
              </div>
              </p>
            </div>

          </div>
        </div>
      </div>

      </div>
    </section><!-- #cerebro -->
    <br><br>
    <!--==========================
      Herramientas
    ============================-->
    <section id="quad">
      <div class="container">
        <header class="text-left">
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <div class="row">
              <div class="col-lg-6">
                <h2>LAS RESPUESTAS A TODAS ESTAS PREGUNTAS ESTÁN EN TU CEREBRO, PERO..</h2>
                <p class="text-justify">
                  PRIMERO DEBES ARRANCAR UN PROCESO QUE TE PERMITA COMPRENDERLO PARA DESPUÉS PODER ENTRENARLO Y LLEVARLO
                  A UN NIVEL SUPERIOR...
                  <br><br>
                  MASTER BRAIN MIND es una certificación en habilidades cerebrales que te permite pasar al siguiente
                  nivel cerebral. Sé un LÍDER CEREBRAL, comienza a tomar control de tus resultados y mejora tu impacto
                  con otras personas.
                </p>
              </div>
              <div class="col-lg-6 text-center">
                <img src="web/img/master2.jpg" width="70%" alt="">
              </div>
            </div>
            <br>
            <div class="row">
              <div class="col-lg-6 text-center">
                <br><br>
                <img src="web/img/strength.png" width="60%" alt="">
              </div>
              <div class="col-lg-6">
                <br>
                <b>DIRIGIDO A:</b>
                <p class="text-justify">
                <ul class="text-justify">
                  <li>Personas en general que buscan crecimiento personal y profesional </li>
                  <li>Coaches y mentores profesionales que deseen ampliar sus herramientas de trabajo </li>
                  <li>Líderes y Gerentes Generales</li>
                  <li>Líderes y Gerentes de GTH Gestión del Talento Humano o DhO Desarrollo Organizacional</li>
                  <li>Jefes y Mandos Medios</li>
                  <li>Emprendedores</li>
                  <li>Colaboradores corporativos y comerciales</li>
                </ul>
                </p>
              </div>
            </div>
            <br><br><br> <br>
            <div class="row">
              <div class="col-lg-6">
                <p class="text-justify">
                  <b>DURACIÓN DEL PROGRAMA Y TIEMPO TOTAL DE HORAS DE ENTRENAMIENTO</b> <br> <br>
                  40 HORAS ACADÉMICAS: 25 HORAS EN SESIONES EN VIVO ONLINE Y 15 HORAS DE TRABAJO OFFLINE <br>
                  <b>DIEZ MÓDULOS</b> en los que comprenderás como funciona tu cerebro y podrás:
                </p>
                <ul>
                  <li>Conocer el uso de tus hemisferios cerebrales</li>
                  <li>Conocer el uso de tus capas cerebrales</li>
                  <li>Comprender las zonas dominantes de tu cerebro</li>
                  <li>Comprender tu flujo de pensamiento ¿cómo tu cerebro construye la realidad?</li>
                  <li>Comprender la mezcla de valores y motivaciones que incentivan a tu cerebro</li>
                  <li>Comprender las neurociencias aplicadas al mundo profesional y personal</li>
                  <li>Desarrollar tus habilidades lógico - racionales - analíticas y de resolución de problemas</li>
                  <li>Desarrollar tus habilidades secuenciales - organizativas - de control y planificación</li>
                  <li>Desarrollar tus habilidades creativas - innovadoras - integradoras y simultáneas</li>
                  <li>Desarrollar tus habilidades interpersonales - empáticas - intrapersonales y sensitivas</li>
                  <li>Ser un mentor cerebral e iniciar una nueva e increíble carrera de desarrollo de otros seres
                    humanos</li>
                </ul>


              </div>
              <div class="col-lg-6 text-center">
                <br><br><br><br>
                <img src="web/img/stopwatch.png" width="70%" alt="">
              </div>
            </div>

          </div>
        </div>

      </div>
    </section><!-- #quad -->
    <br><br>

    <!--==========================
      BRAIN VAL
    ============================-->
    <section id="val">
      <div class="container">
        <header class="text-left">
          <h3>CON EL MASTER BRAIN MIND LOGRAMOS EL DESARROLLO DE 12 TIPOS DE PENSAMIENTO</h3>
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <div class="row">
              <div class="col-lg-7 text-center">
                <br><br><br><br><br><br><br><br>
                <img src="web/img/inteligencias.png" width="100%" alt="">
              </div>
              <div class="col-lg-5">
                <p class="text-justify">

                  Módulo 1: ¿Qué son las neurociencias aplicadas?, mentores, coaches y entrenadores cerebrales, teorías
                  de la mente y el cerebro, ¿qué es la epigenética aplicada? (1 HORA Y 30 MINUTOS).
                  <br><br>
                  Módulo 2: Proceso de autoconocimiento I, ¿cómo tu cerebro construye la realidad? filtros de la mente
                  (biotípo genético) (1 HORA Y 30 MINUTOS POR DÍA. EN TOTAL 3 HRS.) .
                  <br><br>
                  Módulo 3: Proceso de autoconocimiento II, ¿cómo tu cerebro construye la realidad? filtros de la mente
                  (genograma y cultura influyente) (1 HORA Y 30 MINUTOS POR DÍA. EN TOTAL 3 HRS.) .
                  <br><br>
                  Módulo 4: Proceso de autoconocimiento III, ¿cómo tu cerebro construye la realidad? filtros de la mente
                  (matriz generacional y sesgos técnico - educativos) (1 HORA Y 30 MINUTOS POR DÍA. EN TOTAL 3 HRS.) .
                  <br><br>
                  Módulo 5: Proceso de autoconocimiento IV, ¿cómo tu cerebro construye la realidad? filtros de la mente
                  (mapa de creencias y 8 armas de trabajo de reprogramación) (1 HORA Y 30 MINUTOS POR DÍA. EN TOTAL 3
                  HRS.)
                  <br><br>
                  Módulo 6: Proceso de autoconocimiento V, ¿cómo tu mente ha construido tu cerebro? , análisis de
                  neurométrica QUAD, modelos neurocognitivos constructos. (1 HORA Y 30 MINUTOS POR DÍA. EN TOTAL 3 HRS.)
                  <br><br>
                  Módulo 7: Proceso de autoconocimiento VI, ¿cómo está construido tu mapa de valores y su relación con
                  la herramienta de cuadrancias?, análisis de neurométrica VAL, modelos neurocognitivos constructos. (1
                  HORA Y 30 MINUTOS)
                  <br><br>
                  Módulo 8: Desarrollo de habilidades interpersonales - lógicas, economía de las emociones (1 HORA Y 30
                  MINUTOS POR DÍA. EN TOTAL 3 HRS.) .
                  <br><br>
                  Módulo 9: Desarrollo de habilidades secuenciales y de estrategia creativa, disrupción cerebral (1 HORA
                  Y 30 MINUTOS POR DÍA. EN TOTAL 3 HRS.) .
                  <br><br>
                  Módulo 10: Alineación de 4 cuadrancias (1 HORA Y 30 MINUTOS).


                </p>
              </div>

            </div>
          </div>
        </div>
        <br><br>



      </div>
    </section><!-- #val -->
    <br><br>

    <!--==========================
      BRAIN 4LIFE®
    ============================-->
    <section id="brain4life">
      <div class="container">
        <header class="text-left">
          <h3>LA CERTIFICACIÓN INCLUYE:</h3>
          <p>DOBLE CERTIFICACIÓN</p>
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <div class="row">
              <div class="col-lg-6 text-center">
                <img src="web/img/escudo.png" width="50%" alt=""><br><br>
                <img src="web/img/UDLH.png" width="80%" alt="">
              </div>
              <div class="col-lg-6">
                <p class="text-justify">
                <ul>
                  <li>Certificado por la Escuela de Neurociencias y Negocios®.</li>
                  <li>Certificado avalado académicamente por la Universidad de Los Hemisferios.</li>
                  <li>Materiales audiovisuales y lecturas de trabajo para todos los módulos.</li>
                  <li>Evaluación personal cerebral. (QUAD y VAL da click aquí para conocer más acerca de estas
                    herramientas y lo que miden)</li>
                  <li>Página web con acceso a zona de alumnos para descargar contenido adicional y acceso a grabaciones
                    de todas las sesiones.</li>
                  <li>Mentorías personalizadas con Mentores Certificados •Generación de modelo de emprendimiento para
                    Mentorías presenciales y Orientaciones Vocaciones Cerebrales.</li>
                  <li>Ampliación de tus círculos de influencia personal y profesional.</li>
                </ul>
                </p>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section><!-- #cerebro -->
    <br><br><br><br>

    <!--==========================
      BRAIN 4 ELEMENTS®
    ============================-->
    <section id="brain4elements">
      <div class="container">
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <div class="row">
              <div class="col-lg-6">
                <h3><b>MODALIDAD DEL PROGRAMA</b></h3>
                <br>
                <p class="text-justify">
                  Sesiones ONLINE EN VIVO, a través de nuestra plataforma virtual. <br><br>
                  Fecha de inicio: <b>16 de diciembre de 2021</b> <br><br>
                  Horario: 19:00 a 20:30 <br><br>
                </p>
              </div>
              <div class="col-lg-6">
                <h3> <b>PLANES DE PAGO</b> </h3>
                <p class="text-justify">
                  <b>PRECIO NORMAL MODALIDAD PRESENCIAL: $1,150 + IVA</b> <br><br>


                  PAGO DESDE EL 19 DE NOVIEMBRE HASTA EL 16 DE DICIEMBRE DE 2021 <br><br>

                  <b>(PREVIA CONFIRMACIÓN DE CUPOS)</b> <br> <br>

                  $620 + IVA (descuento por pago contado, cheque o transferencia) <br><br>

                  $670 + IVA (pago normal tarjeta de crédito diferido a 3 y 6 meses sin intereses 9 y 12 meses con
                  intereses ) <br><br>

                  <b>5% DESCUENTO PARA 2 O MÁS PERSONAS QUE SE INSCRIBAN JUNTAS</b> <br><br>

                  TAMBIÉN PREGUNTA POR NUESTRO <b>*PLAN DE REFERIDOS*</b> <br><br>

                  Para tu mayor facilidad en planes diferidos contamos con <b>todas las tarjetas de crédito emitidas por
                    Banco Pichincha, Pacificard, Banco de Guayaquil, Diners y Discovery.</b>
                </p>
                <div class="text-center">
                  <a href="https://tienda.cerebro360.com" class="btn btn-warning"><b>Comprar Ahora</b></a>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>



      </div>
    </section><!-- #cerebro -->
    <br><br>


  </main>

  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-info">
            <h4>Cerebro360®</h4>
            <p class="text-justify">Cerebro360® existe porque sabemos que las personas tienen
              dimensiones desconocidas de sí mismas, aspectos que al
              conocer, comprender, profundizar y mejorar logran cambios
              significativos individuales e influencias geométricas colectivas.
              Alcanzar el crecimiento de un ser humano es el inicio del
              crecimiento de una sociedad.</p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
          </div>

          <div class="col-lg-6 col-md-6 footer-contact">
            <h4>Contacto</h4>
            <p>
              Cerebro360®, AV. SAN FRANCISCO No 42-131 y MARIANO ECHEVERRÍA<br>
              Edificio Brasil III. Depto. 6B<br>
              ECUADOR - PERÚ - CHILE <br>
              <strong>telf:</strong> 593 22411869 / 593 0984128623 <br>
              <strong>Email:</strong> brenda.ortega@cerebro360.com<br>
            </p>

            <div class="social-links">
              <a href="https://twitter.com/brainsolutec" class="twitter"><i class="fa fa-twitter"></i></a>
              <a href="https://www.facebook.com/NEUROCIENCIASEMPRESARIALES/" class="facebook"><i
                  class="fa fa-facebook"></i></a>
              <a href="#" class="whatsapp"><i class="fa fa-whatsapp"></i></a>
              <!-- <a href="https://www.linkedin.com/in/brain-solutions-ecuador-49a72047/?authType=NAME_SEARCH&amp;authToken=766D&amp;locale=es_ES&amp;trk=tyah&amp;trkInfo=clickedVertical%3Amynetwork%2CclickedEntityId%3A166013110%2CauthType%3ANAME_SEARCH%2Cidx%3A1-1-1%2CtarId%3A1473435419623%2Ctas%3Abrai" class="linkedin"><i class="fa fa-linkedin"></i></a> -->
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>Cerebro360</strong>. Todos los Derechos Reservados®
      </div>
      <div class="credits">

        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>
  </footer><!-- #footer -->
  <!-- JavaScript Libraries -->


  <script src="web/lib/jquery/jquery.min.js"></script>
  <!-- <script src="web/lib/jquery/jquery-migrate.min.js"></script> -->
  <!-- <script src="web/lib/bootstrap/js/bootstrap.bundle.min.js"></script> -->
  <script src="web/lib/easing/easing.min.js"></script>
  <script src="web/lib/mobile-nav/mobile-nav.js"></script>
  <script src="web/lib/wow/wow.min.js"></script>
  <script src="web/lib/waypoints/waypoints.min.js"></script>
  <script src="web/lib/counterup/counterup.min.js"></script>
  <script src="web/lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="web/lib/isotope/isotope.pkgd.min.js"></script>
  <!-- <script src="web/lib/lightbox/js/lightbox.min.js"></script> -->

  <script src="avraassets/vendor/aos/aos.js"></script>
  <script src="avraassets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="avraassets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="avraassets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="avraassets/vendor/php-email-form/validate.js"></script>
  <!-- <script src="avraassets/vendor/swiper/swiper-bundle.min.js"></script> -->
  <script src="avraassets/js/main.js"></script>

  <!-- Contact Form JavaScript File -->
  <!-- Template Main Javascript File -->
  <script src="web/js/main.js"></script>



  <script>

    $(document).ready(function () {
      // Open modal on page load
      //$("#myModal").modal('show');
      console.log("ready!");
      // Close modal on button click
      $("btnCerrar").click(function () {
        console.log("cerrar");
        $("#exampleModal").modal('hide');
      });
    });

  </script>


</body>

</html>