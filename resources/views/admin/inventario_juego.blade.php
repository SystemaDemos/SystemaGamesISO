@extends('layouts.admin')

@section('title', 'Inventario de Juegos')

@section('content')
<h1 class="main__title">Inventario de Juegos</h1>

<section class="stats">
    <div class="card card--stat">
        <span class="card__label">Juegos Registrados</span>
        <div class="card__value">{{ $totalJuegos }}</div>
        <span class="card__trend card__trend--up">Biblioteca actualizada</span>
    </div>
    <div class="card card--stat">
        <span class="card__label">Peso en Disco Est.</span>
        <div class="card__value">{{ number_format($pesoTotal, 1) }} GB</div>
        <span class="card__trend card__trend--up">Almacenamiento total</span>
    </div>
</section>

<div class="table-container">
    <div class="table__toolbar">
        <form action="{{ route('juegos.inventario') }}" method="GET" class="table__search">
            <input type="text" name="buscar" class="table__search-input"
                placeholder="Buscar por nombre o género..." value="{{ request('buscar') }}">
            <button type="submit" class="table__search-btn">🔍</button>
        </form>
    </div>

    <table class="table">
        <thead class="table__header">
            <tr>
                <th class="table__cell">
                    <a href="{{ request()->fullUrlWithQuery(['ordenar_por' => 'name', 'direccion' => request('direccion') === 'asc' ? 'desc' : 'asc']) }}"
                        class="table__sort-link">
                        JUEGO {!! request('ordenar_por') === 'name' ? (request('direccion') === 'asc' ? '↑' : '↓') : '' !!}
                    </a>
                </th>
                <th class="table__cell">
                    <a href="{{ request()->fullUrlWithQuery(['ordenar_por' => 'genres', 'direccion' => request('direccion') === 'asc' ? 'desc' : 'asc']) }}"
                        class="table__sort-link">
                        GÉNEROS {!! request('ordenar_por') === 'genres' ? (request('direccion') === 'asc' ? '↑' : '↓') : '' !!}
                    </a>
                </th>
                <th class="table__cell">FORMATO</th>
                <th class="table__cell">
                    <a href="{{ request()->fullUrlWithQuery(['ordenar_por' => 'size', 'direccion' => request('direccion') === 'asc' ? 'desc' : 'asc']) }}"
                        class="table__sort-link">
                        PESO {!! request('ordenar_por') === 'size' ? (request('direccion') === 'asc' ? '↑' : '↓') : '' !!}
                    </a>
                </th>
                <th class="table__cell">
                    <a href="{{ request()->fullUrlWithQuery(['ordenar_por' => 'release_date', 'direccion' => request('direccion') === 'asc' ? 'desc' : 'asc']) }}"
                        class="table__sort-link">
                        ESTRENO {!! request('ordenar_por') === 'release_date' ? (request('direccion') === 'asc' ? '↑' : '↓') : '' !!}
                    </a>
                </th>
                <th class="table__cell">ACCIONES</th>
            </tr>
        </thead>
        <tbody class="table__body">
            @forelse ($juegos as $juego)
            <tr class="table__row">
                <td class="table__cell">
                    <div class="table__game-info">
                        <img src="{{ $juego->cover_url }}" alt="" class="table__game-thumb">
                        <strong>{{ $juego->name }}</strong>
                    </div>
                </td>
                <td class="table__cell">{{ $juego->genres }}</td>
                <td class="table__cell">
                    <span class="status status--info">{{ $juego->format }}</span>
                </td>
                <td class="table__cell">{{ $juego->size }}</td>
                <td class="table__cell">
                    {{ $juego->release_date ? $juego->release_date->format('d M Y') : 'N/A' }}
                </td>
                <td class="table__cell">
                    <div class="table__actions">
                        <a href="{{ route('juegos.editar', $juego->id) }}" class="btn-icon">✏️</a>

                        <form action="{{ route('juegos.eliminar', $juego->id) }}" method="POST"
                            class="form-eliminar" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon btn-icon--danger"
                                title="Eliminar">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="table__cell" style="text-align: center;">No se encontraron
                    juegos.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="table__footer">
        <div class="table__info">
            Mostrando {{ $juegos->firstItem() ?? 0 }} a {{ $juegos->lastItem() ?? 0 }} de
            {{ $juegos->total() }} resultados
        </div>
        <div class="table__pagination">
            {{ $juegos->links('pagination::simple-bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    /* Toolbar de búsqueda interno del inventario */
    .table__toolbar {
        padding: 1.25rem;
        background-color: var(--color-surface);
        border-bottom: 1px solid var(--color-border);
        display: flex;
        justify-content: flex-start;
    }

    .table__search {
        display: flex;
        gap: 0.5rem;
        width: 100%;
        max-width: 400px;
    }

    .table__search-input {
        flex: 1;
        padding: 0.6rem 1rem;
        border: 1px solid var(--color-border);
        border-radius: 8px;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .table__search-input:focus {
        outline: none;
        border-color: var(--color-accent);
        box-shadow: 0 0 0 3px var(--color-accent-soft);
    }

    .table__search-btn {
        background-color: var(--color-background);
        border: 1px solid var(--color-border);
        padding: 0 1rem;
        border-radius: 8px;
        cursor: pointer;
    }

    /* Enlaces de ordenamiento en las cabeceras (Th) */
    .table__sort-link {
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .table__sort-link:hover {
        color: var(--color-accent);
    }

    .table__cell:has(.table__sort-link):hover {
        background-color: var(--color-accent-soft);
    }

    /* Contenedor de miniatura y nombre en la celda */
    .table__game-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    /* Miniatura de la portada en la tabla */
    .table__game-thumb {
        width: 45px;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 6px;
        background-color: var(--color-background);
    }

    /* Estado de información / Badge (azul) */
    .status--info {
        background-color: var(--color-accent-soft);
        color: var(--color-accent);
    }

    /* Contenedor de botones de acción y botones de icono (Editar/Eliminar) */
    .table__actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-icon {
        background: none;
        border: 1px solid var(--color-border);
        padding: 0.4rem;
        border-radius: 6px;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        /* Asegura que el enlace del lápiz no tenga subrayado */
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-icon:hover {
        background-color: var(--color-background);
        border-color: var(--color-accent);
    }

    /* Botón de eliminar con hover destructivo (Rojo) */
    .btn-icon--danger {
        cursor: pointer;
        border: 1px solid var(--color-border);
        background: none;
    }

    .btn-icon--danger:hover {
        background-color: #fee2e2;
        border-color: #ef4444;
        color: #ef4444;
    }

    /* Pie de página de la tabla e información de resultados */
    .table__footer {
        padding: 1rem 1.5rem;
        background-color: var(--color-background);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid var(--color-border);
    }

    .table__info {
        font-size: 0.85rem;
        color: var(--color-text-muted);
    }

    /* Estilo para los botones de Laravel Pagination */
    .table__pagination nav {
        display: flex;
        gap: 0.5rem;
    }

    .table__pagination a,
    .table__pagination span {
        padding: 0.5rem 1rem;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        text-decoration: none;
        color: var(--color-text-main);
        background: var(--color-surface);
        font-size: 0.85rem;
    }

    .table__pagination a:hover {
        border-color: var(--color-accent);
        color: var(--color-accent);
    }
</style>

<script>
    document.querySelectorAll('.form-eliminar').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Detiene el envío automático

            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0ea5e9', // Tu color accent
                cancelButtonColor: '#64748b', // Tu color muted
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#f8fafc',
                customClass: {
                    title: 'main__title' // Reutiliza tu clase de título si quieres
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit(); // Envía el formulario manualmente
                }
            })
        });
    });
</script>

@endsection