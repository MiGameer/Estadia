<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Cambio De Contraseña </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSSED.css'); ?>">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    </head>

<body>

    <div class="login-container">
        <h2>Cambiar Contraseña</h2>

        @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
            <span class="alert-danger" style="color: red;"> {{ $error }}</span>
            @endforeach
        </div>
        @endif

        @if (session('error'))
        <div class="alert-danger" role="alert" style="color: red;">
            {{ session('error') }}
        </div>
        @endif

        @if (session('notificacion'))
        <div class="alert-success" role="alert" style="color: green;">
            {{ session('notificacion') }}
        </div>
        @endif

        <form action="{{ route('update.password') }}" method="POST">
            @csrf

            <div>
                <label for="contraseña_actual"> Contraseña Actual: </label>
                <input type="password" id="contraseña_actual" name="contraseña_actual" required>
            </div>

            <div class="col-md-6">
                <label for="nuevo_password"> Nueva Contraseña: </label>
                <input type="password" id="nuevo_password" name="nuevo_password" required>
            </div>

            <div class="col-md-6">
                <label for="nuevo_password_confirmation"> Confirmar Nueva Contraseña: </label>
                <input type="password" id="nuevo_password_confirmation" name="nuevo_password_confirmation" required>
            </div>

            <button type="submit" class="botondeiniciosesion"> Cambiar Contraseña </button>
        </form>
    </div>

</body>

</html>