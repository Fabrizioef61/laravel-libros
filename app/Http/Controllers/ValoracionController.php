<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Valoracion;

class ValoracionController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'comentario' => 'required|min:3',
            'puntuacion' => 'required|integer|min:1|max:5',
        ]);

        Valoracion::create([
            'comentario' => $request->comentario,
            'puntuacion' => $request->puntuacion,
            'user_id' => auth()->id(),
            'libro_id' => $id,
        ]);

        return redirect()->back();
    }
}
