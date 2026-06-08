@extends('layouts.admin')

@section('title', 'Panel de Control')

@section('content')
    <h1 class="main__title">Panel de Control</h1>

    <section class="stats">
        <div class="card card--stat">
            <span class="card__label">Visualizaciones Totales</span>
            <div class="card__value">45,820</div>
            <span class="card__trend card__trend--up">↑ 14.2% esta semana</span>
        </div>
        <div class="card card--stat">
            <span class="card__label">Juegos en Biblioteca</span>
            <div class="card__value">{{ $totalJuegos ?? '142' }}</div>
            <span class="card__trend card__trend--up">Biblioteca sincronizada</span>
        </div>
        <div class="card card--stat">
            <span class="card__label">Clics en Descarga</span>
            <div class="card__value">8,912</div>
            <span class="card__trend card__trend--up">↑ 5.4% tráfico activo</span>
        </div>
        <div class="card card--stat">
            <span class="card__label">Estado del Sistema</span>
            <div class="card__value"
                style="color: {{ $sistemaEstado === 'Óptimo' ? '#10b981' : '#f43f5e' }}; font-size: 1.75rem; margin-top: 0.75rem;">
                {{ $sistemaEstado }}
            </div>
            <span class="card__trend {{ $sistemaEstado === 'Óptimo' ? 'card__trend--up' : 'card__trend--down' }}">
                {{ $sistemaDetalle }}
            </span>
        </div>
    </section>

    <div class="dashboard-grid">

        <div class="card">
            <span class="card--stat">
                <span class="card__label" style="font-weight: 700; color: var(--color-primary-dark);">Mantenimiento del
                    Sistema</span>
            </span>

            <ul class="dashboard-list">
                <li class="dashboard-item">
                    <div class="dashboard-item__info">
                        <span style="font-size: 1.5rem;">🗄️</span>
                        <div>
                            <span class="dashboard-item__title">Base de Datos</span>
                            <span class="dashboard-item__desc">Copia física de seguridad de SQLite</span>
                        </div>
                    </div>
                    <form action="{{ route('juegos.respaldar') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-action-sm">Respaldar</button>
                    </form>
                </li>

                <li class="dashboard-item">
                    <div class="dashboard-item__info">
                        <span style="font-size: 1.5rem;">⚡</span>
                        <div>
                            <span class="dashboard-item__title">Optimizar Caché</span>
                            <span class="dashboard-item__desc">Limpia vistas y rutas de Laravel</span>
                        </div>
                    </div>
                    <form action="{{ route('juegos.purgar') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-action-sm">Purgar</button>
                    </form>
                </li>

                <li class="dashboard-item">
                    <div class="dashboard-item__info">
                        <span style="font-size: 1.5rem;">📋</span>
                        <div>
                            <span class="dashboard-item__title">Registro de Errores</span>
                            <span class="dashboard-item__desc">Ver archivo laravel.log de errores</span>
                        </div>
                    </div>
                    <a href="{{ route('juegos.logs') }}" class="btn-action-sm">Ver Logs</a>
                </li>
            </ul>
        </div>

        <div class="card">
            <span class="card--stat">
                <span class="card__label" style="font-weight: 700; color: var(--color-primary-dark);">Distribución por
                    Géneros</span>
            </span>

            <ul class="dashboard-list">
                {{-- Recorremos el array dinámico donde $genero es el nombre y $cantidad es el número de juegos --}}
                @forelse($topGeneros as $genero => $cantidad)
                    <li class="dashboard-item">
                        <div class="dashboard-item__info">
                            {{-- Usamos un emoji genérico de control para la lista automática --}}
                            <span style="font-size: 1.2rem;">🎮</span>
                            <span class="dashboard-item__title">{{ $genero }}</span>
                        </div>
                        {{-- Mostramos la cantidad real calculada desde SQLite y controlamos el plural --}}
                        <span class="status status--info" style="border-radius: 6px;">
                            {{ $cantidad }} {{ $cantidad === 1 ? 'Juego' : 'Juegos' }}
                        </span>
                    </li>
                @empty
                    {{-- En caso de que no haya ningún juego registrado en la base de datos --}}
                    <li class="dashboard-item" style="justify-content: center;">
                        <span class="dashboard-item__title" style="color: var(--color-text-muted); font-style: italic;">
                            No hay juegos registrados en el sistema.
                        </span>
                    </li>
                @endforelse
            </ul>
        </div>

    </div>

    <style>
        /* BLOQUE: Dashboard Dashboard Grid Layout (Dos columnas) */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        /* Lista limpia para las herramientas y géneros */
        .dashboard-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .dashboard-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background-color: var(--color-background);
            border: 1px solid var(--color-border);
            border-radius: 8px;
            transition: var(--transition);
        }

        .dashboard-item:hover {
            border-color: var(--color-accent);
            background-color: var(--color-accent-soft);
        }

        /* Contenedores internos informativos */
        .dashboard-item__info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dashboard-item__title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--color-text-main);
        }

        .dashboard-item__desc {
            font-size: 0.8rem;
            color: var(--color-text-muted);
            display: block;
        }

        /* Botones de acción rápidos para herramientas */
        .btn-action-sm {
            background-color: var(--color-surface);
            border: 1px solid var(--color-border);
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--color-text-main);
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn-action-sm:hover {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: white;
        }

        /* Responsivo para el Grid del Dashboard */
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
