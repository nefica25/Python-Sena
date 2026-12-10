<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Python desde cero') · SENA</title>
    <link rel="icon" href="{{ asset('img/logo-sena.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/plataforma.css') }}?v=1">
</head>
<body>
<header class="cabecera">
    <div class="envoltura">
        <a href="{{ route('inicio') }}" title="Ir al dashboard del curso"><img src="{{ asset('img/logo-sena.png') }}" alt="Logo del SENA · ir al dashboard"></a>
        <div class="inst">
            <b>Centro de Gestión y Desarrollo Agroindustrial de Arauca</b>
            <span>Python desde cero · Instructor: Néstor Figueroa Cardona</span>
            <span>Red: Informática, Diseño y Desarrollo de Software</span>
        </div>
        @yield('usuario')
    </div>
</header>

@if (session('aviso'))
    <div class="envoltura"><div class="aviso" role="status">{{ session('aviso') }}</div></div>
@endif

@yield('contenido')

<footer class="envoltura pie">
    Plataforma del curso Python desde cero · SENA Arauca. Tus programas se prueban en tu propio navegador; el instructor ve los archivos que entregas.
</footer>
@stack('scripts')
</body>
</html>
