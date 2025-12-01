<!DOCTYPE html>
<html lang="es">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title> Esc. Primaria Profesor Ruben Alanis Gonzalez </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSS.css'); ?>">

</head></html>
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

            <a href="http://127.0.0.1:8000/index">Inicio</a>
            <a href="http://127.0.0.1:8000/ubicacion"> Ubicacion</a>
            <a href="http://127.0.0.1:8000/calendario"> Calendario</a>
            <a href="http://127.0.0.1:8000/reglamento"> Reglamento Escolar</a>
            <a href="http://127.0.0.1:8000/condiciones_inscripcion"> Condiciones De Inscripcion</a>
            <a href="http://127.0.0.1:8000/semblanza"> Semblanza</a>
            <a href="http://127.0.0.1:8000/galeria_eventos"> Galeria De Eventos</a>
            <a href="http://127.0.0.1:8000/anuncios"> Anuncios</a>

        </nav>
        <main class="anunciosmain">
            <ul class="anunciosmain ul">
            @foreach($lista_anuncios as $indice => $anucio)
                <li  clas="anunciosmain ul">
                 {!! $anucio !!}
                </li>    
                @endforeach

            </ul>
        </main>

     <footer class="footer">
    
            <h3> CONTACTOS </h3>
            <a href="https://www.facebook.com/ruben.alanisgonzalez.3" target="_blank"> <img src="/assets/facebook.png" alt="Facebook" class="fa"> Facebook Oficial</a> 

            <a href="tel:+8132280038 " target="_blank"> <img src="/assets/telefono.png" alt="Telefono" class="tel"> Telefono</a>

            <a href="mailto:rubenalanizgzz.tv@hotmail.com" target="_blank"> <img src="/assets/correo.png" alt="Correo" class="correo"> Correo Electronico</a>
           
        </footer>

    </body>
</html>       