@extends('layouts.admin')

@section('title', 'Gestión de Enlaces')

@section('content')
    <h1 class="main__title">Gestión de Enlaces de Descarga</h1>

    <div class="card card--manager">
        <div class="manager-layout">

            <!-- COLUMNA IZQUIERDA: Selector -->
            <aside class="manager-sidebar">
                <div class="search-box">
                    <input type="text" id="gameSearch" placeholder="Buscar juego..." class="input-text">
                </div>
                <ul class="game-list" id="gameList">
                    @foreach ($juegos as $juego)
                        <li class="game-item {{ $loop->first ? 'game-item--active' : '' }}" data-game="{{ $juego->nombre }}"
                            data-id="{{ $juego->id }}">
                            <span class="game-item__name">{{ $juego->name }}</span>
                            <span class="status {{ $juego->enlaces->count() > 0 ? 'status--success' : 'status--pending' }}">
                                {{ $juego->enlaces->count() > 0 ? 'Online' : 'Sin links' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- COLUMNA DERECHA: Formulario -->
            <section class="manager-content">
                <h2 class="section-title">Enlaces para: <span id="displayGameName" style="color: var(--color-accent);">Elden
                        Ring</span></h2>
                <hr style="margin: 1rem 0; border: 0; border-top: 1px solid var(--color-border);">

                <form action="{{ route('juegos.ajustes.guardar') }}" method="POST" id="linksForm">
                    @csrf
                    <!-- Input oculto para saber a qué juego le asignamos los links -->
                    <input type="hidden" name="juego_id" id="selected_juego_id" value="1">

                    <!-- Contenedor Mediafire -->
                    <div class="link-group" id="group-mediafire">
                        <label class="link-label">
                            <img src="https://www.google.com/s2/favicons?domain=mediafire.com" alt=""> Mediafire
                        </label>
                        <div class="inputs-container">
                            <div class="input-dynamic">
                                <input type="text" name="links[mediafire][]" class="input-text"
                                    placeholder="URL de Mediafire">
                                <button type="button" class="btn-add"
                                    onclick="addExtraInput('group-mediafire', 'mediafire')">+</button>
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor Mega -->
                    <div class="link-group" id="group-mega">
                        <label class="link-label">
                            <img src="https://www.google.com/s2/favicons?domain=mega.nz" alt=""> Mega.nz
                        </label>
                        <div class="inputs-container">
                            <div class="input-dynamic">
                                <input type="text" name="links[mega][]" class="input-text" placeholder="URL de Mega">
                                <button type="button" class="btn-add"
                                    onclick="addExtraInput('group-mega', 'mega')">+</button>
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor Otros Servidores -->
                    <div class="link-group" id="group-otros">
                        <label class="link-label">
                            <i class="fas fa-plus-circle"></i> Otros Servidores
                        </label>
                        <div class="inputs-container">
                            <!-- Los campos se generarán dinámicamente aquí -->
                        </div>
                        <button type="button" class="btn-add-section" onclick="addOtherServerInput()">
                            + Añadir otro servidor personalizado
                        </button>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">Actualizar Enlaces del Juego</button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <style>
        /* Estilos del Layout */
        .manager-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 2.5rem;
            min-height: 550px;
        }

        .manager-sidebar {
            border-right: 1px solid var(--color-border);
            padding-right: 1.5rem;
        }

        /* Lista de juegos */
        .game-list {
            list-style: none;
            margin-top: 1rem;
            max-height: 450px;
            overflow-y: auto;
        }

        .game-item {
            padding: 0.85rem;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .game-item:hover {
            background: var(--color-background);
            border-color: var(--color-border);
        }

        .game-item--active {
            background: var(--color-accent-soft);
            border-color: var(--color-accent);
            color: var(--color-accent);
        }

        /* Formulario y Botones */
        .input-text {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            background: var(--color-background);
        }

        .input-dynamic {
            display: flex;
            gap: 0.6rem;
            margin-bottom: 0.8rem;
        }

        .btn-add {
            background: var(--color-accent);
            color: white;
            border: none;
            width: 45px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .btn-remove {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            width: 45px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-save {
            background: var(--color-primary-dark);
            color: white;
            padding: 1.2rem;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-weight: 700;
            cursor: pointer;
            margin-top: 1rem;
            transition: var(--transition);
        }

        .btn-save:hover {
            background: var(--color-accent);
            transform: translateY(-2px);
        }

        .game-item__name {
            font-weight: 600;
            color: var(--color-text);
            /* Asegúrate de que no sea blanco sobre blanco */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 180px;
        }

        .input-text--short {
            flex: 0 0 30%;
            /* El nombre del servidor ocupa el 30% */
        }

        .btn-add-section {
            background: none;
            border: 2px dashed var(--color-border);
            color: var(--color-text-soft);
            padding: 0.8rem;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: all 0.3s;
        }

        .btn-add-section:hover {
            border-color: var(--color-accent);
            color: var(--color-accent);
            background: var(--color-accent-soft);
        }
    </style>

    <script>
        // 1. Convertimos la colección de juegos de PHP a un objeto JSON de JS
        const juegosData = @json($juegos);

        // 2. Función para agregar más campos de texto
        function addExtraInput(groupId, provider, value = '') {
            const container = document.querySelector(`#${groupId} .inputs-container`);
            const div = document.createElement('div');
            div.className = 'input-dynamic';
            div.innerHTML = `
            <input type="text" name="links[${provider}][]" class="input-text" 
                   placeholder="URL de parte adicional" value="${value}">
            <button type="button" class="btn-remove" onclick="this.parentElement.remove()">×</button>
        `;
            container.appendChild(div);
        }

        // 3. Lógica para seleccionar juego y CARGAR sus enlaces
        document.querySelectorAll('.game-item').forEach(item => {
            item.addEventListener('click', function() {
                const gameId = this.dataset.id;
                const gameName = this.dataset.game;

                // UI: Cambiar clase activa
                document.querySelectorAll('.game-item').forEach(i => i.classList.remove(
                    'game-item--active'));
                this.classList.add('game-item--active');

                // UI: Cambiar título e ID oculto
                document.getElementById('displayGameName').innerText = gameName;
                document.getElementById('selected_juego_id').value = gameId;

                // --- CARGA DINÁMICA DE ENLACES ---
                // Buscamos el juego en nuestro objeto local
                const juego = juegosData.find(j => j.id == gameId);

                // Limpiamos los contenedores antes de llenarlos
                document.querySelectorAll('.inputs-container').forEach(c => c.innerHTML = '');

                if (juego && juego.enlaces.length > 0) {
                    // Agrupamos enlaces por servidor
                    const enlacesPorServidor = {
                        mediafire: [],
                        mega: []
                    };
                    juego.enlaces.forEach(enlace => {
                        if (enlacesPorServidor[enlace.servidor]) {
                            enlacesPorServidor[enlace.servidor].push(enlace.url);
                        }
                    });

                    // Llenamos Mediafire
                    enlacesPorServidor.mediafire.forEach((url, index) => {
                        if (index === 0) {
                            renderFirstInput('group-mediafire', 'mediafire', url);
                        } else {
                            addExtraInput('group-mediafire', 'mediafire', url);
                        }
                    });

                    // Llenamos Mega
                    enlacesPorServidor.mega.forEach((url, index) => {
                        if (index === 0) {
                            renderFirstInput('group-mega', 'mega', url);
                        } else {
                            addExtraInput('group-mega', 'mega', url);
                        }
                    });
                }

                // Dentro del evento click de .game-item:
                const otrosEnlaces = juego.enlaces.filter(e => e.servidor !== 'mediafire' && e.servidor !==
                    'mega');
                otrosEnlaces.forEach(enlace => {
                    addOtherServerInput(enlace.servidor, enlace.url);
                });

                // Si un servidor se quedó vacío después de la limpieza, ponemos un input base
                ensureBaseInputs();
            });
        });

        // Función auxiliar para el primer input de cada grupo
        function renderFirstInput(groupId, provider, value = '') {
            const container = document.querySelector(`#${groupId} .inputs-container`);
            container.innerHTML = `
            <div class="input-dynamic">
                <input type="text" name="links[${provider}][]" class="input-text" 
                       placeholder="URL de ${provider}" value="${value}">
                <button type="button" class="btn-add" onclick="addExtraInput('${groupId}', '${provider}')">+</button>
            </div>
        `;
        }

        function ensureBaseInputs() {
            if (document.querySelector('#group-mediafire .inputs-container').innerHTML === '') {
                renderFirstInput('group-mediafire', 'mediafire');
            }
            if (document.querySelector('#group-mega .inputs-container').innerHTML === '') {
                renderFirstInput('group-mega', 'mega');
            }
        }

        // 4. Buscador optimizado
        document.getElementById('gameSearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('.game-item').forEach(item => {
                const text = item.querySelector('.game-item__name').innerText.toLowerCase();
                item.style.display = text.includes(filter) ? 'flex' : 'none';
            });
        });

        // Ejecutar al cargar la página para el primer juego seleccionado por defecto
        document.addEventListener('DOMContentLoaded', () => {
            const activeItem = document.querySelector('.game-item--active');
            if (activeItem) activeItem.click();
        });

        // botón "Actualizar" cambie a un estado de "Cargando"
        document.getElementById('linksForm').addEventListener('submit', function() {
            const btn = this.querySelector('.btn-save');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
        });

        // Función para servidores personalizados (Nombre + URL)
        function addOtherServerInput(serverName = '', url = '') {
            const container = document.querySelector('#group-otros .inputs-container');
            const div = document.createElement('div');
            div.className = 'input-dynamic input-dynamic--custom';
            div.innerHTML = `
        <input type="text" name="custom_names[]" class="input-text input-text--short" 
               placeholder="Servidor (ej: Drive)" value="${serverName}">
        <input type="text" name="custom_links[]" class="input-text" 
               placeholder="URL del enlace" value="${url}">
        <button type="button" class="btn-remove" onclick="this.parentElement.remove()">×</button>
    `;
            container.appendChild(div);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Notificación de Éxito
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Operación Exitosa!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: 'var(--color-primary-dark)',
                    timer: 3000
                });
            @endif

            // Notificación de Error
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Hubo un problema',
                    text: "{{ $errors->first() }}",
                    confirmButtonColor: '#ef4444'
                });
            @endif
        });
    </script>
@endsection
