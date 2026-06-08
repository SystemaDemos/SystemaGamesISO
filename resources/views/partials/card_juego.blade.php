<a href="{{ route('pagina.detalle', $juego) }}" style="text-decoration: none; color: inherit;">
    <article class="card">
        <div class="card__image"
            style="background-image: url('{{ $juego->cover_url }}'); background-size: cover; background-position: center;">
            @if (!$juego->cover_url)
                <div style="background: linear-gradient(45deg, #0f0c29, #302b63); width: 100%; height: 100%;"></div>
            @endif
        </div>

        <div class="card__content">
            <span class="card__category">{{ $juego->genres }}</span>
            <h3 class="card__title" style="font-size: 1rem;">{{ $juego->name }}</h3>
            <div class="card__info">
                <span>{{ $juego->size }}</span>
                <span>{{ $juego->format }}</span>
            </div>
            @if(isset($juego->tier))
                <div style="margin-top: 5px; color: var(--color-primary); font-weight: bold; font-size: 0.8rem;">
                    {{ $juego->tier }}
                </div>
            @endif
        </div>
    </article>
</a>