<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enlace extends Model
{
    // Definimos la tabla si el nombre no es el plural automático (opcional)
    protected $table = 'enlaces'; 

    // Campos que permitimos llenar desde el formulario
    protected $fillable = ['url', 'servidor', 'juego_id']; 

    // Relación: Un enlace pertenece a un Juego
    public function juego()
    {
        return $this->belongsTo(Juego::class);
    }
}