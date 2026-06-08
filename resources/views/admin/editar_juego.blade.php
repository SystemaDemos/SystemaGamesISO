<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Dashboard | Sistema de Gestión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admincss/agregar_juegostyle.css') }}">

</head>

<body>

    <div class="dashboard">
        <!-- HEADER -->
        @include('admin.header')

        <!-- MAIN CONTENT -->
        <main class="main">
            <h1 class="main__title">Editar Juego: {{ $juego->name }}</h1>

            <div class="card">
                <form action="{{ route('juegos.actualizar', $juego->id) }}" method="POST" class="form-grid">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <h3 class="form-section__title">Información General</h3>
                        <div class="input-group">
                            <label>Nombre del Juego</label>
                            <input type="text" name="name" value="{{ $juego->name }}" required>
                        </div>

                        <div class="input-group">
                            <label>Descripción</label>
                            <textarea name="description" rows="4">{{ $juego->description }}</textarea>
                        </div>

                        <div class="input-row">
                            <div class="input-group">
                                <label>Géneros (Tags)</label>
                                <input type="text" name="genres" value="{{ $juego->genres }}">
                            </div>
                            <div class="input-group">
                                <label>Idiomas (Tags)</label>
                                <input type="text" name="languages" value="{{ $juego->languages }}">
                            </div>
                        </div>

                        <div class="input-row">
                            <div class="input-group">
                                <label>Peso Total</label>
                                <input type="text" name="size" value="{{ $juego->size }}">
                            </div>
                            <div class="input-group">
                                <label>Formato</label>
                                <select name="format">
                                    <option value="ISO / Digital"
                                        {{ $juego->format == 'ISO / Digital' ? 'selected' : '' }}>ISO / Digital</option>
                                    <option value="Portable" {{ $juego->format == 'Portable' ? 'selected' : '' }}>
                                        Portable</option>
                                    <option value="Instalador EXE"
                                        {{ $juego->format == 'Instalador EXE' ? 'selected' : '' }}>Instalador EXE
                                    </option>
                                </select>
                            </div>
                            <div class="input-group">
                                <label>Requisito</label>
                                <select name="tier">
                                    <option value="Altos Recursos"
                                    {{ $juego->tier == 'Altos Recursos' ? 'selected' : '' }}>Altos Recursos</option>
                                    <option value="Medios Recursos"
                                    {{ $juego->tier == 'Medios Recursos' ? 'selected' : '' }}>Medios Recursos</option>
                                    <option value="Bajos Recursos"
                                    {{ $juego->tier == 'Bajos Recursos' ? 'selected' : '' }}>Bajos Recursos</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <label>Fecha de Estreno</label>
                                <input type="date" name="release_date"
                                    value="{{ $juego->release_date ? $juego->release_date->format('Y-m-d') : '' }}">
                            </div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <div class="input-row stack-mobile">
                        <div class="form-section">
                            <h3 class="form-section__title">Requisitos Mínimos</h3>
                            <div class="input-group"><label>SO</label><input type="text" name="min_os"
                                    value="{{ $juego->min_os }}"></div>
                            <div class="input-group"><label>Procesador</label><input type="text" name="min_cpu"
                                    value="{{ $juego->min_cpu }}"></div>
                            <div class="input-group"><label>Memoria RAM</label><input type="text" name="min_ram"
                                    value="{{ $juego->min_ram }}"></div>
                            <div class="input-group"><label>Gráficos</label><input type="text" name="min_gpu"
                                    value="{{ $juego->min_gpu }}"></div>
                            <div class="input-group"><label>DirectX</label><input type="text" name="min_dx"
                                    value="{{ $juego->min_dx }}"></div>
                            <div class="input-group"><label>Almacenamiento</label><input type="text"
                                    name="min_storage" value="{{ $juego->min_storage }}"></div>
                        </div>
                        <div class="form-section">
                            <h3 class="form-section__title">Requisitos Recomendados</h3>
                            <div class="input-group"><label>SO</label><input type="text" name="rec_os"
                                    value="{{ $juego->rec_os }}"></div>
                            <div class="input-group"><label>Procesador</label><input type="text" name="rec_cpu"
                                    value="{{ $juego->rec_cpu }}"></div>
                            <div class="input-group"><label>Memoria RAM</label><input type="text" name="rec_ram"
                                    value="{{ $juego->rec_ram }}"></div>
                            <div class="input-group"><label>Gráficos</label><input type="text" name="rec_gpu"
                                    value="{{ $juego->rec_gpu }}"></div>
                            <div class="input-group"><label>DirectX</label><input type="text" name="rec_dx"
                                    value="{{ $juego->rec_dx }}"></div>
                            <div class="input-group"><label>Almacenamiento</label><input type="text"
                                    name="rec_storage" value="{{ $juego->rec_storage }}"></div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <div class="form-section">
                        <h3 class="form-section__title">Multimedia (URLs)</h3>
                        <div class="input-group">
                            <label>URL de la Portada</label>
                            <input type="url" name="cover_url" value="{{ $juego->cover_url }}">
                        </div>
                        <div class="input-group">
                            <label>URL del Trailer (YouTube/Vimeo)</label>
                            <input type="url" name="trailer_url" value="{{ $juego->trailer_url }}">
                        </div>

                        <label>Capturas de Pantalla (Preview)</label>
                        <div class="screenshot-preview">
                            @for ($i = 0; $i < 3; $i++)
                                @php $url = $juego->screenshots[$i] ?? ''; @endphp
                                <div class="screenshot-item">
                                    <input type="url" name="screenshots[]" class="url-input"
                                        value="{{ $url }}" placeholder="URL Imagen {{ $i + 1 }}">
                                    <div class="screenshot-box">
                                        <img src="{{ $url }}" alt="Preview" class="img-preview"
                                            style="display: {{ $url ? 'block' : 'none' }}; width: 100%; height: 100%; object-fit: cover;">
                                        <span class="preview-text"></span>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </main>

        <!-- FOOTER -->
        @include('admin.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Seleccionamos todos los inputs de capturas
            const inputs = document.querySelectorAll('.url-input');

            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const url = this.value.trim();
                    // Buscamos la imagen y el contenedor dentro de la misma "screenshot-item"
                    const item = this.closest('.screenshot-item');
                    const img = item.querySelector('.img-preview');
                    const text = item.querySelector('.preview-text');

                    // Si hay algo escrito y parece un link
                    if (url.length > 0 && url.startsWith('http')) {
                        img.src = url;
                        img.style.display = 'block';
                        if (text) text.style.display = 'none';
                    } else {
                        img.src = "";
                        img.style.display = 'none';
                        if (text) text.style.display = 'block';
                    }

                    // Manejo de errores (por si el link no es una imagen real)
                    img.onerror = function() {
                        this.style.display = 'none';
                        if (text) {
                            text.style.display = 'block';
                            text.textContent = 'Error al cargar imagen';
                        }
                    };
                });
            });
        });
    </script>

</body>

</html>
