<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Cerebro360</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="cerebro360">


  <!-- Favicons -->
  <link  rel="icon"   href="img/favicon.png" type="image/png" />
  <link  href="img/favicon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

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
	font-size: 16px; /* Cambiar el tamaño de la tipografia */
	text-transform: uppercase; /* Texto en mayusculas */
	font-weight: bold; /* Fuente en negrita o bold */
	color: #ffffff; /* Color del texto */
	border-radius: 50px; /* Borde del boton */
	letter-spacing: 1px; /* Espacio entre letras */
	background-color: #25D366; /* Color de fondo */
	padding: 18px 25px; /* Relleno del boton */
	position: fixed;
	bottom: 40px;
	right: 40px;
	transition: all 300ms ease 0ms;
	box-shadow: 0px 10px 15px rgba(0, 0, 0, 0.1);
	z-index: 99;
}
.btn-flotante:hover {
	background-color: #2c2fa5; /* Color de fondo al pasar el cursor */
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
            <li><a href="{{ URL::to('/') }}" >Home</a></li>
          </ul>
        </nav><!-- .main-nav -->
    </div>

  </header><!-- #header -->
  <a href="https://wa.me/5930983360424?text=Hola.%20Deseo%20recibir%20información%20" class="btn-flotante">
  <div class="icon"><i class="fa fa-whatsapp fa-2x"></i></div>
  </a>

  <main id="main">

    <br><br><br><br>
    <!--==========================
      Selecion Personal
    ============================-->
    <section id="seleccionp">
      <div class="container">
        <header class="section-header">
          <br>
          <h3>Selección de personal</h3>
          <p>La nueva forma de encontrar talento</p>
        </header>
        <div class="row about-container">
          <div class="col-lg-12 background order-lg-1 order-1 wow fadeInUp">
            <p class="text-justify">
            En base a un <b>proceso de alta efectividad</b> en el que se suman evaluaciones tradicionales a nuestras innovadoras <b>herramientas cerebrales</b>.
            Cerebro360® pone al alcance de las empresas ecuatorianas, peruanas y chilenas un producto que logra validar experiencias, competencias
            profesionales y habilidades cerebrales en la <b>selección del talento de su empresa</b>. <br><br>
            Recuerde que un proceso exitoso no solo logra sumar a mejores colaboradores, sino garantizar su curva de aprendizaje y posterior desempeño institucional.
            </p>
            <div class="row">
              <div class="col-lg-6 text-center">
                <img src="web/img/talento.png" width="50%" class="img-fluid" alt="">
              </div>
              <div class="col-lg-6">
                <p class="text-justify">
                El cambiante mercado laboral, así como las nuevas dimensiones mentales de las distintas generaciones que actualmente se encuentran en las organizaciones,
                requieren de procesos cada vez más minuciosos y asertivos.
                <br><br>
                En Cerebro360® nos especializamos en <b>Neurociencias Estadísticas</b> con un <b>enfoque empresarial</b>, lo que nos permite poner a disposición del mercado corporativo
                un proceso de selección que no solo mide ejes tradicionales de los candidatos, sino que además incorpora :
                <br>
                <ul>
                  <li>Diagramas de capacidades cerebrales <b>QUAD</b></li>
                  <li>Diagrama de valores y motivaciones <b>VAL</b></li>
                  <li>Diagrama de comportamiento y conducta <b>4 ELEMENTS</b></li>
                  <li>Diagrama de toma de decisiones, actitud, inteligencia social y proactividad  <b>BRAIN 4 LIFE</b></li>
                </ul>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- #seleccionp -->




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
              <strong>telf:</strong>  593 22411869 / 593 0984128623 <br>
              <strong>Email:</strong> brenda.ortega@cerebro360.com<br>
            </p>

            <div class="social-links">
              <a href="https://twitter.com/brainsolutec" class="twitter"><i class="fa fa-twitter"></i></a>
              <a href="https://www.facebook.com/NEUROCIENCIASEMPRESARIALES/" class="facebook"><i class="fa fa-facebook"></i></a>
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
