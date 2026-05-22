<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Valoracion;

class Libro extends Model
{
    protected $fillable = [
    'titulo',
    'autor_id',
    'genero',
    'editorial',
    'paginas',
    'anio',
    'precio'
];

    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class);
    }
}
