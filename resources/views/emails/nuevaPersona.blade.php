<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

    <title>Cerebro360</title>
    <style>
     /* -------------------------------------
            GLOBAL
            A very basic CSS reset
        ------------------------------------- */
        * {
                    margin: 0;
                    padding: 0;
                    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
                    box-sizing: border-box;
                    font-size: 14px;
                }

                img {
                    max-width: 100%;
                }

                body {
                    -webkit-font-smoothing: antialiased;
                    -webkit-text-size-adjust: none;
                    width: 100% !important;
                    height: 100%;
                    line-height: 1.6;
                }

                /* Let's make sure all tables have defaults */
                table td {
                    vertical-align: top;
                }

                /* -------------------------------------
            BODY & CONTAINER
        ------------------------------------- */
                body {
                    background-color: #f6f6f6;
                }

                .body-wrap {
                    background-color: #f6f6f6;
                    width: 100%;
                }

                .container {
                    display: block !important;
                    max-width: 600px !important;
                    margin: 0 auto !important; /* makes it centered */
                    clear: both !important;
                }

                .content {
                    max-width: 600px;
                    margin: 0 auto;
                    display: block;
                    padding: 20px;
                }

                /* -------------------------------------
            HEADER, FOOTER, MAIN
        ------------------------------------- */
                .main {
                    background: #fff;
                    border: 1px solid #e9e9e9;
                    border-radius: 3px;
                }

                .content-wrap {
                    padding: 20px;
                }



                .header {
                    width: 100%;
                    margin-bottom: 20px;
                }

                .footer {
                    width: 100%;
                    clear: both;
                    color: #999;
                    padding: 20px;
                }

                    .footer a {
                        color: #999;
                    }

                    .footer p, .footer a, .footer unsubscribe, .footer td {
                        font-size: 12px;
                    }

                /* -------------------------------------
            TYPOGRAPHY
        ------------------------------------- */
                h1, h2, h3 {
                    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
                    color: #000;
                    margin: 40px 0 0;
                    line-height: 1.2;
                    font-weight: 400;
                }

                h1 {
                    font-size: 32px;
                    font-weight: 500;
                }

                h2 {
                    font-size: 24px;
                }

                h3 {
                    font-size: 18px;
                }

                h4 {
                    font-size: 14px;
                    font-weight: 600;
                }

                p, ul, ol {
                    margin-bottom: 10px;
                    font-weight: normal;
                }

                    p li, ul li, ol li {
                        margin-left: 5px;
                        list-style-position: inside;
                    }

                /* -------------------------------------
            LINKS & BUTTONS
        ------------------------------------- */
                a {
                    color: #5bc0de;
                    text-decoration: underline;
                }

                .btn-primary {
                    text-decoration: none;
                    color: #FFF;
                    background-color: #C0C0C0;
                    border: solid #C0C0C0;
                    border-width: 5px 20px;
                    line-height: 2;
                    font-weight: bold;
                    text-align: center;
                    cursor: pointer;
                    display: inline-block;
                    border-radius: 5px;
                    text-transform: capitalize;
                }

                /* -------------------------------------
            OTHER STYLES THAT MIGHT BE USEFUL
        ------------------------------------- */
                .last {
                    margin-bottom: 0;
                }

                .first {
                    margin-top: 0;
                }

                .aligncenter {
                    text-align: center;
                }

                .alignright {
                    text-align: right;
                }

                .alignleft {
                    text-align: left;
                }

                .clear {
                    clear: both;
                }

                /* -------------------------------------
            ALERTS
            Change the class depending on warning email, good email or bad email
        ------------------------------------- */
                .alert {
                    font-size: 16px;
                    color: #fff;
                    font-weight: 500;
                    padding: 20px;
                    text-align: center;
                    border-radius: 3px 3px 0 0;
                }

                    .alert a {
                        color: #fff;
                        text-decoration: none;
                        font-weight: 500;
                        font-size: 16px;
                    }

                    .alert.alert-warning {
                        background: #f8ac59;
                    }

                    .alert.alert-bad {
                        background: #ed5565;
                    }

                    .alert.alert-good {
                        background: #5bc0de;
                    }

                /* -------------------------------------
            INVOICE
            Styles for the billing table
        ------------------------------------- */


                /* -------------------------------------
            RESPONSIVE AND MOBILE FRIENDLY STYLES
        ------------------------------------- */
                @media only screen and (max-width: 640px) {
                    h1, h2, h3, h4 {
                        font-weight: 600 !important;
                        margin: 20px 0 5px !important;
                    }

                    h1 {
                        font-size: 22px !important;
                    }

                    h2 {
                        font-size: 18px !important;
                    }

                    h3 {
                        font-size: 16px !important;
                    }

                    .container {
                        width: 100% !important;
                    }

                    .content, .content-wrap {
                        padding: 10px !important;
                    }

                    .invoice {
                        width: 100% !important;
                    }
                }
    </style>
