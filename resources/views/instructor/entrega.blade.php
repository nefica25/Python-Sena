@extends('layouts.app')

@section('titulo', 'Entrega')

@section('usuario')
    @include('instructor._usuario')
@endsection

@section('contenido')
<main class="envoltura panel">
    <p><a href="{{ route('instructor.aprendiz', $entrega->aprendiz) }}">← {{ $entrega->aprendiz->nombre }}</a></p>
    <h1 style="font-size:30px">{{ $ejercicio['titulo'] ?? $entrega->ejercicio }}</h1>
    <p class="ayuda">Día {{ $ejercicio['dia'] ?? '' }} · {{ $ejercicio['nivel'] ?? '' }} · Entregado el {{ $entrega->created_at->format('d/m/Y g:i a') }} · Archivo original: {{ $entrega->nombre_original }}</p>
    <div class="metricas">
        <div><b>{{ $entrega->aprobadas }}/{{ $entrega->total_pruebas }}</b>pruebas superadas</div>
        <div><b>{{ $entrega->puntos }}</b>puntos</div>
    </div>
    @if ($entrega->detalle)
        <ul class="resultados" style="margin-bottom:20px">
            @foreach ($entrega->detalle as $r)
                <li class="{{ ($r['ok'] ?? false) ? 'ok' : 'mal' }}">
                    <b>{{ ($r['ok'] ?? false) ? '✔' : '✘' }} {{ $r['nombre'] ?? 'Prueba' }}</b>
                    @if (! empty($r['fallas']))<ul>@foreach ((array) $r['fallas'] as $f)<li>{{ $f }}</li>@endforeach</ul>@endif
                </li>
            @endforeach
        </ul>
    @endif
    <p><a class="boton borde" href="{{ route('instructor.entrega.descargar', $entrega) }}">Descargar .py</a></p>
    @if ($codigo !== null)
        <pre class="codigo-entrega">{{ $codigo }}</pre>
    @else
        <div class="aviso">El archivo ya no está en el servidor.</div>
    @endif
</main>
@endsection
