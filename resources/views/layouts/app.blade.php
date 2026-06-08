<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HOME') | SystemaGamesISO</title>
    <meta name="description" content="@yield('meta_description', 'Descarga tus juegos favoritos de PC en formato ISO, Portable y EXE. Sin acortadores molestos, sin publicidad invasiva y con enlaces limpios.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('paginacss/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-systema.png') }}">
</head>

<body>

    @include('pagina.header')

    {{-- EL CONTENIDO VARIABLE IRÁ AQUÍ --}}
    @yield('content')

    @include('pagina.footer')

    <script>
        window.addEventListener('scroll', () => {
            const header = document.getElementById('mainHeader');
            if (header) {
                window.scrollY > 50 ? header.classList.add('header--scrolled') : header.classList.remove(
                    'header--scrolled');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', () => {
                    mainNav.classList.toggle('is-active');

                    // Efecto visual opcional en el botón (X)
                    menuToggle.classList.toggle('open');
                });
            }
        });

        function openCryptoModal(event) {
            event.preventDefault(); // Evita que la página salte por el enlace '#'
            const modal = document.getElementById('modal-crypto');
            modal.classList.add('modal-crypto--open');
        }

        function closeCryptoModal() {
            const modal = document.getElementById('modal-crypto');
            modal.classList.remove('modal-crypto--open');
        }

        // Cerrar el modal si el usuario hace clic fuera de la tarjeta
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('modal-crypto');
            if (event.target === modal) {
                closeCryptoModal();
            }
        });
    </script>

    <div id="modal-crypto" class="modal-crypto">
        <div class="modal-crypto__content">
            <button class="modal-crypto__close" onclick="closeCryptoModal()">&times;</button>

            <h3 class="modal-crypto__title">Apoyar con Criptomonedas</h3>
            <p class="modal-crypto__text">Utiliza cualquiera de nuestras direcciones oficiales para enviar tu aporte.
            </p>

            <div class="modal-crypto__list">
                <div class="modal-crypto__item">
                    <span class="modal-crypto__network">Binance Pay ID</span>
                    <code class="modal-crypto__address">574499394</code>
                </div>

                <div class="modal-crypto__item">
                    <span class="modal-crypto__network">Litecoin (LTC)</span>
                    <code class="modal-crypto__address">Lag7w8HgVjS7gQGirhqUhnMpCQFNCrWLtL</code>
                </div>
            </div>

            <p class="modal-crypto__footer">¡Muchas gracias por mantener vivo el proyecto sin anuncios!</p>
        </div>
    </div>

</body>

</html>
