<?php

namespace App\Http\Controllers;

use App\Models\Enlace;
use App\Models\Juego;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class JuegoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PÁGINA PÚBLICA (USUARIOS)
    |--------------------------------------------------------------------------
    */

    /**
     * Muestra la página principal con los juegos más recientes.
     */
    public function index()
    {
        // 1. Buscamos los últimos 4 juegos agregados
        $juegosRecientes = Juego::orderBy('created_at', 'desc')->take(4)->get();

        // 2. Enviamos los juegos a la vista 'pagina.index'
        return view('pagina.index', compact('juegosRecientes'));
    }

    /**
     * Muestra el detalle de un juego específico.
     */
    public function show(Juego $juego)
    {
        //$juego = Juego::findOrFail($juego);

        // Convertimos el string de screenshots de vuelta a array si es necesario
        if (is_string($juego->screenshots)) {
            $juego->screenshots = json_decode($juego->screenshots, true) ?? [];
        }

        return view('pagina.detalle', compact('juego'));
    }

    /**
     * Muestra la biblioteca completa de juegos.
     */
    public function biblioteca(Request $request) // <-- Inyectamos Request
    {
        $query = Juego::query();

        // Si el usuario escribió algo en el buscador
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;

            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('genres', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // Ordenamos y paginamos
        $todosLosJuegos = $query->orderBy('name', 'asc')->paginate(25);

        // Mantener el término de búsqueda en los enlaces de paginación
        $todosLosJuegos->appends(['search' => $request->search]);

        return view('pagina.inventario_pagina', compact('todosLosJuegos'));
    }

    /**
     * Muestra los requisitos de los juegos usando slugs en la URL.
     */
    public function requisitos($categoria = null)
    {
        $query = Juego::query();
        $tituloPagina = 'Todos los Requisitos';

        if ($categoria) {
            // Mapeamos el slug de la URL al texto exacto que tienes en la base de datos
            $mapeoTiers = [
                'bajos-recursos'  => 'Bajos Recursos',
                'medios-recursos' => 'Medios Recursos',
                'altos-recursos'  => 'Altos Recursos',
            ];

            // Si el slug existe en nuestro mapa, usamos el valor real para la query
            if (array_key_exists($categoria, $mapeoTiers)) {
                $valorRealBD = $mapeoTiers[$categoria];
                $query->where('tier', $valorRealBD);
                $tituloPagina = $valorRealBD; // Guardamos el nombre bonito para la vista
            } else {
                // Si inventan un slug raro en la URL, mandamos 404
                abort(404);
            }
        }

        $juegos = $query->orderBy('name', 'asc')->paginate(25);

        // Retornamos la vista pasando el título limpio para los encabezados
        return view('pagina.requisitos', [
            'juegos'    => $juegos,
            'categoria' => $tituloPagina
        ]);
    }

    /**
     * Muestra los generos de los juegos.
     */
    public function categorias($genero)
    {
        $juegos = Juego::where('genres', 'LIKE', '%' . $genero . '%')
            ->orderBy('name', 'asc')
            ->paginate(25);

        return view('pagina.requisitos', [
            'juegos' => $juegos,
            'categoria' => $genero // Mandamos solo "Acción", "Aventura", etc.
        ]);
    }

    /**
     * Muestra los FAQ
     */
    public function faq()
    {
        return view('pagina.faq');
    }

    /**
     * Muestra la vista con el formulario de sugerencias.
     */
    public function formularioSugerir()
    {
        return view('pagina.sugerir');
    }

    /**
     * Procesa la sugerencia y la envía de forma 100% anónima a Discord.
     */
    public function enviarSugerencia(Request $request)
    {
        // 1. Validamos los datos introducidos por el usuario
        $request->validate([
            'nombre_juego' => 'required|string|max:100',
            'plataforma'   => 'required|string',
            'mensaje'      => 'nullable|string|max:500',
        ]);

        // 2. Obtenemos el enlace secreto de Discord desde el archivo .env
        $webhookUrl = config('services.discord.webhook') ?? env('DISCORD_WEBHOOK_URL');

        // 3. Disparamos la tarjeta estética hacia tu servidor de Discord
        if ($webhookUrl) {
            Http::post($webhookUrl, [
                'content' => "🎮 **¡Nueva Sugerencia de Juego Recibida!** 🎮",
                'embeds' => [
                    [
                        'title' => '🕹️ ' . $request->nombre_juego,
                        'color' => 12338687, // Morado neón compatible con tus botones
                        'fields' => [
                            [
                                'name' => '💿 Formato solicitado',
                                'value' => $request->plataforma,
                                'inline' => true
                            ],
                            [
                                'name' => '💬 Detalles del usuario',
                                'value' => $request->mensaje ?? 'Sin comentarios adicionales.',
                                'inline' => false
                            ]
                        ],
                        'footer' => [
                            'text' => 'SystemaGamesISO Plataforma'
                        ],
                        'timestamp' => now()->toIso8601String()
                    ]
                ]
            ]);
        }

        // 4. Redirigimos al usuario a la biblioteca con el cartel de éxito
        return redirect()->route('pagina.biblioteca')->with('success', '¡Sugerencia enviada con éxito! Revisaremos tu juego muy pronto.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRACIÓN (GESTIÓN)
    |--------------------------------------------------------------------------
    */

    /**
     * Lista todos los juegos en el inventario con filtros y ordenamiento.
     */
    public function inventario(Request $request)
    {
        $buscar = $request->get('buscar');
        $columna = $request->get('ordenar_por', 'created_at');
        $direccion = $request->get('direccion', 'desc');

        $juegos = Juego::when($buscar, function ($query, $buscar) {
            return $query->where('name', 'like', "%{$buscar}%")
                ->orWhere('genres', 'like', "%{$buscar}%");
        })
            ->orderBy($columna, $direccion)
            ->paginate(5)
            ->withQueryString();

        $totalJuegos = Juego::count();
        $pesoTotal = Juego::all()->sum(function ($juego) {
            return (float) filter_var($juego->size, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        });

        return view('admin.inventario_juego', compact('juegos', 'totalJuegos', 'pesoTotal'));
    }

    /**
     * Guarda un nuevo juego en la base de datos.
     */
    public function store(Request $request)
    {
        $data = $this->validarYNormalizar($request);
        Juego::create($data);

        return redirect()->back()->with('success', '¡Juego guardado correctamente!');
    }

    /**
     * Muestra el formulario para editar un juego.
     */
    public function editar($id)
    {
        $juego = Juego::findOrFail($id);
        return view('admin.editar_juego', compact('juego'));
    }

    /**
     * Actualiza los datos de un juego existente.
     */
    public function actualizar(Request $request, $id)
    {
        $juego = Juego::findOrFail($id);
        $data = $this->validarYNormalizar($request);

        $juego->update($data);

        return redirect()->route('juegos.inventario')->with('success', '¡Juego actualizado!');
    }

    /**
     * Elimina un juego de la base de datos.
     */
    public function eliminar($id)
    {
        $juego = Juego::findOrFail($id);
        $juego->delete();

        return redirect()->route('juegos.inventario')->with('eliminar', 'ok');
    }

    /**
     * Edita los enlaces de descarga de los juegos.
     */
    public function guardarEnlaces(Request $request)
    {
        // 1. Validar que recibimos un ID de juego válido
        $request->validate([
            'juego_id' => 'required|exists:juegos,id',
            'links' => 'nullable|array'
        ]);

        $juegoId = $request->juego_id;

        // 2. Eliminar enlaces existentes para este juego para "sobrescribir"
        Enlace::where('juego_id', $juegoId)->delete();

        // 3. Si hay links en el request, los recorremos y guardamos
        if ($request->has('links')) {
            foreach ($request->links as $servidor => $urls) {
                foreach ($urls as $url) {
                    // Solo guardamos si el campo no está vacío
                    if (!empty($url)) {
                        Enlace::create([
                            'juego_id' => $juegoId,
                            'servidor' => $servidor, // 'mediafire' o 'mega'
                            'url'      => $url
                        ]);
                    }
                }
            }
        }

        // 2. NUEVO: Guardar Servidores Personalizados
        if ($request->has('custom_names') && $request->has('custom_links')) {
            foreach ($request->custom_names as $index => $name) {
                $url = $request->custom_links[$index];
                if (!empty($name) && !empty($url)) {
                    Enlace::create([
                        'juego_id' => $juegoId,
                        'servidor' => strtolower($name), // Guardamos el nombre que tú escribas
                        'url'      => $url
                    ]);
                }
            }
        }

        return back()->with('success', '¡Enlaces actualizados correctamente!');
    }

    public function ajustes()
    {
        // Traemos los juegos con sus enlaces para que el frontend tenga info que mostrar
        $juegos = Juego::with('enlaces')->get();
        return view('admin.ajuste_enlace', compact('juegos'));
    }

    public function buscarJuegoApi(Request $request)
    {
        $titulo = $request->query('titulo');
        $apiKey = '1e7f1e6752214d0d9eb9916790302822';

        if (!$titulo) {
            return response()->json(['error' => 'No se proporcionó un título'], 400);
        }

        // 1. Buscar juego para obtener ID e imágenes base
        $respuestaBusqueda = Http::get("https://api.rawg.io/api/games", [
            'key'       => $apiKey,
            'search'    => $titulo,
            'page_size' => 1
        ]);

        if ($respuestaBusqueda->failed() || empty($respuestaBusqueda->json()['results'])) {
            return response()->json(['error' => 'Juego no encontrado en la base de datos externa'], 404);
        }

        $juegoBase = $respuestaBusqueda->json()['results'][0];
        $idJuego = $juegoBase['id'];

        // 2. Obtener detalles a fondo (Descripción y Requisitos)
        $respuestaDetalle = Http::get("https://api.rawg.io/api/games/{$idJuego}", [
            'key' => $apiKey
        ]);

        if ($respuestaDetalle->failed()) {
            return response()->json(['error' => 'Error al obtener detalles del juego'], 500);
        }

        $datos = $respuestaDetalle->json();

        // --- PROCESAR REQUISITOS DE PC ---
        $min_os = $min_cpu = $min_ram = $min_gpu = $min_dx = $min_storage = '';
        $rec_os = $rec_cpu = $rec_ram = $rec_gpu = $rec_dx = $rec_storage = '';

        if (isset($datos['platforms'])) {
            foreach ($datos['platforms'] as $p) {
                // Buscamos específicamente la plataforma PC (id: 4 en RAWG)
                if ($p['platform']['id'] == 4 && !empty($p['requirements'])) {
                    $reqs = $p['requirements'];

                    // Mínimos
                    if (isset($reqs['minimum'])) {
                        $minText = $reqs['minimum'];
                        preg_match('/OS:\s*([^\\n]+)/i', $minText, $m);
                        $min_os = $m[1] ?? '';
                        preg_match('/Processor:\s*([^\\n]+)/i', $minText, $m);
                        $min_cpu = $m[1] ?? '';
                        preg_match('/Memory:\s*([^\\n]+)/i', $minText, $m);
                        $min_ram = $m[1] ?? '';
                        preg_match('/Graphics:\s*([^\\n]+)/i', $minText, $m);
                        $min_gpu = $m[1] ?? '';
                        preg_match('/DirectX:\s*([^\\n]+)/i', $minText, $m);
                        $min_dx = $m[1] ?? 'Version 11';
                        preg_match('/Storage:\s*([^\\n]+)/i', $minText, $m);
                        $min_storage = $m[1] ?? '';
                    }

                    // Recomendados
                    if (isset($reqs['recommended'])) {
                        $recText = $reqs['recommended'];
                        preg_match('/OS:\s*([^\\n]+)/i', $recText, $m);
                        $rec_os = $m[1] ?? '';
                        preg_match('/Processor:\s*([^\\n]+)/i', $recText, $m);
                        $rec_cpu = $m[1] ?? '';
                        preg_match('/Memory:\s*([^\\n]+)/i', $recText, $m);
                        $rec_ram = $m[1] ?? '';
                        preg_match('/Graphics:\s*([^\\n]+)/i', $recText, $m);
                        $rec_gpu = $m[1] ?? '';
                        preg_match('/DirectX:\s*([^\\n]+)/i', $recText, $m);
                        $rec_dx = $m[1] ?? 'Version 12';
                        preg_match('/Storage:\s*([^\\n]+)/i', $recText, $m);
                        $rec_storage = $m[1] ?? '';
                    }
                }
            }
        }

        // --- PROCESAR IMÁGENES ---
        $coverUrl = $datos['background_image'] ?? '';
        $screenshots = [];

        // Obtenemos capturas adicionales desde la búsqueda base si existen
        if (isset($juegoBase['short_screenshots'])) {
            foreach ($juegoBase['short_screenshots'] as $ss) {
                // Saltamos la primera porque suele ser la misma portada
                if ($ss['image'] !== $coverUrl) {
                    $screenshots[] = $ss['image'];
                }
            }
        }

        // --- TRADUCIR GÉNEROS ---
        $generosArray = array_column($datos['genres'] ?? [], 'name');
        $generosTraducidos = array_map(function ($g) {
            $traducciones = ['Action' => 'Acción', 'Adventure' => 'Aventura', 'Shooter' => 'Disparos', 'Strategy' => 'Estrategia', 'Simulation' => 'Simulación', 'RPG' => 'RPG'];
            return $traducciones[$g] ?? $g;
        }, $generosArray);

        $descripcionLimpia = strip_tags($datos['description'] ?? '');
        $descripcionLimpia = substr($descripcionLimpia, 0, 600) . '...';

        return response()->json([
            'descripcion'       => $descripcionLimpia,
            'generos'           => implode(', ', $generosTraducidos),
            'fecha_lanzamiento' => $datos['released'] ?? '',
            'idiomas'           => 'Español, Inglés, Francés, Alemán',

            // Enviamos la multimedia
            'cover_url'         => $coverUrl,
            'screenshot_1'      => $screenshots[0] ?? '',
            'screenshot_2'      => $screenshots[1] ?? '',
            'screenshot_3'      => $screenshots[2] ?? '',

            // Enviamos los requisitos procesados
            'min_os' => $min_os,
            'min_cpu' => $min_cpu,
            'min_ram' => $min_ram,
            'min_gpu' => $min_gpu,
            'min_dx' => $min_dx,
            'min_storage' => $min_storage,
            'rec_os' => $rec_os,
            'rec_cpu' => $rec_cpu,
            'rec_ram' => $rec_ram,
            'rec_gpu' => $rec_gpu,
            'rec_dx' => $rec_dx,
            'rec_storage' => $rec_storage,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTODOS PRIVADOS (AUXILIARES)
    |--------------------------------------------------------------------------
    */

    /**
     * Valida los datos y normaliza la cadena de géneros.
     * Esto evita repetir código en store() y actualizar().
     */
    private function validarYNormalizar(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'tier'          => 'required|string',
            'genres'        => 'nullable|string',
            'release_date'  => 'nullable|date',
            'cover_url'     => 'nullable|url',
            'trailer_url'   => 'nullable|url',
            'screenshots'   => 'nullable|array',
            'screenshots.*' => 'nullable|url',
        ]);

        $data = $request->all();

        if ($request->filled('genres')) {
            $tagsLimpios = array_map('trim', explode(',', $request->genres));
            $data['genres'] = implode(', ', $tagsLimpios);
        }

        return $data;
    }
}
