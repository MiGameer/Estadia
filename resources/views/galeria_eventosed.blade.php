<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/BOSSED.css') }}">
    <title> Galeria De Eventos </title>
</head>

<body>
    <div style="text-align: right;">
        <form action="{{route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button"> Cerrar Sesion </button>
        </form>
    </div>
    <br>
    <nav class="nav_bar">

        <a href="http://127.0.0.1:8000/p/indexed"> Inicio </a>
        <a href="http://127.0.0.1:8000/p/calendarioed"> Calendario </a>
        <a href="http://127.0.0.1:8000/p/reglamentoed"> Reglamento Escolar </a>
        <a href="http://127.0.0.1:8000/p/condiciones_inscripcioned"> Condiciones De Inscripcion </a>
        <a href="http://127.0.0.1:8000/p/semblanzaed"> Semblanza</a>
        <a href="http://127.0.0.1:8000/p/galeria_eventosed"> Galeria De Eventos </a>
        <a href="http://127.0.0.1:8000/p/anunciosed"> Anuncios</a>
        <a href="http://127.0.0.1:8000/p/cambiarpassword"> Cambiar Contraseña </a>

    </nav>

    <form action="{{ route('guardar.galeriaEventosEd') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <br>
        <div class="form-groupIMG">
            <label for="title"> Título del Evento: </label>
            <input type="text" name="title" id="title" required>

            <label for="images"> Subir Imágenes: </label>
            <input type="file" name="images[]" id="images" multiple accept="image/*">

            <div id="image-preview" class="image-preview" aria-live="polite"></div>

            <button type="submit" class="botondeguardarimg"> Guardar Evento </button>
        </div>
    </form>

    <hr>

    <h3> Evento Subidos </h3>
    @if(isset($posts) && $posts->count())
    @foreach($posts as $post)

    <div class="post">

        <h4>{{ $post->title }}</h4>

        <div class="post-images">
            @if(is_array($post->images))
            @foreach($post->images as $img)
            <img src="{{ asset('storage/' . $img) }}">
            @endforeach
            @endif
        </div>

        <form action="{{ route('eliminar.galeria_eventosed', $post->id) }}" method="POST" style="display:inline-block; margin-top:6px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="logout-button"> Eliminar Evento </button>
        </form>
    </div>
    <hr>

    @endforeach
    @else
    <p>No hay posts todavía.</p>
    @endif
    </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('images');
            const preview = document.getElementById('image-preview');

            if (!input) return;

            function updatePreview() {
                preview.innerHTML = '';

                const files = Array.from(input.files || []);

                files.forEach((file, index) => {
                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'preview-item';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = file.name;

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.textContent = 'Eliminar';
                        btn.addEventListener('click', function() {
                            const currentFiles = Array.from(input.files || []);
                            currentFiles.splice(index, 1);
                            const dt = new DataTransfer();
                            currentFiles.forEach(f => dt.items.add(f));
                            input.files = dt.files;
                            updatePreview();
                        });

                        wrapper.appendChild(img);
                        wrapper.appendChild(btn);
                        preview.appendChild(wrapper);
                    };

                    reader.readAsDataURL(file);
                });
            }

            input.addEventListener('change', updatePreview);
        });
    </script>
</body>

</html>