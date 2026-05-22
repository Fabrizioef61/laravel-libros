<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Libro;

class Valoracion extends Model
{
    protected $fillable = [
        'user_id',
        'libro_id',
        'puntuacion',
        'comentario',
    ];

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
