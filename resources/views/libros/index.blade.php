<h1>Listado de Libros</h1>

@foreach($libros as $libro)

    <div>
        <a href="/libros/{{ $libro->id }}">
            {{ $libro->titulo }}
        </a>

        <p>{{ $libro->editorial }}</p>

        <p>{{ $libro->genero }}</p>

        <p>{{ $libro->precio }} €</p>

    </div>

@endforeach