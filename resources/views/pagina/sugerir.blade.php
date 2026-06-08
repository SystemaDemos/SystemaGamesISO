@extends('layouts.app')

@section('title', 'Sugerir un Videojuego para el Catálogo')
@section('meta_description',
    '¿No encuentras tu juego favorito en SystemaGamesISO? Utiliza nuestro formulario para
    enviarnos una sugerencia directa por Discord.')

@section('content')
    <style>
        /* Ajuste para que el header no tape el formulario */
        .main--sugerir {
            padding-top: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 85vh;
            padding-bottom: 4rem;
        }

        .form-container {
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
            padding: 2.5rem;
            background: var(--color-surface);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.6s ease-out;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 800;
            color: #white;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: var(--color-text-dim);
            text-align: center;
            font-size: 0.95rem;
            margin-bottom: 2.5rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-group label {
            display: block;
            color: var(--color-text);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.6rem;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--color-text);
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition-smooth);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 15px rgba(124, 77, 255, 0.25);
        }

        /* Estilo para los select que a veces lucen raros en modo oscuro */
        select.form-control option {
            background: var(--color-surface);
            color: var(--color-text);
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 1rem;
            background: var(--gradient-main);
            color: white;
            border: none;
            border-radius: 50px;
            /* Redondeado idéntico a tus botones */
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition-smooth);
            box-shadow: 0 8px 20px rgba(124, 77, 255, 0.3);
            text-align: center;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(124, 77, 255, 0.5);
        }
    </style>

    <main class="main main--sugerir">
        <div class="form-container">
            <h1 class="form-title">Sugerir Juego</h1>
            <p class="form-subtitle">¿Falta algún título o repack limpio en nuestra biblioteca? Cuéntanos cuál quieres y
                procesaremos tu solicitud de inmediato de forma anónima.</p>

            <form action="{{ route('sugerir.enviar') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nombre_juego">Nombre del Videojuego *</label>
                    <input type="text" id="nombre_juego" name="nombre_juego" class="form-control"
                        placeholder="Ej: Resident Evil 4 Remake" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="plataforma">Formato / Distribución Preferida *</label>
                    <select id="plataforma" name="plataforma" class="form-control" required>
                        <option value="ISO / Instalador Completo">ISO / Instalador Completo</option>
                        <option value="Portable (Descomprimir y jugar)">Portable (Descomprimir y jugar)</option>
                        <option value="El que esté disponible">Me da igual, el que funcione mejor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mensaje">Detalles Adicionales (Opcional)</label>
                    <textarea id="mensaje" name="mensaje" class="form-control" rows="4"
                        placeholder="Si prefieres algún uploader en específico (ElAmigos, FitGirl, CODEX) o detalles de la versión, colócalo aquí..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Avisar al Systema</button>
            </form>
        </div>
    </main>
@endsection
