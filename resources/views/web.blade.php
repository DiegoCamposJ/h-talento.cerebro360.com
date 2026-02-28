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


  <!-- Meta Pixel Code -->
  <script>
    !function (f, b, e, v, n, t, s) {
      if (f.fbq) return; n = f.fbq = function () {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
      n.queue = []; t = b.createElement(e); t.async = !0;
      t.src = v; s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '301556553534212');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=301556553534212&ev=PageView&noscript=1" /></noscript>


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
      <!-- <div class="col-sm-3 float-right">
    </div> -->
      <div class="col-sm-10">
        <nav class="main-nav float-right d-none d-lg-block ">
          <ul>
            <li class="active"><a href="#intro">Inicio</a></li>
            <li class="drop-down"><a href="#about">Nosotros</a>
              <ul>
                <li><a href="#filosofia">Filosofía</a></li>
              </ul>
            </li>
            <li><a href="#team">Equipo</a></li>
            <!-- <li><a href="#services">Servicios</a></li> -->
            <li class="drop-down"><a href="#about">Productos</a>
              <ul>
                <li><a href="{{ URL::to('/herramientas') }}">Herramientas Cerebrales</a></li>
                <li><a href="https://hotmart.cerebro360.com/">Hotmart</a></li>
              </ul>
            </li>
            <li><a href="#clientes">Clientes</a></li>
            <!-- <li><a href="http://tienda.cerebro360.com/">Tienda</a></li> -->

            <li><a href="#contact">Contactenos</a></li>
            <li><a href="{{ URL::to('/login') }}">WebApp</a></li>
          </ul>
        </nav><!-- .main-nav -->
      </div>

  </header><!-- #header -->

  <a href="https://wa.me/5930983360424?text=Hola.%20Deseo%20recibir%20información%20" class="btn-flotante">
    <div class="icon"><i class="fa fa-whatsapp fa-2x"></i></div>
  </a>


  <!--==========================
    Intro Section
  ============================-->
  <section id="intro" class="clearfix">

    <div class="container">

      <div class="intro-img">
        <img src="web/img/intro-img.svg" alt="" class="img-fluid">
      </div>

      <div class="intro-info">
        <h2>Neurociencias aplicadas al ámbito corporativo y personal</h2>
        <div>
          <a href="#about" class="btn-services scrollto">Iniciemos</a>
          <a href="{{ URL::to('/master') }}" class="btn-get-started scrollto">Master Brain Mind</a>
          <a href="{{ URL::to('/vendedor') }}" class="btn-get-started scrollto">El Cromosoma del VENDEDOR</a>


          <!-- <a href="http://tienda.cerebro360.com/" class="btn-services scrollto">Inscripciones Master Brain Mind</a> -->
        </div>
      </div>

    </div>
  </section><!-- #intro -->

  <main id="main">

    <!--==========================
      About Us Section
    ============================-->
    <section id="about">
      <div class="container">

        <header class="section-header">
          <h3>Nosotros</h3>
          <p>Neurociencias aplicadas al ámbito corporativo y personal.</p>
        </header>

        <div class="row about-container">

          <div class="col-lg-6 content order-lg-1 order-2">
            <p class="text-justify">
              Cerebro360® nació el año 2009 con el objetivo de estudiar, investigar y validar metodologías y
              herramientas
              de neurociencias estadísticas aplicadas en los ámbitos corporativo, profesional y personal.
              Nuestra empresa cuenta con certificaciones internacionales y registra innumerables casos de éxito en
              la medición del funcionamiento del cerebro y su posterior desarrollo colectivo e individual.
              Actualmente nos encontramos en Ecuador, Perú, Chile y Estados Unidos en un crecimiento importante
              que se basa en los resultados que estamos logrando.
              <br><br>
              ¡Te invitamos a ser parte de la nueva era del cerebro!
            </p>
            <!-- <div class="icon-box wow fadeInUp" data-wow-delay="0.4s">
              <div class="icon"><i class="fa fa-bar-chart"></i></div>
              <h4 class="title"><a href="">Cerebro360</a></h4>
              <p class="description text-justify">En base a un proceso de alta efectividad en el que se suman evaluaciones tradicionales a nuestras innovadoras herramientas cerebrales. Cerebro360® pone al alcance de las empresas ecuatorianas, peruanas y chilenas un producto que logra validar experiencias, competencias profesionales y habilidades cerebrales en la selección del talento de su empresa. </p>
            </div> -->

          </div>

          <div class="col-lg-6 background order-lg-2 order-1 wow fadeInUp">
            <img src="web/img/about-img.svg" class="img-fluid" alt="">
          </div>
        </div>
      </div>
    </section><!-- #about -->


    <!--==========================
      About Us Section
    ============================-->
    <section id="filosofia">
      <div class="container">
        <header class="section-header">
          <h3>Nuestra Filosofía</h3>
          <p>Al igual que el cerebro humano todo comienza en un solo pensamiento de una sola persona</p>
        </header>
        <br><br>
        <div class="row about-container">

          <div class="col-lg-6 background order-lg-1 order-1 wow fadeInUp">
            <br><br><br><br>
            <img src="web/img/551.jpg" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 content order-lg-2 order-2">
            <h4>¿POR QUÉ?</h4>
            <p class="text-justify">
              Cerebro360® existe porque sabemos que las personas tienen
              dimensiones desconocidas de sí mismas, aspectos que al
              conocer, comprender, profundizar y mejorar logran cambios
              significativos individuales e influencias geométricas colectivas.
              Alcanzar el crecimiento de un ser humano es el inicio del
              crecimiento de una sociedad.
            </p>
            <br>
            <h4>¿CÓMO?</h4>
            <p class="text-justify">
              Cerebro360® logra este proceso a través de la identificación
              de las necesidades profundas del ser corporativo y personal.
              <br>
              Hemos integrado un equipo de profesionales de alto nivel que se alinean con el por qué de nuestro trabajo,
              que con su experiencia y la sinergia que se logra al sumar sus competencias, capacidades, certificaciones
              y estudios
              desarrollamos nuevas teorías y herramientas que agreguen verdadero valor a nuestros clientes y que además
              puedan
              medirse y reinventarse. Somos Soluciones Cerebrales.
            </p>
            <br>
            <h4>¿QUÉ?</h4>
            <p class="text-justify">
              Cerebro360® incentiva el inicio de un nuevo ser humano que
              sea una solución, no parte de un problema; y que ante todo
              deje de ¨pareSER¨ para comenzar a SER.
            </p>
          </div>
          <br>
        </div>
        <div class="row about-container">
          <div class="col-lg-6 background order-lg-2 order-2 wow fadeInUp">
            <br><br><br><br><br><br><br><br>
            <img src="web/img/5414738.jpg" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 content order-lg-1 order-1">
            <h3>NUESTROS VALORES </h3>
            <h4>INTEGRIDAD</h4>
            <p class="text-justify">
              Actuamos con coherencia entre lo que hacemos, decimos y pensamos.
            </p>
            <br>
            <h4>RESPETO</h4>
            <p class="text-justify">
              Tenemos aprecio y consideración con las personas con las que trabajamos. Aceptamos las diferencias
              y comprendemos las individualidades de cada ser humano y organización.
            </p>
            <br>
            <h4>COMPROMISO</h4>
            <p class="text-justify">
              Honramos nuestros acuerdos y trabajamos mancomunadamente como equipo.
            </p>
            <br>
            <h4>FE</h4>
            <p class="text-justify">
              Creemos y confiamos en Dios, en el trabajo que entregamos y los resultados que logramos.
            </p>
          </div>
          <br>
        </div>
      </div>
    </section><!-- #about -->
    <br><br>

    <!--==========================
      Team Section
    ============================-->
    <section id="team">
      <div class="container">
        <div class="section-header">
          <h3>Equipo</h3>
          <p>Somos un equipo humano que amalgama, experiencia, talento y juventud. Nuestro propósito es que personas y
            empresas logren alcanzar el suyo...</p>
        </div>
        <div class="row">
          <div class="col-sm-3">
          </div>

          <div class="col-sm-2 col-md-2 wow fadeInUp">
            <div class="member">
              <img src="img/team/dsanchez.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Daniel Sánchez Paz y Miño</h4>
                  <span>Director General</span>
                  <div class="social">
                    <a href=""><i class="fa fa-facebook"></i></a>
                    <a href=""><i class="fa fa-instagram"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-2 col-md-2 wow fadeInUp">
            <div class="member">
              <img src="img/team/jsanchez.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>José Sánchez Moncayo</h4>
                  <span>Gerente Administrarivo Financiero</span>
                  <div class="social">
                    <a href=""><i class="fa fa-facebook"></i></a>
                    <a href=""><i class="fa fa-instagram"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="col-sm-2 col-md-2 wow fadeInUp">
            <div class="member">
              <img src="img/team/dvalle.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Daniel Valle</h4>
                  <span>Gerente de Tecnología</span>
                  <div class="social">
                    <a href=""><i class="fa fa-facebook"></i></a>
                    <a href=""><i class="fa fa-instagram"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>


        </div>
        <div class="row">
          <div class="col-sm-12">
            <section id="testimonials" class="section-bg">
              <div class="container">

                <div class="row justify-content-center">
                  <div class="col-sm-12">
                    <div class="owl-carousel testimonials-carousel wow fadeInUp">

                      <div class="testimonial-item">
                        <img src="img/team/dsanchez.jpg" class="testimonial-img" alt="">
                        <h3>Daniel Sánchez Paz y Miño</h3>
                        <h4>Director General</h4>
                        <p>
                          <b>Daniel</b> es el responsable de la dirección de la empresa, su trabajo está en el
                          desarrollo de soluciones e innovación permanente de los modelos de consultoría corporativa,
                          Máster en Marketing e Ingeniero Comercial, además cuenta con un Diplomado en Neuromarketing en
                          México, una Tecnología Internacional en Teología (USA), tiene un Diplomado en Neurociencias
                          Aplicadas a los Negocios (Argentina), también tiene una Certificación Internacional en manejo
                          de Dominancias Cerebrales (Argentina), Pensamiento Sistémico en Perú, Neurofisiología del
                          cerebro adolescente y por género y es experto en Gimnasia Cerebral. Se desempeña también como
                          facilitador internacional de neurociencias aplicadas a varios ámbitos empresariales.
                        </p>
                      </div>

                      <div class="testimonial-item">
                        <img src="img/team/jsanchez.jpg" class="testimonial-img" alt="">
                        <h3>José Sánchez Moncayo</h3>
                        <h4>Gerente Administrarivo Financiero</h4>
                        <p>
                          <b>José</b> es responsable del manejo de las estrategias comerciales de la empresa, cuenta con
                          más de 30 años de experiencia en el campo corporativo privado, comprende a cabalidad los tipos
                          de pensamiento, desde el vendedor, hasta los modelos y requerimientos cerebrales de la alta
                          gerencia comercial, mismas que implican, presupuestos, plazas, clientes, seguimientos, tablas
                          de comisiones y consecución de resultados.
                        </p>
                        <p>
                          Además es Master Brain Mind 2 certificado, Coach Ontológicotitulado en USA y cuenta con un
                          Diplomado en Gerencia Comercial en el Tecnológico de Monterrey.
                        </p>
                      </div>

                      <div class="testimonial-item">
                        <img src="img/team/dvalle.jpg" class="testimonial-img" alt="">
                        <h3>Daniel Valle</h3>
                        <h4>Gerente de Tecnología</h4>
                        <p>
                          <b>Daniel</b>, de pensamiento sistémico, aporta en la conceptualización de soluciones
                          informáticas que implantan los procesos organizacionales mediante el aprovechamiento de
                          herramientas tecnológicas de última generación.
                        </p>
                        <p>
                          Profesional titulado en Ingeniería en Sistemas y especializado en el Desarrollo de Software;
                          cuenta con varios años de experiencia en la implementación de ERP, CRM, BPM y ORACLE
                        </p>
                      </div>





                    </div>

                  </div>
                </div>


              </div>
            </section><!-- #testimonials -->
          </div>

        </div>

      </div>
    </section><!-- #team -->

    <!--==========================
      Services Section 1 -- tmp
    ============================-->
    <!-- <section id="services" class="section-bg">
      <div class="container">

        <header class="section-header">
          <h3>Nuestros Servicios</h3>
        </header>

        <div class="row">
            <div class="col-sm-4 wow bounceInUp" data-wow-delay="0.2s" data-wow-duration="1.4s">
              <div class="box">
                <div class="row">
                  <div class="col-sm-2 text-center">
                    <div class="icon"><i class="ion-ios-world-outline" style="color: #2a1ddd;"></i></div>
                  </div>
                  <div class="col-sm-10">
                    <h4 class="title"><a href="{{ URL::to('/corporativo') }}">Productos Corporativos</a></h4>
                      <p class="description">Consultoría, Selección de Personal, Programas y Capacitaciones IN COMPANY</p>
                  </div>
                </div>
              </div>

            </div>
            <div class="col-sm-4 wow bounceInUp" data-wow-delay="0.2s" data-wow-duration="1.4s">
              <div class="box">
                <div class="row">
                  <div class="col-sm-2 text-center">
                    <div class="icon"><i class="ion-ios-bookmarks-outline" style="color: #e9bf06;"></i></div>
                  </div>
                  <div class="col-sm-10">
                    <h4 class="title"><a href="{{ URL::to('/orientacion') }}">Orientación Vocacional</a></h4>
                    <p class="description">Guía profesional para escoger la mejor carrera, en base a herramientas cerebrales</p>
                  </div>
                </div>
              </div>

            </div>
            <div class="col-sm-4 wow bounceInUp" data-wow-delay="0.2s" data-wow-duration="1.4s">
              <div class="box">
                <div class="row">
                  <div class="col-sm-2 text-center">
                    <div class="icon"><i class="ion-ios-speedometer-outline" style="color:#41cf2e;"></i></div>
                  </div>
                  <div class="col-sm-10">
                    <h4 class="title"><a href="{{ URL::to('/herramientas') }}">Herramientas Cerebrales</a></h4>
                    <p class="description">Plataforma Online con herramientas exclusivas que miden habilidades, actitudes y pensamiento</p>
                  </div>
                </div>
              </div>

            </div>



        </div>
      </div>
    </section> -->
    <!-- #services -->
    <br><br><br>

    <!--==========================
      Clientes
    ============================-->
    <section id="clientes">
      <div class="container">

        <header class="section-header">
          <h3>Nuestros Clientes</h3>
          <p>Algunas de las empresas que han confiado en nuestro trabajo en Ecuador, Chile y Perú</p>
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <img src="web/img/arteclientes.png" class="img-fluid" alt="">
          </div>
        </div>
      </div>
    </section><!-- #about -->

    <!--==========================
      Contactanos
    ============================-->
    <section id="contact" class="section-bg">
      <div class="container">

        <header class="section-header">
          <h3>Formulario de Contacto</h3>
        </header>
        <div class="row">
          <div class="col-md-2">
          </div>
          <div class="col-md-8 mb-5">
            {{Form::open(['class' => 'form-horizontal', 'route' => 'pagina.store', 'method' => 'POST', 'files' => true])}}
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
                <label class="text-black" for="subject">Asunto</label>
                <input type="subject" name="subject" id="subject" class="form-control">
              </div>
            </div>

            <div class="row form-group">
              <div class="col-md-12">
                <label class="text-black" for="message">Mensaje</label>
                <textarea name="message" name="message" id="message" cols="30" rows="7" class="form-control"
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
      </div>
    </section><!-- #services -->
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
            <h4>Accesos</h4>
            <ul>
              <li><a href="#">Inicio</a></li>
              <li><a href="#">Nosotros</a></li>
              <li><a href="#">Servicios</a></li>

            </ul>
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
  <script src="web/lib/jquery/jquery-migrate.min.js"></script>
  <script src="web/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="web/lib/easing/easing.min.js"></script>
  <script src="web/lib/mobile-nav/mobile-nav.js"></script>
  <script src="web/lib/wow/wow.min.js"></script>
  <script src="web/lib/waypoints/waypoints.min.js"></script>
  <script src="web/lib/counterup/counterup.min.js"></script>
  <script src="web/lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="web/lib/isotope/isotope.pkgd.min.js"></script>
  <script src="web/lib/lightbox/js/lightbox.min.js"></script>

  <!-- Contact Form JavaScript File -->
  <!-- Template Main Javascript File -->
  <script src="web/js/main.js"></script>

</body>

</html>