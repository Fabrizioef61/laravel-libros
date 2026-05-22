<h1>Crear usuario</h1>

<form method="POST" action="/usuarios">
    @csrf
    <p>Nombre: <input name="name"></p>
    <p>Email: <input name="email"></p>
    <p>Password: <input type="password" name="password"></p>

    <button>Guardar</button>
</form>

<a href="/usuarios">Volver</a>