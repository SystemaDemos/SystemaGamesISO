<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Juego;
use Illuminate\Support\Str;

class JuegoSeeder extends Seeder
{
    public function run(): void
    {
        $generos = ['Acción', 'Aventura', 'RPG', 'Shooter', 'Terror', 'Deportes', 'Estrategia'];
        $formatos = ['ISO / Digital', 'Portable', 'Instalador EXE'];
        $tiers = ['Altos Recursos', 'Medios Recursos', 'Bajos Recursos'];

        for ($i = 1; $i <= 150; $i++) {
            Juego::create([
                'name' => 'Juego de Prueba ' . $i,
                'description' => 'Esta es una descripción generada automáticamente para el juego número ' . $i . '.',
                'tier' => $tiers[array_rand($tiers)],
                'genres' => $generos[array_rand($generos)] . ', ' . $generos[array_rand($generos)],
                'languages' => 'Español, Inglés',
                'size' => rand(5, 100) . ' GB',
                'format' => $formatos[array_rand($formatos)],
                'release_date' => now()->subDays(rand(1, 3000)),
                // Imágenes de stock reales (Unsplash tiene una API de fotos aleatorias)
                'cover_url' => 'https://picsum.photos/seed/' . Str::random(10) . '/400/600',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'screenshots' => [
                    'https://picsum.photos/seed/' . Str::random(10) . '/1280/720',
                    'https://picsum.photos/seed/' . Str::random(10) . '/1280/720',
                    'https://picsum.photos/seed/' . Str::random(10) . '/1280/720'
                ],
                'min_os' => 'Windows 10',
                'min_cpu' => 'Intel i5',
                'min_ram' => '8 GB',
                'min_gpu' => 'GTX 1050',
                'min_dx' => '12',
                'min_storage' => '50 GB',
                'rec_os' => 'Windows 11',
                'rec_cpu' => 'Intel i7',
                'rec_ram' => '16 GB',
                'rec_gpu' => 'RTX 3060',
                'rec_dx' => '12',
                'rec_storage' => '50 GB',
            ]);
        }
    }
}