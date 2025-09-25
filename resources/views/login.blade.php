<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Login </title>
    <link rel="stylesheet" href="{{ asset('assets/css/BOSS.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inicioedit.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mensajes.css') }}">

</head> 
</html>

    <body>

        <header class="header">

            <h1> Esc. Primaria Prof. Rubén Alanís González T.V </h1>
            <img src="/assets/PRAGG.png" class="logo">   
            
        </header>

<br>
        <nav class="nav_bar">

            <a href="http://127.0.0.1:8000/index">Inicio</a>
            <a href="http://127.0.0.1:8000/ubicacion"> Ubicacion</a>
            <a href="http://127.0.0.1:8000/calendario"> Calendario</a>
            <a href="http://127.0.0.1:8000/reglamento"> Reglamento Escolar</a>
            <a href="http://127.0.0.1:8000/condiciones_inscripcion"> Condiciones De Inscripcion</a>
            <a href="http://127.0.0.1:8000/semblanza"> Semblanza</a>
            <a href="http://127.0.0.1:8000/galeria_eventos"> Galeria De Eventos</a>
            <a href="http://127.0.0.1:8000/login"> Inicio De Sesion</a>  
  
        </nav>
 
        <main class="contenedor">
        <div class="bienvenida" id="inicio">

            <!--MENSAJE DE BIENVENIDA-->
            <section class="txt">
            <h2>Iniciar Sesión</h2>

                <!-- Mensajes de error -->
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Inicio del formulario de login -->
                <form id="loginForm" action= "{{ route('login.submit') }}" method="POST"> <!-- Es uno de los metodos de HTTP mas utilizados para enviar datos a un servidor con el fin de crear o actualizar un recurso -->
                    
                    @csrf <!-- Directiva de Laravel que genera un token CSRF para protección contra ataques -->

                    <div class="form-group">
                        <label for="email"> Correo Electrónico:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        <!-- Mantiene el valor anterior si hubo error -->

                       <!-- Bloque para mostrar errores de validación del email -->
                        @error('email')  <!-- Si existe error para el campo 'email' -->
                        <span class="error">{{ $message }} </span>  <!-- Muestra el mensaje de error -->
                        @enderror  <!-- Fin del bloque error -->

                    </div>
            
                    <!-- Grupo de campo para la contraseña -->
                    <div class="form-group">

                        <label for="password">Contraseña:</label>
                        
                        <input type="password" id="password" name="password" required>
                        <!-- Input para la contraseña -->
                         
                         <!-- Bloque para mostrar errores de validación del password -->
                            @error('password')  <!-- Si existe error para el campo 'password' -->
                            <span class="error">{{ $message }}</span>  <!-- Muestra el mensaje de error -->
                            @enderror  <!-- Fin del bloque error -->

                    </div>
                    <button type="submit"> Iniciar Sesión </button>
                </form>

            </section>
         </div>
</main>


        <footer class="footer">
    
            <h3> CONTACTOS </h3>
            <a href="https://www.facebook.com/ruben.alanisgonzalez.3" target="_blank"> <img src="/assets/facebook.png" alt="Facebook" class="fa"> Facebook Oficial</a> 

            <a href="tel:+8132280759 " target="_blank"> <img src="/assets/telefono.png" alt="Telefono" class="tel"> Telefono</a>

            <a href="mailto:rubenalanisgzz@hotmail.com" target="_blank"> <img src="/assets/correo.png" alt="Correo" class="correo"> Correo Electronico</a>
           
        </footer>

    </body>
</html>                