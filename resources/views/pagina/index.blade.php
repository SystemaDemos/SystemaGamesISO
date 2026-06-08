@extends('layouts.app') {{-- Esto busca el archivo en layouts/app.blade.php --}}

@section('content')
    <main class="main">
        <section class="hero">
            <h1 class="hero__title">Sin mucha publicidad<br>Sin Complicaciones</h1>
            <p class="hero__subtitle">Descarga tus juegos favoritos en un instante</p>
            <a href="{{ route('pagina.biblioteca') }}" class="hero__cta">Explorar Biblioteca</a>
            <a href="#footer" class="hero__support" onclick="scrollToFooter(event)">
                ¿Te gusta la página sin publicidad? Apóyanos
            </a>
        </section>

        <section class="section" id="">
            <h2 class="section__title">Juegos Recién Agregados</h2>
            <div class="grid">
                @foreach ($juegosRecientes as $juego)
                    <a href="{{ route('pagina.detalle', $juego) }}" style="text-decoration: none; color: inherit;">
                        <article class="card">
                            <div class="card__image"
                                style="background-image: url('{{ $juego->cover_url }}'); background-size: cover; background-position: center;">
                                @if (!$juego->cover_url)
                                    <div
                                        style="background: linear-gradient(45deg, #0f0c29, #302b63); width: 100%; height: 100%;">
                                    </div>
                                @endif
                            </div>

                            <div class="card__content">
                                <span class="card__category">{{ $juego->genres }}</span>
                                <h3 class="card__title">{{ $juego->name }}</h3>
                                <div class="card__info">
                                    <span>{{ $juego->size }}</span>
                                    <span>{{ $juego->format }}</span>
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    <script>
        function scrollToFooter(event) {
            event.preventDefault();

            const footer = document.getElementById('footer');
            if (!footer) return;

            // Posición actual del scroll y posición destino (el footer)
            const startPosition = window.scrollY;
            const targetPosition = footer.getBoundingClientRect().top + startPosition;
            const distance = targetPosition - startPosition;

            // --- CONFIGURACIÓN DE VELOCIDAD ---
            // 2000 significa 2000 milisegundos (2 segundos). 
            // Si lo quieres MÁS LENTO todavía, súbelo a 3000 o 4000.
            const duration = 2200;

            let startTime = null;

            // Función matemática de aceleración (Cubic Ease-In-Out)
            // Hace que empiece lento, acelere en el medio y frene suavemente al llegar
            function easeInOutCubic(t, b, c, d) {
                t /= d / 2;
                if (t < 1) return c / 2 * t * t * t + b;
                t -= 2;
                return c / 2 * (t * t * t + 2) + b;
            }

            function animation(currentTime) {
                if (startTime === null) startTime = currentTime;
                const timeElapsed = currentTime - startTime;

                // Calcula el siguiente punto de scroll basado en el tiempo transcurrido
                const run = easeInOutCubic(timeElapsed, startPosition, distance, duration);

                window.scrollTo(0, run);

                // Si no ha terminado el tiempo, sigue animando el siguiente fotograma
                if (timeElapsed < duration) {
                    requestAnimationFrame(animation);
                } else {
                    // Asegura quedar exactamente en el destino al finalizar
                    window.scrollTo(0, targetPosition);
                }
            }

            // Arranca la animación controlada por el navegador (60fps/120fps)
            requestAnimationFrame(animation);
        }
    </script>
@endsection
