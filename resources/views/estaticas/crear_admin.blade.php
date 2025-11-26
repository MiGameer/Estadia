<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Crear Administrador </title>
    <link rel="stylesheet" href="{{ asset('assets/css/BOSS.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inicioedit.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mensajes.css') }}">

</head></html>
    <body>

        <header class="header">

            <h1> Esc. Primaria Prof. Rubén Alanís González T.V </h1>
            <img src="/assets/PRAGG.png" class="logo">   
            
        </header>

<br>
        <main class="contenedor">
        <div class="bienvenida" id="inicio">
            
            <!--MENSAJE DE BIENVENIDA-->
            <section class="txt">
            <h2>Crear Administrador</h2>

                <!-- Mensajes de éxito y error -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario de creación de administrador -->
                <form id="crearAdminForm" action="{{ route('crear.admin.store') }}" method="POST"> <!-- Es uno de los metodos de HTTP mas utilizados para enviar datos a un servidor con el fin de crear o actualizar un recurso -->

                    @csrf <!-- Directiva de Laravel que genera un token CSRF para protección contra ataques -->

                    <div class="form-group">
                        <label for="nombre"> Nombre: </label> 
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required> 
                        <!-- Se utiliza en los formularios HTML para crear campos de entrada de datos, como texto, contraseñas, checkboxes, radios, archivos, etc-->
                        <!-- Mantiene el valor anterior si hubo error -->

                        <!-- Bloque para mostrar error -->
                        @error('nombre') <!-- Si existe error para el campo 'nombre' -->
                            <span class="error">{{ $message }}</span>  <!-- Muestra el mensaje de error -->
                        @enderror  <!-- Fin del bloque error -->
                        
                    </div>

                    <div class="form-group">
                        <label for="cargo">Cargo:</label>
                        <input type="text" id="cargo" name="cargo" value="{{ old('cargo') }}" required>

                        @error('cargo')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    
                    </div>

                    <div class="form-group">

                        <label for="email">Correo Electrónico:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" required>

                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">
            
                        <label for="password_confirmation">Confirmar Contraseña:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>

                    </div>

                    <button type="submit">Crear Admin</button>
                </form>
                            </section>
         </div>
</main>

    </body>
</html>                