<!DOCTYPE html>
<html lang="es">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Login </title>
  
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">

</head> 
</html>

<body>
    
    <div class="login-container">
        <h2>Inicio de Sesión</h2>

        <!-- Formulario, es necesario conectarse por el metodo post y acceder a login -->
        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf
            <!-- es necesario que los nombres coincidan con las credenciales que se espera recibir dentro de la logica del controlador -->
            <label for="email">Email</label>
            <input type="text" id="email" name="email" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            
            <br>
            <br>
            <!-- el boton debe de ser de tipo submit para enviar el formulario -->
            <button type="submit" class="botondeiniciosesion">Iniciar Sesión</button>
        </form>

            @if ($errors->any())
            <div>
                @foreach ($errors->all() as $error)
                <p style="color: red;"> {{ $error }}</p>
                @endforeach
            </div>
            @endif
            
        <br>
    </div>
    </body>
</html>                