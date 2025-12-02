<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Galeria De Eventos </title>
    <link rel="stylesheet" href="<?php echo asset('assets/css/BOSS.css'); ?>">
</head>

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

        <a href="http://127.0.0.1:8000/anuncios"> Anucios</a>

    </nav>
    <br>

    <main>

        <div>
            @if(isset($posts) && $posts->count())
            @foreach($posts as $post)

            <section>
                <h2>{{ $post->title }}</h2>

                <picture>
                    @if(is_array($post->images))
                    @foreach($post->images as $img)

                    <img src="{{ asset('storage/' . $img) }}">

                    @endforeach
                    @endif
                </picture>

            </section>

            @endforeach
            @else
            @endif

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


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Crear el modal
        const modalHTML = `
            <div class="modal-overlay" id="imageModal">
                <div class="modal-container">
                    <span class="modal-close" id="closeModal">&times;</span>
                    <span class="modal-nav modal-prev" id="prevBtn">&#10094;</span>
                    <span class="modal-nav modal-next" id="nextBtn">&#10095;</span>
                    <img class="modal-image" id="modalImage" src="" alt="">
                    <div class="modal-caption" id="modalCaption"></div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Variables
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalCaption = document.getElementById('modalCaption');
        const closeModal = document.getElementById('closeModal');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        // Obtener todas las imágenes de la galería
        const galleryImages = Array.from(document.querySelectorAll('picture img'));
        let currentIndex = 0;
        
        // Función para abrir el modal
        function openModal(index) {
            currentIndex = index;
            const img = galleryImages[currentIndex];
            modalImage.src = img.src;
            
            // Obtener título del evento (del h2 más cercano)
            const eventTitle = img.closest('section').querySelector('h2').textContent;
            modalCaption.textContent = eventTitle;
            
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Bloquear scroll
        }
        
        // Función para cerrar el modal
        function closeModalFunc() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restaurar scroll
        }
        
        // Función para mostrar imagen anterior
        function showPrev() {
            currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
            const img = galleryImages[currentIndex];
            modalImage.src = img.src;
            
            const eventTitle = img.closest('section').querySelector('h2').textContent;
            modalCaption.textContent = eventTitle;
        }
        
        // Función para mostrar siguiente imagen
        function showNext() {
            currentIndex = (currentIndex + 1) % galleryImages.length;
            const img = galleryImages[currentIndex];
            modalImage.src = img.src;
            
            const eventTitle = img.closest('section').querySelector('h2').textContent;
            modalCaption.textContent = eventTitle;
        }
        
        // Agregar evento click a cada imagen
        galleryImages.forEach((img, index) => {
            img.addEventListener('click', (e) => {
                e.preventDefault();
                openModal(index);
            });
        });
        
        // Eventos del modal
        closeModal.addEventListener('click', closeModalFunc);
        prevBtn.addEventListener('click', showPrev);
        nextBtn.addEventListener('click', showNext);
        
        // Cerrar modal al hacer clic fuera de la imagen
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModalFunc();
            }
        });
        
        // Navegación con teclado
        document.addEventListener('keydown', (e) => {
            if (modal.style.display === 'flex') {
                if (e.key === 'Escape') closeModalFunc();
                if (e.key === 'ArrowLeft') showPrev();
                if (e.key === 'ArrowRight') showNext();
            }
        });
        
        // Cerrar modal con tecla Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModalFunc();
        });
    });
</script>