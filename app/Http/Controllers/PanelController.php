<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Juego;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class PanelController extends Controller
{
    public function index()
    {
        // 1. Contar el total de juegos en el sistema
        $totalJuegos = Juego::count();

        // 2. Simulación de métricas (puedes conectarlo a una tabla de analíticas si la creas luego)
        $visualizaciones = 45820;
        $clicsDescarga = 8912;

        // 3. Distribución por Géneros Dinámica
        // Como guardas los géneros como string (ej: "Acción, Aventura"), usaremos lógica de base de datos
        // Nota: Esto asume un conteo básico. Si usas SQLite, la separación estricta por comas requiere colecciones:
        $todosLosJuegos = Juego::select('genres')->get();
        $generosContados = [];

        // --- LÓGICA REAL PARA EL ESTADO DEL SISTEMA ---
        $rutaLog = storage_path('logs/laravel.log');
        $sistemaEstado = 'Óptimo';
        $sistemaDetalle = 'Sin alertas de errores';

        if (file_exists($rutaLog) && filesize($rutaLog) > 0) {
            // Leemos las líneas del archivo
            $lineas = file($rutaLog);
            // Tomamos las últimas 15 líneas para ver lo más reciente que ha pasado
            $ultimasLineas = array_slice($lineas, -15);
            $textoReciente = implode("", $ultimasLineas);

            // Obtenemos la fecha de hoy según el formato de Laravel (Año-Mes-Día)
            $fechaHoy = date('Y-m-d');

            // Comprobamos si en lo último registrado aparece un error con la fecha de hoy
            if (str_contains($textoReciente, $fechaHoy) && (str_contains($textoReciente, '.ERROR') || str_contains($textoReciente, '.CRITICAL'))) {
                $sistemaEstado = 'Atención';
                $sistemaDetalle = 'Errores registrados hoy';
            }
        }

        foreach ($todosLosJuegos as $juego) {
            // Limpiamos espacios y dividimos por comas
            $listaGeneros = array_map('trim', explode(',', $juego->genres));
            foreach ($listaGeneros as $genero) {
                if (!empty($genero)) {
                    $generosContados[$genero] = ($generosContados[$genero] ?? 0) + 1;
                }
            }
        }

        // Ordenamos los géneros de mayor a menor cantidad de juegos
        arsort($generosContados);
        // Tomamos los 5 principales para no saturar el panel
        $topGeneros = array_slice($generosContados, 0, 5, true);

        return view('admin.index', compact('totalJuegos', 'visualizaciones', 'clicsDescarga', 'topGeneros', 'sistemaEstado', 'sistemaDetalle'));
    }

    // Funciones de mantenimiento para los botones
    public function purgarCache()
    {
        try {
            Artisan::call('optimize:clear');
            return redirect()->back()->with('success', '¡Caché del sistema purgada correctamente!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al purgar la caché: ' . $e->getMessage());
        }
    }

    public function respaldarBaseDatos()
    {
        try {
            $directorioBackup = storage_path('app/backups');
            if (!file_exists($directorioBackup)) {
                mkdir($directorioBackup, 0755, true);
            }

            $nombreArchivo = 'backup_' . date('Y-m-d_H-i') . '.sql';
            $rutaDestino = $directorioBackup . '/' . $nombreArchivo;

            $host = env('DB_HOST', '127.0.0.1');
            $port = env('DB_PORT', '3306');
            $database = env('DB_DATABASE', 'systema');
            $username = env('DB_USERNAME', 'root');
            $password = env('DB_PASSWORD', '');

            $cmd = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s 2>&1',
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($rutaDestino)
            );

            exec($cmd, $salida, $codigoRetorno);

            if ($codigoRetorno !== 0) {
                throw new \Exception('mysqldump falló: ' . implode("\n", $salida));
            }

            return redirect()->back()->with('success', '¡Base de datos respaldada con éxito en almacenamiento!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Fallo en el respaldo: ' . $e->getMessage());
        }
    }

    public function verLogs()
    {
        $rutaLog = storage_path('logs/laravel.log');
        $contenidoLogs = "";

        if (File::exists($rutaLog)) {
            // Leemos el archivo completo
            $lineas = file($rutaLog);

            // Tomamos solo las últimas 100 líneas (las más recientes) y las invertimos para ver lo más nuevo primero
            $ultimasLineas = array_reverse(array_slice($lineas, -100));

            $contenidoLogs = implode("", $ultimasLineas);
        } else {
            $contenidoLogs = "No se encontraron registros de errores actuales. ¡Todo marcha perfecto!";
        }

        return view('admin.logs', compact('contenidoLogs'));
    }
}
