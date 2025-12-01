<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Esc. Primaria Profesor Ruben Alanis Gonzalez </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSSED.css'); ?>">
    <script src="https://cdn.tiny.cloud/1/
   i9ljbw9socj86yjgsgf6gn3o76wp3830xu0drn55s1ewb7cu/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        // Inicializa TinyMCE para ambos textareas
        tinymce.init({
            selector: '.texto_enriquecido', // Selecciona todos los textareas con la clase texto_enriquecido
            plugins: 'lists link image table code help textcolor',
            toolbar: 'undo redo | styles | bold italic | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | code',
            height: 300,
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

</html>

<body>

    <header class="header">
        <img src="{{ asset('assets/PRAGG.png') }}" class="logo" alt="Logo de la escuela">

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
        <form action="{{ route('agregar.anunciosed') }}" method="POST">
            @csrf
            <br>
            <textarea name="anuncio" id="anuncio" class="texto_enriquecido" placeholder="Escribe un nuevo elemento..."></textarea>
            <br>
            <button type="submit" class="botondeguardar">Agregar elemento</button>
        </form>
        <br>
    </div>

    <div class="eliminaranuncios">
        <ul>
            @foreach($lista_anuncios as $indice => $anucio)
            <li>
                {!! $anucio !!}
                <form action="{{ route('eliminar.anunciosed', $indice) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="logout-button">Eliminar</button>

                </form>
            </li>
            @endforeach
        </ul>
    </div>
</body>

</html>