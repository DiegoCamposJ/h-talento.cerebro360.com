<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

    <title>Cerebro 360</title>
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
                    color: #FFFFFF;
                    text-decoration: underline;
                }

                .btn-primary {
                    text-decoration: none;
                    color: #FFFFFF;
                    background-color: #1F68AF;
                    border: solid #1F68AF;
                    border-width: 5px 20px;
                    line-height: 2;
                    font-weight: bold;
                    text-align: center;
                    cursor: pointer;
                    display: inline-block;
                    border-radius: 10px;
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
                            <td style="font-size: 16px; color: #ffffff; font-weight: 500; padding: 5px; text-align: center;
                                border-radius: 3px 3px 0 0; background: #3575db; ">
                                <h1 class="text-white">Cerebro360 - Actualización Contraseña</h1>
                            </td>
                        </tr>

                        <tr>
                            <td class="content-wrap">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td class="content-block">
                                            <br>
                                            Estimad@ {{ $details['nombre'] }}
                                            <br><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 0 20px">
                                            <span>Su usuario fue actualizado con éxito.</span><br><br>
                                            <table>
                                                <tr>
                                                    <td>Usuario</td>
                                                    <td>&nbsp;&nbsp;</td>
                                                    <td><strong>{{ $details['email'] }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Contraseña</td>
                                                    <td>&nbsp;&nbsp;</td>
                                                    <td><strong>{{ $details['password'] }}</strong></td>
                                                </tr>
                                            </table>

                                            <br><br>

                                            Acceso sistema de capacitación <b>Pfizer</b>: <br>

                                            <div style="text-align: center;">
                                                <a href="http://pfizer.cerebro360.com/" class="btn-primary">
                                                    <h4>Capacitación</h4>
                                                </a>
                                            </div>
                                            <br>

                                            Acceso sistema de evaluación aplicativo web: <br>

                                            <div style="text-align: center;">
                                                <a href="http://test.cerebro360.com/" class="btn-primary">
                                                    <h4>Acceso</h4>
                                                </a>
                                            </div>
                                            <br>

                                            Acceso sistema de evaluación aplicativo móvil: <br>
                                            <a href="https://play.google.com/store/apps/details?id=com.cerebro360.app">
                                              <img class="rounded-circle" width="90px;" height="40px" src="https://www.gstatic.com/android/market_images/web/play_prism_hlock_2x.png" border=0>
                                            </a>
                                            <br>
                                            <br>
                                            <strong><label for="">Cerebro 360</label><br></strong>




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
