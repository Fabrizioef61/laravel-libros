<h1>Nueva valoración</h1>

@if($errors->any())

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

@endif

<form method="POST">

    @csrf

    <div>
        <label>Puntuación</label>

        <input type="number"
               name="puntuacion"
               min="1"
               max="5">
    </div>

    <div>
        <label>Comentario</label>

        <textarea name="comentario"></textarea>
    </div>

    <button type="submit">
        Guardar
    </button>

</form>