</head>
<body>
    <table class="body-wrap">
        <tr>
            <td></td>
            <td class="container" width="600">
                <div class="content">
                    <table class="main" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td>
                                <div style="text-align: center;">
                                    <img width="60%" src="https://cerebro360.com/img/logo.png">
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="content-wrap">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td class="content-block">
                                            <br>
                                            Hola@ {{ $details['nombre'] }}
                                            <br><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 0 20px" class="text-justify" >
                                            <span>Te felicitamos por haber dado este paso tan importante que te permitirá no solo autodescubrirte, sino también potenciar tus capacidades naturales, para elevar tu desarrollo personal y profesional. </span><br><br>
                                            <span> <strong>Como indicaciones generales:</strong>  </span><br><br>
                                            <span>
                                                <ul class="text-justify">
                                                    <li>Recuerda iniciar el test en un momento en el que estés tranquilo, sin prisa, sin estrés y sin interrupciones.  </li>
                                                    <li>Es importante destacar la sinceridad al momento de responder, ya que el algoritmo detecta cualquier incongruencia en las respuestas, así como responder en la perspectiva de presente, es decir, como soy en este momento y no como me gustaría ser en el futuro, o como fui en el pasado.</li>
                                                    <li>Lee bien las indicaciones del llenado del test en cada uno de los módulos.  Toma aproximadamente de 25 a 30 minutos realizarlo, sin embargo, la plataforma ofrece un tiempo máximo de 45 minutos.  Una vez pasado este tiempo, ya sea por inactividad o alguna otra interrupción, el sistema tomará a la herramienta como abandonada, la cerrará y será necesario reiniciar el proceso, generando un nuevo link.  Por tanto, te pedimos gentilmente que lo realices de una sola vez y sin pausas.  </li>
                                                    <li>También es muy importante que, si algún término te resulta desconocido, revises la guía diccionario que estará disponible en la plataforma durante el tiempo que realices el test.  Esto garantizará que tus respuestas sean las que esperas, y por ende los resultados más precisos.</li>
                                                    <li>Esto no es un examen con calificación, no existen respuestas correctas o incorrectas, no vas a aprobarlo ni reprobarlo.  Tu resultado sincero es único e irrepetible, tanto como lo eres tú.  </li>
                                                </ul>
                                            </span>
                                            <br><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 0 20px">
                                            <span> <strong>A continuación tu información de acceso:</strong> </span><br><br>
                                            <table>
                                                <tr>
                                                    <td>Usuario:&nbsp;&nbsp;</td>
                                                    <td><strong>{{ $details['email'] }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Contraseña:&nbsp;&nbsp;</td>
                                                    <td><strong>{{ $details['password'] }}</strong></td>
                                                </tr>
                                            </table>

                                            <br><br>

                                            Da clic en el siguiente botón y accederás inmediatamente al cuestionario.<br><br>

                                            <div style="text-align: center;">
                                                <a href="https://test.cerebro360.com/" class="btn-primary">
                                                    <h4>Acceso</h4>
                                                </a>
                                            </div>
                                            <br>

                                            <strong><label for="">Cerebro360</label><br></strong>

                                        </td>
                                    </tr>

                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td></td>
        </tr>
    </table>
</body>
</html>
