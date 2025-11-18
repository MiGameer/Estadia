<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Modo Administrador </title>
    <link rel="stylesheet" href="{{ asset('assets/css/BOSS.css') }}">
    <scrip src="https://cdn.tiny.cloud/1/
    i9ljbw9socj86yjgsgf6gn3o76wp3830xu0drn55s1ewb7cu/tinymce/6/tinymce.min.js" 
    referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: '.texto_enriquecido',
            plugins: 'lists link image table code help textcolor',
            toolbar: 'undo redo | style | bold italic | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlists | link image |code',
            height:300,
            menubar: false,
            });

            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit',function(e){
                    tinymce.triggerSave();
            });
        });
    </script>

</head>

<body>
    <header class="header">
        <h1>Modo Administrador</h1><h1>Esc. Primaria Prof. Rubén Alanís González T.V</h1>
        <img src="{{ asset('assets/PRAGG.png') }}" class="logo" alt="Logo de la escuela">   
    </header>

    <nav class="nav_bar">

        <a href="">Inicio</a>
        <a href=""> Calendario</a>
        <a href=""> Reglamento Escolar</a>
        <a href=""> Condiciones De Inscripcion</a>
        <a href=""> Semblanza</a>
        <a href=""> Galeria De Eventos</a>  
        <a href="//127.0.0.1:8000/anuncios-ed"> Anucios</a>
        <a href=""> Crear Administrador</a>

    </nav>

    <br>
<main class="main">
    <form action="{{ route('admin.content.update') }}" method="POST">
    @csrf
        <textarea name="main_content" class="texto_enriquecido" style="width: 100%; min-height: 300px;">
            Bienvenidos a la Escuela Primaria Rubén Alanís González, un lugar donde la educación y el desarrollo integral de nuestros  estudiantes son nuestra prioridad. 
                Desde nuestra fundación, nos hemos comprometido a ofrecer un entorno educativo 
                que fomente la curiosidad, la creatividad y el respeto.
                En nuestra escuela, creemos que cada niño es único y tiene un potencial infinito. Por eso, nuestro equipo de docentes 
                altamente capacitados trabaja con dedicación para proporcionar una enseñanza de calidad que se adapta a las necesidades de cada estudiante. 
                Fomentamos el aprendizaje a través de métodos innovadores, actividades lúdicas y proyectos que involucran a la comunidad.
                Valoramos la colaboración entre padres, maestros y estudiantes, ya que consideramos que el apoyo familiar es fundamental 
                para el éxito académico y emocional de nuestros alumnos. Además, promovemos valores como la solidaridad, la responsabilidad y el 
                trabajo en equipo, preparando a nuestros estudiantes no solo para el futuro académico, sino también para convertirse en ciudadanos 
                comprometidos y respetuosos.
        </textarea>
        <button type="submit" class="admin-btn save-btn">Guardar Cambios</button>
    </form>

    @if (session('success'))
    <div>

        <p style="color:green;"> {{session('success')}}</p>
    </div>
    @endif
    
    @if ($errors->any())
    <div>
            @foreach($errors->all() as $error)
            <p style="color:red;"> {{$error}}</p>
            @endforeach
    </div>
    @endif
            
    </main>

</body> 
</html>