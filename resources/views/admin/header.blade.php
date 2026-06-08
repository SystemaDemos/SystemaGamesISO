        <!-- HEADER -->
        <header class="header">
            <a href="{{ route('juegos.inicio') }}" class="header__brand-admin">
                <img src="{{ asset('images/logo-systema.png') }}" alt="SystemaGamesISO" class="header__brand-logo-admin">
                <span class="header__brand-name-admin">SystemaGamesISO</span>
            </a>

            <!-- Navegación central (Sustituye a la barra de búsqueda) -->
            <nav class="header__nav">
                <a href="{{ route('juegos.inicio') }}" class="header__nav-link">Inicio</a>
                <a href="{{ route('juegos.agregar') }}" class="header__nav-link">Agregar</a>
                <a href="{{ route('juegos.inventario') }}" class="header__nav-link">Inventario</a>
                <a href="{{ route('juegos.ajustes') }}" class="header__nav-link">Ajustes</a>
            </nav>

        </header>
