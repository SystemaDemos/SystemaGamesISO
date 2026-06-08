@extends('layouts.app')

{{-- TÍTULO SEO DINÁMICO --}}
@section('title')
    @if (in_array($categoria, ['Bajos Recursos', 'Medios Recursos', 'Altos Recursos']))
        Juegos de {{ $categoria }} para PC
    @else
        Juegos de {{ $categoria }} para PC Gratis
    @endif
@endsection

{{-- META DESCRIPTION DINÁMICA --}}
@section('meta_description')
    @if (in_array($categoria, ['Bajos Recursos', 'Medios Recursos', 'Altos Recursos']))
        Descarga la mejor selección de videojuegos optimizados para computadoras de {{ strtolower($categoria) }}. Formato
        ISO directo y sin anuncios.
    @else
        Explora el catálogo completo de juegos de {{ strtolower($categoria) }} para PC en SystemaGamesISO. Descargas
        limpias, rápidas y garantizadas.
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
        <section class="hero"
            style="height: 40vh; min-height: 300px; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/banner-requisitos.jpg') }}'); background-size: cover;">
            <h1 class="hero__title">{{ $categoria }}</h1>
            <p class="hero__subtitle">Explora los mejores títulos de {{ $categoria }} disponibles.</p>
        </section>

        <section class="section">
            <div class="grid grid--biblioteca">
                @forelse ($juegos as $juego)
                    {{-- Aquí incluimos la card (podemos crear un partial para esto) --}}
                    @include('partials.card_juego', ['juego' => $juego])
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                        <h2 style="color: white;">No hay juegos disponibles en esta categoría por ahora.</h2>
                    </div>
                @endforelse
            </div>

            <div class="pagination-wrapper">
                {{ $juegos->links() }}
            </div>
        </section>
    </main>
@endsection
