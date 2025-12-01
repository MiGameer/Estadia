<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Calendario </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSSED.css'); ?>">

</head>

<body>

    <header class="header">
        <img src="/assets/PRAGG.png" class="logo" usemap="#logo">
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

    <main class="main">

        <form action="{{ route('guardar.imagen') }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="image" class="form-label"> Seleccionar imagen: </label>
                <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" style="text-align: center;">
                @error('image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                
            </div>
            <button type="submit" class="botondeguardarimg"> Subir imagen </button>
        </form>
        <br>
        
        <!-- Agregar el script al final del archivo -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const imageInput = document.getElementById('image');

                if (imageInput) {
                    imageInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            // Validar tipo de archivo
                            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
                            if (!allowedTypes.includes(file.type)) {
                                alert('Por favor, selecciona una imagen válida (JPEG, PNG, JPG, GIF, WEBP)');
                                this.value = '';
                                return;
                            }

                            // Validar tamaño (max 5MB)
                            const maxSize = 10 * 1024 * 1024; // 5MB en bytes
                            if (file.size > maxSize) {
                                alert('La imagen es demasiado grande. Máximo 5MB permitido.');
                                this.value = '';
                                return;
                            }

                            const reader = new FileReader();
                            reader.onload = function(e) {
                                // Crear o actualizar el preview
                                let previewContainer = document.getElementById('image-preview-container');
                                let previewImage = document.getElementById('image-preview');

                                if (!previewContainer) {
                                    previewContainer = document.createElement('div');
                                    previewContainer.id = 'image-preview-container';
                                    previewContainer.className = 'image-preview-container';
                                    previewContainer.innerHTML = '<img id="image-preview" class="preview-image" alt="Vista previa">';
                                    imageInput.parentNode.appendChild(previewContainer);
                                }

                                if (!previewImage) {
                                    previewImage = document.getElementById('image-preview');
                                }

                                previewImage.src = e.target.result;
                                previewContainer.style.display = 'block';
                            }
                            reader.readAsDataURL(file);
                        } else {
                            // Ocultar preview si no hay archivo
                            const previewContainer = document.getElementById('image-preview-container');
                            if (previewContainer) {
                                previewContainer.style.display = 'none';
                            }
                        }
                    });
                }
            });
        </script>

    </main>

</body>

</html>