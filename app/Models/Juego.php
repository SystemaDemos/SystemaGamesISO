<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juego extends Model
{

    // Nombre de la tabla (solo si es diferente al plural del modelo)
    protected $table = 'juegos';

    protected $fillable = [
        'name',
        'description',
        'tier',
        'genres',
        'languages',
        'size',
        'slug',
        'format',
        'release_date',
        'min_os',
        'min_cpu',
        'min_ram',
        'min_gpu',
        'min_dx',
        'min_storage',
        'rec_os',
        'rec_cpu',
        'rec_ram',
        'rec_gpu',
        'rec_dx',
        'rec_storage',
        'cover_url',
        'trailer_url',
        'screenshots'
    ];

    // Si decides guardar los screenshots o géneros como array
    protected $casts = [
        'screenshots' => 'array',
        'release_date' => 'date',
    ];

    public function enlaces()
    {
        return $this->hasMany(Enlace::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($juego) {
            // Esto genera "juego-de-prueba-1" automáticamente
            $juego->slug = \Illuminate\Support\Str::slug($juego->name);
        });

        // Añade esto para que si cambias el nombre en el admin, el slug se actualice
        static::updating(function ($juego) {
            $juego->slug = \Illuminate\Support\Str::slug($juego->name);
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
