<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Calendario </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSS.css'); ?>">
    
</head>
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

    <a href="http://127.0.0.1:8000/anuncios"> Anucios</a>
    
    </nav>

<br>

    <main class="main">

            <br>
            <section>
                <img src="/assets/calendario.png" alt="Calendario" class="calendario"> <br>
                <br>
            </section>

            <section>

                <a href="/download/calendario_2024_2025.pdf" download="calendario_2024_2025"> <img src="/assets/descarga.png" class="down"></a>

            </section>
            
    </main>

    <footer class="footer">

        <h3> CONTACTOS </h3>
        <a href="https://www.facebook.com/ruben.alanisgonzalez.3" target="_blank"> <img src="/assets/facebook.png" alt="Facebook" class="fa"> Facebook Oficial</a> 

        <a href="tel:+8132280759 " target="_blank"> <img src="/assets/telefono.png" alt="Telefono" class="tel"> Telefono</a>

        <a href="mailto:rubenalanisgzz@hotmail.com" target="_blank"> <img src="/assets/correo.png" alt="Correo" class="correo"> Correo Electronico</a>
    </footer>
    
</body>
</html>