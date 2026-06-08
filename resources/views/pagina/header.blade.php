    <header class="header" id="mainHeader">
        <a href="{{ route('pagina.index') }}" class="header__brand">
            <img src="{{ asset('images/logo-systema.png') }}" alt="Logo" class="header__brand-logo">
            <span class="header__brand-name">SystemaGamesISO</span>
        </a>

        <div class="header__search">
            <form action="{{ route('pagina.biblioteca') }}" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Buscar juegos..." class="search-input">
                <button type="submit" class="search-btn">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
        </div>

        <button class="header__toggle" id="menuToggle" aria-label="Abrir menú">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="header__nav" id="mainNav">
            <a href="{{ route('pagina.index') }}" class="header__link">Inicio</a>
            <a href="{{ route('pagina.biblioteca') }}" class="header__link">Todos los Juegos</a>
            <div class="dropdown">
                <a href="#" class="header__link">Categorías</a>
                <ul class="dropdown-menu">
                    @foreach ($categoriasMenu as $categoria)
                        <li>
                            <a href="{{ route('pagina.categorias', $categoria) }}">
                                {{ $categoria }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="dropdown">
                <a href="#" class="header__link">Requisitos</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('pagina.requisitos', 'bajos-recursos') }}">Bajos Recursos</a></li>
                    <li><a href="{{ route('pagina.requisitos', 'medios-recursos') }}">Medios Recursos</a></li>
                    <li><a href="{{ route('pagina.requisitos', 'altos-recursos') }}">Altos Recursos</a></li>
                </ul>
            </div>
            <a href="{{ route('pagina.faq') }}" class="header__link">FAQ</a>
        </nav>
    </header>
