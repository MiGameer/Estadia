<!DOCTYPE html>
<html lang="es">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Esc. Primaria Profesor Ruben Alanis Gonzalez </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSS.css'); ?>">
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
            <h1> Esc. Primaria Prof. Rubén Alanís González T.V </h1>
            <img src="/assets/PRAGG.png" class="logo" usemap="#logo">

            <map name="logo"> 
            <area shape="rect" coords="18, 17, 270, 350" class="logo" href="http://127.0.0.1:8000/login">
            </map>

        </header>

        <br>
       <nav class="nav_bar">

        <a href="http://127.0.0.1:8000/p/indexed">Inicio</a>
        <a href=""> Calendario</a>
        <a href="http://127.0.0.1:8000/p/reglamentoed"> Reglamento Escolar</a>
        <a href="http://127.0.0.1:8000/p/condiciones_inscripcioned"> Condiciones De Inscripcion</a>
        <a href=""> Semblanza</a>
        <a href=""> Galeria De Eventos</a>  
        <a href="http://127.0.0.1:8000/p/anunciosed"> Anuncios</a>
        <a href=""> Crear Administrador</a>

    </nav>
        <br>

            <div class="main">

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
                

                <form action="{{ route('guardar.anunciosed') }}" method="POST">
                    @csrf
                    <textarea name="mensajeanuncios" id="mensajeanuncios" class="texto_enriquecido" style="width: 100%; min-height: 300px">

                            {!! $contenidoanuncios !!}

                    </textarea>
                        <br>
                        <br>
                    <button type="submit" class="botondeguardar">Guardar Cambios</button>
                </form>
                <br>
            </div>
    </body>
</html>       