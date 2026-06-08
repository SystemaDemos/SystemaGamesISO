@extends('layouts.app')

{{-- TÍTULO SEO DINÁMICO PARA EL INVENTARIO --}}
@section('title',
    request('search')
    ? 'Resultados para "' . request('search') . '"'
    : 'Biblioteca Completa de Juegos PC
    ISO')

    {{-- META DESCRIPTION DINÁMICA PARA EL INVENTARIO --}}
@section('meta_description')
    @if (request('search'))
        Resultados de búsqueda para "{{ request('search') }}" en SystemaGamesISO. Encuentra y descarga tu juego rápidamente.
    @else
        Explora nuestra biblioteca completa de videojuegos para PC en formato ISO, Portable y EXE. Catálogo limpio,
        organizado y sin anuncios molestos.
    @endif
@endsection

@section('content')
    <style>
        /* Ajustes específicos para la Biblioteca Completa */
        .main--biblioteca {
            padding-top: 100px;
            /* Evita que el header tape el título */
        }

        .grid--biblioteca {
            display: grid;
            /* Forzamos 5 columnas en pantallas grandes */
            grid-template-columns: repeat(5, 1fr);
            gap: 1.5rem;
        }

        /* Paginación personalizada */
        .pagination-wrapper {
            margin-top: 4rem;
            display: flex;
            justify-content: center;
        }

        /* Estilos para los links de Laravel (compatibles con tu diseño) */
        .pagination-wrapper nav svg {
            width: 20px;
        }

        .pagination-wrapper .relative {
            background: var(--color-surface);
            color: var(--color-text);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Añade esto dentro de tu etiqueta <style> en inventario_pagina.blade.php */
        .pagination-wrapper .pagination {
            display: flex;
            gap: 10px;
            list-style: none;
            padding: 0;
        }

        .pagination-wrapper .page-item .page-link {
            background: var(--color-surface);
            color: var(--color-text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 8px;
            transition: var(--transition-smooth);
        }

        .pagination-wrapper .page-item.active .page-link {
            background: var(--gradient-main);
            border: none;
        }

        .pagination-wrapper .page-item .page-link:hover {
            background: var(--color-primary);
            color: white;
        }

        /* Estilo para los puntos suspensivos */
        .pagination-wrapper .disabled span,
        .pagination-wrapper .dots {
            color: var(--color-text-dim);
            padding: 8px 12px;
        }

        /* Quitar el subrayado de los números */
        .pagination-wrapper a {
            text-decoration: none !important;
        }

        /* Centrar el contenido de los botones */
        .pagination-wrapper .page-item {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* === ESTILOS PARA LA SECCIÓN DE SUGERENCIAS === */
        .suggest-section {
            text-align: center;
            margin: 5rem auto 2rem auto;
            padding: 3rem 2rem;
            background: rgba(255, 255, 255, 0.01);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            max-width: 1200px;
        }

        .suggest-section h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--color-text);
            margin-bottom: 1.5rem;
        }

        /* Reutilización del botón estilizado con tus variables */
        .suggest-section .hero__cta {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: var(--gradient-main);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition-smooth);
            box-shadow: 0 10px 20px rgba(124, 77, 255, 0.3);
        }

        .suggest-section .hero__cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(124, 77, 255, 0.5);
        }

        /* Responsive: En tablets bajar a 3 y en móviles a 1 */
        @media (max-width: 1200px) {
            .grid--biblioteca {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid--biblioteca {
                grid-template-columns: 1fr;
                padding: 0 10px;
            }
        }
    </style>

    <main class="main main--biblioteca">
        <section class="hero" style="height: 40vh; min-height: 300px;">
            <h1 class="hero__title">
                @if (request('search'))
                    Resultados para: "{{ request('search') }}"
                @else
                    Biblioteca Completa
                @endif
            </h1>
            <p class="hero__subtitle">
                @if (request('search'))
                    Se encontraron {{ $todosLosJuegos->total() }} juegos coincidentes.
                @else
                    Todos los géneros y requisitos en una sola página.
                @endif
            </p>
        </section>

        <section class="section">
            @if ($todosLosJuegos->isEmpty())
                <div style="text-align: center; padding: 3rem; color: var(--color-text-dim);">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🔍</div>
                    <h2>No encontramos juegos que coincidan con tu búsqueda</h2>
                    <p style="margin-top: 1rem;">Intenta con otras palabras clave o explora las categorías.</p>
                    <a href="{{ route('pagina.biblioteca') }}" class="hero__cta"
                        style="display: inline-block; margin-top: 2rem;">Ver todo el catálogo</a>
                </div>
            @else
                <div class="grid grid--biblioteca">
                    @foreach ($todosLosJuegos as $juego)
                        @include('partials.card_juego', ['juego' => $juego])
                    @endforeach
                </div>
            @endif

            <div class="pagination-wrapper">
                {{ $todosLosJuegos->links() }}
            </div>

            {{-- SECCIÓN DE SUGERENCIAS AL WHATSAPP (JUSTO ABAJO DE LA PAGINACIÓN) --}}
            <section class="suggest-section">
                <h3>¿Quieres sugerir un juego para el catálogo? ¡Adelante!</h3>
                <a href="{{ route('sugerir.formulario') }}" class="hero__cta">Sugerir un videojuego</a>
            </section>
        </section>
    </main>
@endsection
