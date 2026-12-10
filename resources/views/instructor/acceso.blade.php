@extends('layouts.app')

@section('titulo', 'Panel del instructor')

@section('contenido')
<main class="envoltura" style="max-width:520px;padding-top:40px;padding-bottom:40px">
    <section class="tarjeta">
        <h1 style="font-size:30px;margin-bottom:14px">Panel del instructor</h1>
        @if ($sinClave)
            <div class="aviso">Falta definir <code>INSTRUCTOR_PASSWORD</code> en el archivo <code>.env</code> del servidor. Sin ella nadie puede entrar al panel.</div>
        @endif
        <form method="POST" action="{{ route('instructor.ingresar') }}">
            @csrf
            <div style="margin-bottom:16px">
                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" autocomplete="current-password" required>
                @error('clave')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button class="boton" type="submit" style="width:100%">Entrar</button>
        </form>
        <p class="ayuda" style="margin-top:16px"><a href="{{ route('acceso') }}">Volver al ingreso de aprendices</a></p>
    </section>
</main>
@endsection
