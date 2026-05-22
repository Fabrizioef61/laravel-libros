<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Valoracion;
use Illuminate\Support\Facades\Auth;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::all();

        return view('libros.index', compact('libros'));
    }

public function show($id)
{
    $libro = Libro::findOrFail($id);

    return view('libros.show', compact('libro'));
}

public function createValoracion($id)
{
    $libro = Libro::findOrFail($id);

    return view('valoraciones.create', compact('libro'));
}

public function storeValoracion(StoreValoracionRequest $request, $id)
{
    Valoracion::create([
        'user_id' => Auth::id(),
        'libro_id' => $id,
        'puntuacion' => $request->puntuacion,
        'comentario' => $request->comentario
    ]);

    return redirect('/libros/' . $id);
}
}
