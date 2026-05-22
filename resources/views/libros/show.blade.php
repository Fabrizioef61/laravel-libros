<h1>{{ $libro->titulo }}</h1>

<p>{{ $libro->genero }}</p>

<p>{{ $libro->editorial }}</p>

<hr>

<h2>Comentarios</h2>

@foreach($libro->valoraciones as $valoracion)

    <div>

        <strong>
            {{ $valoracion->user->name }}
        </strong>

        <p>
            {{ $valoracion->comentario }}
        </p>

        <p>
            {{ $valoracion->puntuacion }}/5
        </p>

    </div>

    <hr>

@endforeach

<h2>Nueva valoración</h2>

<form method="POST"
      action="/libros/{{ $libro->id }}/valoraciones">

    @csrf

    <textarea name="comentario"></textarea>

    <br><br>

    <select name="puntuacion">

        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>

    </select>

    <br><br>

    <button type="submit">
        Guardar valoración
    </button>

</form>