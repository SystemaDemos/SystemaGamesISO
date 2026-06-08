@extends('layouts.app')

@section('title', 'Descargar ' . $juego->name . ' para PC - SystemaGamesISO')

@section('content')
    {{-- Estilos específicos que solo usa esta página --}}
    <style>
        .detail-hero {
            padding-top: 120px;
            background: linear-gradient(to bottom, rgba(5, 5, 5, 0.8), var(--color-bg)),
                url('{{ $juego->cover_url }}');
            background-size: cover;
            background-position: center;
            min-height: 50vh;
            display: flex;
            align-items: flex-end;
            padding-bottom: 3rem;
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1.8fr 1.2fr;
            gap: 3rem;
            margin-top: 3rem;
        }

        .specs-table {
            width: 100%;
            background: var(--color-surface);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .spec-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .spec-label {
            color: var(--color-secondary);
            font-weight: 600;
        }

        .screenshot-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .screenshot-img {
            width: 100%;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition-smooth);
        }

        .screenshot-img:hover {
            transform: scale(1.02);
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Nuevos estilos para enlaces */
        #download-section {
            display: none;
            /* Se activa con JS */
            margin-top: 4rem;
            padding: 3rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .download-card {
            background: var(--color-surface);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .server-group {
            margin-bottom: 2rem;
        }

        .server-title {
            color: var(--color-secondary);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .server-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
        }

        .links-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .download-link {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: inline-flex;
            align-items: center;
        }

        .download-link:hover {
            background: var(--color-secondary);
            color: #000;
            transform: translateY(-3px);
        }
    </style>

    <main class="main">
        <section class="detail-hero">
            <div class="container-custom" style="width: 100%;">
                <span class="card__category">{{ $juego->genres }}</span>
                <h1 class="hero__title" style="text-align: left; margin-bottom: 1rem;">{{ $juego->name }}</h1>
                <div style="display: flex; gap: 20px; color: var(--color-text-dim); flex-wrap: wrap;">
                    <span><strong>Tamaño:</strong> {{ $juego->size }}</span>
                    <span><strong>Formato:</strong> {{ $juego->format }}</span>
                    <span><strong>Género:</strong> {{ $juego->genres }}</span>
                    <span><strong>Idiomas:</strong> {{ $juego->languages }}</span>
                    <span><strong>Requisitos:</strong> {{ $juego->tier }}</span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container-custom">
                <div class="info-grid">
                    <div>
                        @if ($juego->trailer_url)
                            <h2 style="color: var(--color-secondary); margin-bottom: 1rem;">Tráiler Oficial</h2>
                            <div class="video-container"
                                style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.1);">
                                <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
                                    src="https://www.youtube.com/embed/{{ Str::afterLast($juego->trailer_url, '=') }}"
                                    title="YouTube video player" allowfullscreen>
                                </iframe>
                            </div>
                        @endif

                        <h2 style="color: var(--color-secondary); margin-bottom: 1rem;">Descripción</h2>
                        <p style="color: var(--color-text-dim); line-height: 1.8; margin-bottom: 2rem;">
                            {{ $juego->description ?? 'No hay descripción disponible para este juego.' }}
                        </p>

                        <h2 style="color: var(--color-secondary); margin-top: 3rem; margin-bottom: 1rem;">Capturas</h2>
                        <div class="screenshot-gallery">
                            @php $screenshots = is_string($juego->screenshots) ? json_decode($juego->screenshots) : $juego->screenshots; @endphp

                            @if (is_array($screenshots) && count($screenshots) > 0)
                                @foreach ($screenshots as $img)
                                    <img src="{{ $img }}" class="screenshot-img">
                                @endforeach
                            @else
                                <p style="color: var(--color-text-dim);">No hay capturas disponibles.</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h2 style="color: var(--color-secondary); margin-bottom: 1rem; font-size: 1.3rem;">Requisitos
                            Mínimos</h2>
                        <div class="specs-table" style="margin-bottom: 2rem;">
                            <div class="spec-row"><span class="spec-label">SO:</span> <span>{{ $juego->min_os }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">CPU:</span> <span>{{ $juego->min_cpu }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">RAM:</span> <span>{{ $juego->min_ram }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">GPU:</span> <span>{{ $juego->min_gpu }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">Disco:</span>
                                <span>{{ $juego->min_storage }}</span>
                            </div>
                        </div>

                        <h2 style="color: var(--color-secondary); margin-bottom: 1rem; font-size: 1.3rem;">Requisitos
                            Recomendados</h2>
                        <div class="specs-table">
                            <div class="spec-row"><span class="spec-label">SO:</span> <span>{{ $juego->rec_os }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">CPU:</span> <span>{{ $juego->rec_cpu }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">RAM:</span> <span>{{ $juego->rec_ram }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">GPU:</span> <span>{{ $juego->rec_gpu }}</span>
                            </div>
                            <div class="spec-row"><span class="spec-label">Disco:</span>
                                <span>{{ $juego->rec_storage }}</span>
                            </div>
                        </div>

                        <div style="margin-top: 3rem; position: sticky; top: 100px;">
                            <a href="#download-section" id="btn-download-trigger" class="hero__cta"
                                style="display: block; text-align: center; text-decoration: none; font-size: 1.1rem;">
                                Descargar {{ $juego->name }}
                            </a>
                            <p
                                style="text-align: center; font-size: 0.8rem; color: var(--color-text-dim); margin-top: 10px;">
                                Desplegará los enlaces para descargar
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de enlaces desplegable -->
        <section id="download-section" class="section">
            <div class="container-custom">
                <div class="download-card">
                    <h2 style="margin-bottom: 2rem; text-align: center;">Enlaces de Descarga</h2>

                    @php
                        // Agrupamos los enlaces por servidor para que se vea organizado
                        $enlacesAgrupados = $juego->enlaces->groupBy('servidor');
                    @endphp

                    @if ($enlacesAgrupados->count() > 0)
                        @foreach ($enlacesAgrupados as $servidor => $enlaces)
                            <div class="server-group">
                                <h3 class="server-title">{{ strtoupper($servidor) }}</h3>
                                <div class="links-container">
                                    @foreach ($enlaces as $index => $enlace)
                                        <a href="{{ $enlace->url }}" target="_blank" rel="nofollow noopener"
                                            class="download-link">
                                            Parte {{ $index + 1 }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p style="text-align: center; color: var(--color-text-dim);">
                            Próximamente se añadirán enlaces para este juego.
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const btnDownload = document.getElementById('btn-download-trigger');
                const downloadSection = document.getElementById('download-section');

                if (btnDownload && downloadSection) {
                    btnDownload.addEventListener('click', function(e) {
                        e.preventDefault(); // Evita el salto brusco

                        // Hacemos visible la sección
                        downloadSection.style.display = 'block';

                        // Scroll suave hacia la sección
                        downloadSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                        // Actualizar la URL sin recargar para SEO
                        history.pushState(null, null, '#download');
                    });
                }
            });
        </script>
    </main>
@endsection
