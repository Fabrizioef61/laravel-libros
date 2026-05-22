<h1>Lista de usuarios</h1>

<ul>
    @foreach ($usuarios as $usuario)
        <li>
            <a href="/usuarios/{{ $usuario->id }}">
                {{ $usuario->name }} ({{ $usuario->email }})
            </a>
        </li>
    @endforeach
</ul>
