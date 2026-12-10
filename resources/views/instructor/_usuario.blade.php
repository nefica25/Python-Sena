<div class="usuario">
    <a class="boton claro" href="{{ route('inicio') }}">Dashboard</a>
    <a class="boton claro" href="{{ route('instructor.panel') }}">Panel de notas</a>
    <form method="POST" action="{{ route('instructor.salir') }}">@csrf<button class="boton claro" type="submit">Salir</button></form>
</div>
