<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Juego;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configuración de paginación existente
        Paginator::useBootstrapFour();

        // --- LÓGICA DINÁMICA PARA EL HEADER ---
        // Esto comparte la variable $categoriasMenu con la vista del header automáticamente
        View::composer('pagina.header', function ($view) {
            // Obtenemos todos los géneros de la base de datos
            $todosLosGenerosRaw = Juego::pluck('genres')->toArray();

            // Procesamos la colección: separamos por comas, limpiamos espacios y quitamos duplicados
            $generosUnicos = collect($todosLosGenerosRaw)
                ->flatMap(function ($item) {
                    return explode(',', $item); 
                })
                ->map(fn($genero) => trim($genero))
                ->unique() 
                ->sort() 
                ->filter();

            // Pasamos la variable a la vista
            $view->with('categoriasMenu', $generosUnicos);
        });
    }
}