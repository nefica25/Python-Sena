@extends('layouts.app')

@section('titulo', 'Ingresar')

@section('usuario')
    <div class="usuario"><a class="boton claro" href="{{ route('inicio') }}">← Volver al dashboard</a></div>
@endsection

@section('contenido')
<main class="envoltura acceso">
    <section>
        <h1>Ingresar a la plataforma</h1>
        <p style="font-size:18px;color:var(--gris);max-width:52ch">Los aprendices entregan aquí los ejercicios de cada día: la plataforma prueba el programa, muestra qué pasó en cada prueba y va sumando puntos.</p>
        <ol class="pasos">
            <li><span class="n">1</span><div><b>Escribe tu programa en Visual Studio Code</b><br>Guárdalo con la extensión <code>.py</code> y pruébalo en la terminal.</div></li>
            <li><span class="n">2</span><div><b>Súbelo al ejercicio del día</b><br>Cada ejercicio vale hasta 10 puntos. Puedes intentar las veces que quieras: queda tu mejor puntaje.</div></li>
            <li><span class="n">3</span><div><b>Responde el quiz del día</b><br>Una sola oportunidad, 2 puntos por respuesta correcta.</div></li>
            <li><span class="n">4</span><div><b>Descarga tu PDF de felicitaciones</b><br>Cuando alcances 140 de 200 puntos.</div></li>
        </ol>
    </section>

    <div style="display:grid;gap:20px">
        <section class="tarjeta" aria-labelledby="titulo-aprendiz">
            <h2 id="titulo-aprendiz" style="margin-bottom:4px">Soy aprendiz</h2>
            <p class="ayuda" style="margin:0 0 16px">Tu usuario es tu número de documento. No necesitas contraseña.</p>
            <form method="POST" action="{{ route('ingresar') }}" novalidate>
                @csrf
                <div>
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" autocomplete="name" required maxlength="120">
                    @error('nombre')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="documento">Número de documento</label>
                    <input type="text" id="documento" name="documento" value="{{ old('documento') }}" inputmode="numeric" autocomplete="off" required maxlength="15">
                    @error('documento')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="ficha">Número de ficha <span style="font-weight:400;color:var(--gris)">(opcional)</span></label>
                    <input type="text" id="ficha" name="ficha" value="{{ old('ficha') }}" inputmode="numeric" maxlength="12">
                    @error('ficha')<div class="error">{{ $message }}</div>@enderror
                </div>
                <button class="boton" type="submit" style="width:100%">Ingresar como aprendiz</button>
            </form>
        </section>

        <section class="tarjeta" aria-labelledby="titulo-instructor" style="background:var(--suave)">
            <h2 id="titulo-instructor" style="margin-bottom:4px;font-size:22px">Soy instructor</h2>
            <p class="ayuda" style="margin:0 0 12px">Ves las entregas, el código y las notas de todos los aprendices.</p>
            <form method="POST" action="{{ route('instructor.ingresar') }}">
                @csrf
                <div>
                    <label for="clave">Contraseña del instructor</label>
                    <input type="password" id="clave" name="clave" autocomplete="current-password" required>
                    @error('clave')<div class="error">{{ $message }}</div>@enderror
                </div>
                <button class="boton amarillo" type="submit" style="width:100%">Ingresar como instructor</button>
            </form>
        </section>
    </div>
</main>
@endsection
