@extends('layouts.app')

@section('title', 'Preguntas Frecuentes')

@section('meta_description', '¿Tienes dudas sobre cómo instalar los juegos ISO o si los repacks tienen virus? Resolvemos tus preguntas frecuentes paso a paso.')

@section('content')
    <style>
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 100px 20px;
        }

        .faq-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: var(--transition-smooth);
        }

        .faq-item:hover {
            border-color: var(--color-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .faq__question {
            color: var(--color-secondary);
            font-weight: 800;
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .faq__answer {
            color: var(--color-text-dim);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .faq__answer strong {
            color: var(--color-text);
        }

        .intro {
            max-width: 700px;
            /* Evita que las líneas sean demasiado largas para leer */
            margin: 0 auto 3rem auto;
            /* Centra el bloque y da espacio abajo */
            text-align: center;
        }

        .intro p {
            color: var(--color-text-dim);
            /* Un gris suave para que no compita con las preguntas */
            font-size: 1.1rem;
            line-height: 1.8;
            font-style: italic;
            /* Le da un toque de "nota del autor" */
            position: relative;
            padding: 0 20px;
        }

        /* Estilo de comillas decorativas con efecto neón rosa */
        .intro p::before {
            content: '"';
            font-size: 5rem;
            /* La aumenté un poco para que luzca el efecto */
            color: #ff00ff;
            /* Rosa base fuerte */
            opacity: 0.8;
            /* Subimos la opacidad para que el neón se vea nítido */
            position: absolute;
            top: -40px;
            left: -20px;
            font-family: serif;
            /* Las comillas serif suelen verse más elegantes */
            animation: flicker 3s infinite alternate;
            /* El truco del efecto neón: */
            text-shadow:
                0 0 5px #ff00ff,
                0 0 10px #ff00ff,
                0 0 20px #ff00ff,
                0 0 40px #ff00ff;
        }

        @keyframes flicker {

            0%,
            18%,
            22%,
            25%,
            53%,
            57%,
            100% {
                text-shadow: 0 0 5px #ff00ff, 0 0 10px #ff00ff, 0 0 20px #ff00ff;
            }

            20%,
            24%,
            55% {
                text-shadow: none;
                opacity: 0.3;
            }
        }
    </style>

    <main class="main">
        <section class="hero">
            <h1 class="hero__title">Guía y Preguntas<br>Frecuentes</h1>
            <p class="hero__subtitle">Puntos aclaratorios sobre el funcionamiento y visión de esta pagina SystemaGamesIso.</p>
        </section>

        <section class="faq-container">

            <div class="intro">
                <p>
                    Esta sección está diseñada para orientarte durante el proceso de descarga, pensando especialmente en
                    aquellas personas a las que se les dificulta navegar debido a las ventanas emergentes y la publicidad
                    invasiva. La intención de este sitio es que puedas navegar incluso con el Adblock (bloqueador de
                    anuncios) activo sin que tu experiencia se vea afectada, enfocándome en lograr una interacción fácil
                    entre el usuario y el navegador. Gracias por dedicar tu tiempo a leer estas palabras; espero que tengas
                    un buen día y que te guste esta iniciativa. -SystemaDemos-
                </p>
            </div>

            {{-- Punto Aclaratorio 1 --}}
            <div class="faq-item">
                <h3 class="faq__question"><span>?</span> ¿De donde sacas los enlaces?</h3>
                <p class="faq__answer">
                    Son una recopilación de distintas páginas repacks como lo son <strong>Elamigos, Pivigames y otras
                        páginas
                        de los crackers,</strong> no vienen de otros sitios extraños y siempre teniendo por delante la
                    descarga vía
                    Mediafire, Drive, Mega, Utorrent provenientes de los sitios anteriormente mencionados antes que
                    otro servidor de descarga externos a esos
                </p>
            </div>

            {{-- Punto Aclaratorio 2 --}}
            <div class="faq-item">
                <h3 class="faq__question"><span>?</span> ¿Estoy en Riesgo de virus?</h3>
                <p class="faq__answer">
                    Como dije en el punto 1, <strong>tengo la visión de compartir enlaces públicos de sitios reconocidos por
                        la
                        comunidad.</strong> No es un secreto que los juegos repacks no están exentos de virus o archivos
                    imperceptibles,
                    pero sabemos los riesgos que corremos.
                </p>
            </div>

            {{-- Punto Aclaratorio 3 --}}
            <div class="faq-item">
                <h3 class="faq__question"><span>?</span> ¿Cómo instalo los juegos?</h3>
                <p class="faq__answer">
                    Basta con montar la imagen ISO en tu sistema (en Windows 10/11 es clic derecho -> Montar) y ejecutar el
                    <strong>setup.exe</strong>. Recomendamos desactivar temporalmente el antivirus durante la instalación
                    para evitar falsos positivos.
                </p>
            </div>

            {{-- Punto Aclaratorio 4 --}}
            <div class="faq-item">
                <h3 class="faq__question"><span>?</span> ¿Los juegos incluyen medicina (Crack)?</h3>
                <p class="faq__answer">
                    Sí, la mayoría de nuestros repacks vienen <strong>pre-aplicados</strong> o incluyen una carpeta llamada
                    "Crack" dentro de la ISO para que no tengas que buscar nada externamente.
                </p>
            </div>

            {{-- Punto Aclaratorio 5 --}}
            <div class="faq-item">
                <h3 class="faq__question"><span>?</span> Requisitos de Sistema</h3>
                <p class="faq__answer">
                    Cada juego en nuestra biblioteca tiene una etiqueta de <strong>Bajos, Medios o Altos Recursos</strong>
                    para ayudarte a decidir según tu hardware.
                </p>
            </div>

        </section>
    </main>
@endsection
