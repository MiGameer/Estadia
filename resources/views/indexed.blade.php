<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Modo Administrador </title>
    <link rel="stylesheet" href="{{ asset('assets/css/BOSSED.css') }}">
    <script src="https://cdn.tiny.cloud/1/
   i9ljbw9socj86yjgsgf6gn3o76wp3830xu0drn55s1ewb7cu/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    <script>
        // Inicializa TinyMCE para ambos textareas
        tinymce.init({
            selector: '.texto_enriquecido', // Selecciona todos los textareas con la clase texto_enriquecido
            plugins: 'lists link image table code help textcolor',
            toolbar: 'undo redo | styles | bold italic | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code',
            height: 250,
            menubar: false,
        });

        // Sincroniza TinyMCE antes de enviar cualquier formulario
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                // Sincroniza el contenido de TinyMCE con los textareas
                tinymce.triggerSave();
            });
        });
    </script>
</head>

<body>

    <header class="header">
        <img src="{{ asset('assets/PRAGG.png') }}" class="logo" alt="Logo de la escuela" usemap="#logo">
        <map name="logo"> 
        <area shape="rect" coords="18, 17, 270, 350" class="logo" href="http://127.0.0.1:8000/p/cambiarpassword" alt="Cambiar Contraseña">
        </map>

        <div style="text-align: right;">
            <form action="{{route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button"> Cerrar Sesion </button>
            </form>
        </div>

    </header>

    <br>
    <nav class="nav_bar">

        <a href="http://127.0.0.1:8000/p/indexed"> Inicio </a>
        <a href="http://127.0.0.1:8000/p/calendarioed"> Calendario </a>
        <a href="http://127.0.0.1:8000/p/reglamentoed"> Reglamento Escolar </a>
        <a href="http://127.0.0.1:8000/p/condiciones_inscripcioned"> Condiciones De Inscripcion </a>
        <a href="http://127.0.0.1:8000/p/semblanzaed"> Semblanza</a>
        <a href=""> Galeria De Eventos </a>
        <a href="http://127.0.0.1:8000/p/anunciosed"> Anuncios</a>

    </nav>
    <br>
    <div class="main">
        <br>
        @if (session('success'))
        <div>
            <p style="color:green;"> {{session('success')}}</p>
        </div>
        @endif

        @if ($errors->any())
        <div>
            @foreach($errors->all() as $error)
            <p style="color:red; font-family: Arial; font-size: 25px;"> Debe De Contener Texto Para Poder Guardar </p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('guardar.indexed') }}" method="POST">
            @csrf
            <textarea name="mensajeindex" id="mensajeindex" class="texto_enriquecido" style="width: 100%; min-height: 300px">

                    {!! $contenidoindex !!}
                    
                </textarea>
            <br>
            <br>
            <button type="submit" class="botondeguardar">Guardar Cambios</button>
        </form>

        <br>
    </div>

</body>

</html>