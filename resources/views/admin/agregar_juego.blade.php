@extends('layouts.admin')

@section('title', 'Agregar Juego')

@section('content')
    <h1 class="main__title">Agregar juegos al sistema</h1>

    <div class="card">
        <form action="{{ route('juegos.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-section">
                <h3 class="form-section__title">Información General</h3>

                {{-- Modificamos este bloque para meter el botón "Auto" alineado al input --}}
                <div class="input-group">
                    <label>Nombre del Juego</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" name="name" id="nombre_juego" placeholder="Ej: Elden Ring" style="flex: 1;"
                            required>
                        <button type="button" id="btn_autocompletar" class="btn-primary"
                            style="padding: 0 1.5rem; background-color: var(--color-accent); white-space: nowrap;">⚡
                            Auto</button>
                    </div>
                </div>

                <div class="input-group">
                    <label>Descripción</label>
                    <textarea name="description" id="descripcion_juego" rows="4" placeholder="Resumen del juego..."></textarea>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label>Géneros (Tags)</label>
                        <input type="text" name="genres" id="generos_juego" placeholder="Acción, RPG, Mundo Abierto...">
                    </div>
                    <div class="input-group">
                        <label>Idiomas (Tags)</label>
                        <input type="text" name="languages" id="idiomas_juego" placeholder="Español, Inglés, Japonés...">
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label>Peso Total</label>
                        <input type="text" name="size" placeholder="Ej: 60 GB">
                    </div>
                    <div class="input-group">
                        <label>Formato</label>
                        <select name="format">
                            <option value="ISO / Digital">ISO / Digital</option>
                            <option value="Portable">Portable</option>
                            <option value="Instalador EXE">Instalador EXE</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Requisito</label>
                        <select name="tier">
                            <option value="Altos Recursos">Altos Recursos</option>
                            <option value="Medios Recursos">Medios Recursos</option>
                            <option value="Bajos Recursos">Bajos Recursos</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Fecha de Estreno</label>
                        <input type="date" name="release_date" id="fecha_juego">
                    </div>
                </div>
            </div>

            <hr class="form-divider">

            <div class="input-row stack-mobile">
                <div class="form-section">
                    <h3 class="form-section__title">Requisitos Mínimos</h3>
                    <div class="input-group"><label>SO</label><input type="text" name="min_os"></div>
                    <div class="input-group"><label>Procesador</label><input type="text" name="min_cpu"></div>
                    <div class="input-group"><label>Memoria RAM</label><input type="text" name="min_ram"></div>
                    <div class="input-group"><label>Gráficos</label><input type="text" name="min_gpu"></div>
                    <div class="input-group"><label>DirectX</label><input type="text" name="min_dx"></div>
                    <div class="input-group"><label>Almacenamiento</label><input type="text" name="min_storage"></div>
                </div>
                <div class="form-section">
                    <h3 class="form-section__title">Requisitos Recomendados</h3>
                    <div class="input-group"><label>SO</label><input type="text" name="rec_os"></div>
                    <div class="input-group"><label>Procesador</label><input type="text" name="rec_cpu"></div>
                    <div class="input-group"><label>Memoria RAM</label><input type="text" name="rec_ram"></div>
                    <div class="input-group"><label>Gráficos</label><input type="text" name="rec_gpu"></div>
                    <div class="input-group"><label>DirectX</label><input type="text" name="rec_dx"></div>
                    <div class="input-group"><label>Almacenamiento</label><input type="text" name="rec_storage"></div>
                </div>
            </div>

            <hr class="form-divider">

            <div class="form-section">
                <h3 class="form-section__title">Multimedia (URLs)</h3>
                <div class="input-group">
                    <label>URL de la Portada</label>
                    <input type="url" name="cover_url" placeholder="https://imagen.com/portada.jpg">
                </div>
                <div class="input-group">
                    <label>URL del Trailer (YouTube/Vimeo)</label>
                    <input type="url" name="trailer_url" placeholder="https://youtube.com/watch?v=...">
                </div>

                <label>Capturas de Pantalla (Preview)</label>
                <div class="screenshot-preview">
                    <div class="screenshot-item">
                        <input type="url" name="screenshots[]" class="url-input" placeholder="URL Imagen 1">
                        <div class="screenshot-box">
                            <img src="" alt="Preview" class="img-preview"
                                style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            <span class="preview-text"></span>
                        </div>
                    </div>
                    <div class="screenshot-item">
                        <input type="url" name="screenshots[]" class="url-input" placeholder="URL Imagen 2">
                        <div class="screenshot-box">
                            <img src="" alt="Preview" class="img-preview"
                                style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            <span class="preview-text"></span>
                        </div>
                    </div>
                    <div class="screenshot-item">
                        <input type="url" name="screenshots[]" class="url-input" placeholder="URL Imagen 3">
                        <div class="screenshot-box">
                            <img src="" alt="Preview" class="img-preview"
                                style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            <span class="preview-text"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Guardar Juego</button>
            </div>
        </form>
    </div>

    <style>
        /* estilos de formulario */
        .form-section {
            margin-bottom: 2rem;
        }

        .form-section__title {
            font-size: 1.1rem;
            color: var(--color-accent);
            margin-bottom: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group {
            margin-bottom: 1.2rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--color-text-muted);
        }

        .input-group input,
        .input-group textarea,
        .input-group select {
            padding: 0.75rem;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            font-family: inherit;
            transition: var(--transition);
        }

        .input-group input:focus,
        .input-group textarea:focus,
        .input-group select:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px var(--color-accent-soft);
        }

        .input-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .form-divider {
            border: 0;
            border-top: 1px solid var(--color-border);
            margin: 2rem 0;
        }

        .screenshot-preview {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .screenshot-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .url-input {
            width: 100%;
            box-sizing: border-box;
            text-overflow: ellipsis;
        }

        .screenshot-box {
            width: 100%;
            aspect-ratio: 16/9;
            background-color: var(--color-background);
            border: 2px dashed var(--color-border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .btn-primary {
            background-color: var(--color-accent);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .btn-primary:disabled {
            background-color: var(--color-border);
            cursor: not-allowed;
            transform: none;
            filter: none;
        }

        @media (max-width: 768px) {
            .screenshot-preview {
                grid-template-columns: 1fr;
            }

            .input-row.stack-mobile {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. TU SISTEMA DE PREVIEW ORIGINAL (Mantenido intacto)
            const inputs = document.querySelectorAll('.url-input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const url = this.value.trim();
                    const item = this.closest('.screenshot-item');
                    const img = item.querySelector('.img-preview');
                    const text = item.querySelector('.preview-text');

                    if (url.length > 0 && url.startsWith('http')) {
                        img.src = url;
                        img.style.display = 'block';
                        if (text) text.style.display = 'none';
                    } else {
                        img.src = "";
                        img.style.display = 'none';
                        if (text) text.style.display = 'block';
                    }

                    img.onerror = function() {
                        this.style.display = 'none';
                        if (text) {
                            text.style.display = 'block';
                            text.textContent = 'Error al cargar imagen';
                        }
                    };
                });
            });

            // 2. SISTEMA DE AUTOCOMPLETADO DE LA API RAWG
            document.getElementById('btn_autocompletar').addEventListener('click', function() {
                let titulo = document.getElementById('nombre_juego').value.trim();
                if (!titulo) {
                    alert('Por favor, escribe el nombre del juego primero.');
                    return;
                }

                let boton = this;
                boton.innerText = 'Buscando...';
                boton.disabled = true;

                // Consulta a tu JuegoController mediante la ruta que definimos
                fetch(`/admin/api/buscar-juego?titulo=${encodeURIComponent(titulo)}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Error en el servidor');
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            alert(data.error);
                        } else {
                            // Rellenar básicos
                            document.getElementById('descripcion_juego').value = data.descripcion;
                            document.getElementById('generos_juego').value = data.generos;
                            document.getElementById('fecha_juego').value = data.fecha_lanzamiento;
                            document.getElementById('idiomas_juego').value = data.idiomas;

                            // Rellenar Multimedia
                            document.querySelector('input[name="cover_url"]').value = data.cover_url;

                            const ssInputs = document.querySelectorAll('.url-input');
                            if (ssInputs[0]) {
                                ssInputs[0].value = data.screenshot_1;
                                ssInputs[0].dispatchEvent(new Event('input'));
                            }
                            if (ssInputs[1]) {
                                ssInputs[1].value = data.screenshot_2;
                                ssInputs[1].dispatchEvent(new Event('input'));
                            }
                            if (ssInputs[2]) {
                                ssInputs[2].value = data.screenshot_3;
                                ssInputs[2].dispatchEvent(new Event('input'));
                            }

                            // Rellenar Requisitos Mínimos
                            document.querySelector('input[name="min_os"]').value = data.min_os;
                            document.querySelector('input[name="min_cpu"]').value = data.min_cpu;
                            document.querySelector('input[name="min_ram"]').value = data.min_ram;
                            document.querySelector('input[name="min_gpu"]').value = data.min_gpu;
                            document.querySelector('input[name="min_dx"]').value = data.min_dx;
                            document.querySelector('input[name="min_storage"]').value = data
                            .min_storage;

                            // Rellenar Requisitos Recomendados
                            document.querySelector('input[name="rec_os"]').value = data.rec_os;
                            document.querySelector('input[name="rec_cpu"]').value = data.rec_cpu;
                            document.querySelector('input[name="rec_ram"]').value = data.rec_ram;
                            document.querySelector('input[name="rec_gpu"]').value = data.rec_gpu;
                            document.querySelector('input[name="rec_dx"]').value = data.rec_dx;
                            document.querySelector('input[name="rec_storage"]').value = data
                            .rec_storage;

                            alert('¡Formulario completado al 100% de forma automática!');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert('No se pudo encontrar información de este juego.');
                    })
                    .finally(() => {
                        boton.innerText = '⚡ Auto';
                        boton.disabled = false;
                    });
            });
        });
    </script>
@endsection
