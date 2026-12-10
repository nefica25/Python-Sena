@extends('layouts.app')

@section('titulo', 'Mis ejercicios')

@section('usuario')
    <div class="usuario">
        <span>{{ $aprendiz->nombre }}<br><small style="color:#e3eef8">Doc. {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif</small></span>
        <form method="POST" action="{{ route('salir') }}">@csrf<button class="boton claro" type="submit">Salir</button></form>
    </div>
@endsection

@section('contenido')
<section class="resumen" aria-label="Tus puntos">
    <div class="envoltura">
        <div>
            <div class="cifra" id="total-puntos">{{ $puntaje['total'] }} <small>de {{ $puntaje['maximo'] }} puntos</small></div>
            <div class="barra" aria-hidden="true">
                <div class="lleno" id="barra-lleno" style="width: {{ min(100, round(100 * $puntaje['total'] / max(1, $puntaje['maximo']))) }}%"></div>
                <div class="meta" style="left: {{ round(100 * $puntaje['aprobacion'] / max(1, $puntaje['maximo'])) }}%"><span>Aprobación: {{ $puntaje['aprobacion'] }}</span></div>
            </div>
        </div>
        <div class="acciones">
            <a class="boton amarillo" id="boton-certificado" href="{{ route('certificado') }}" @if(! $puntaje['aprobado']) hidden @endif>Descargar PDF de felicitaciones</a>
            <span class="ayuda" id="faltan" @if($puntaje['aprobado']) hidden @endif>Te faltan <b id="faltan-n">{{ max(0, $puntaje['aprobacion'] - $puntaje['total']) }}</b> puntos para aprobar el curso.</span>
        </div>
    </div>
</section>

<main class="envoltura">
    <nav class="pestanas" id="pestanas" aria-label="Días del curso"></nav>
    <div id="dia"></div>
</main>

<script id="datos-plataforma" type="application/json">@json($datosCliente)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/plataforma.js') }}?v=1"></script>
@endpush
