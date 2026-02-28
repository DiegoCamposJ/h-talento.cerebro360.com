<!doctype html>
<html lang="en">

<head>
    <title>Cerebro360 - Acceso</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Login Cerebro360">
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('login-template/fonts/icomoon/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('login-template/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('login-template/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('login-template/css/style.css') }}">

</head>

<body>

    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('login-template/images/undraw_remotely_2j6y.svg') }}" alt="Image"
                        class="img-fluid">
                </div>
                <div class="col-md-6 contents">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="mb-4">
                                <h3>Ingresar a Cerebro360</h3>
                                <p class="mb-4">Neurociencias aplicadas al ámbito corporativo y personal</p>
                            </div>

                            @include('alerts.success')

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group first">
                                    <label for="email">Usuario</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                        autofocus>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group last mb-4">
                                    <label for="password">Contraseña</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" required autocomplete="current-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="d-flex mb-5 align-items-center">
                                    <span class="ml-auto">
                                        {!! link_to_route('usuario.recupera', 'Recuperar Contraseña', [], ['class' => '']) !!}
                                    </span>
                                </div>

                                <input type="submit" value="Ingresar" class="btn btn-block btn-primary">

                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Template JS -->
    <script src="{{ asset('login-template/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('login-template/js/popper.min.js') }}"></script>
    <script src="{{ asset('login-template/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('login-template/js/main.js') }}"></script>

</body>

</html>