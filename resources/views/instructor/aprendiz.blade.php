@extends('layouts.app')

@section('titulo', $aprendiz->nombre)

@section('usuario')
    @include('instructor._usuario')
@endsection

@section('contenido')
<main class="envoltura panel">
    <p><a href="{{ route('instructor.panel') }}">← Volver al panel</a></p>
    <h1>{{ $aprendiz->nombre }}</h1>
    <p class="ayuda">Documento {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif · Último ingreso: {{ $aprendiz->ultimo_ingreso?->format('d/m/Y g:i a') ?? 'sin registro' }}</p>

    <div class="metricas">
        <div><b>{{ $puntaje['total'] }}/{{ $puntaje['maximo'] }}</b>puntos totales</div>
        <div><b>{{ $puntaje['aprobado'] ? 'Aprobado' : 'En proceso' }}</b>aprobación con {{ $puntaje['aprobacion'] }} puntos</div>
    </div>

    @foreach ($dias as $d)
        @php($pd = $puntaje['por_dia'][$d['numero']])
        <section style="margin-top:28px">
            <h2 style="font-size:24px">Día {{ $d['numero'] }} · {{ $d['titulo'] }} <span class="ayuda" style="font-size:16px;font-weight:600">{{ $pd['puntos'] }}/{{ $pd['maximo'] }} puntos</span></h2>
            <div class="tabla" style="margin-top:12px">
                <table>
                    <thead><tr><th>Ejercicio</th><th>Fecha</th><th class="num">Pruebas</th><th class="num">Puntos</th><th>Archivo</th></tr></thead>
                    <tbody>
                    @foreach ($d['ejercicios'] as $ej)
                        @forelse (($entregas[$ej['codigo']] ?? collect()) as $e)
                            <tr>
                                <td>@if($loop->first)<b>{{ $ej['nivel'] }}:</b> {{ $ej['titulo'] }}@endif</td>
                                <td>{{ $e->created_at->format('d/m/Y g:i a') }}</td>
                                <td class="num">{{ $e->aprobadas }}/{{ $e->total_pruebas }}</td>
                                <td class="num">{{ $e->puntos }}</td>
                                <td><a href="{{ route('instructor.entrega', $e) }}">Ver código</a> · <a href="{{ route('instructor.entrega.descargar', $e) }}">Descargar .py</a></td>
                            </tr>
                        @empty
                            <tr><td><b>{{ $ej['nivel'] }}:</b> {{ $ej['titulo'] }}</td><td colspan="4" class="ayuda">Sin entregas</td></tr>
                        @endforelse
                    @endforeach
                    <tr>
                        <td><b>Quiz</b></td>
                        @if ($q = $quizzes->get($d['numero']))
                            <td>{{ $q->created_at->format('d/m/Y g:i a') }}</td>
                            <td class="num">{{ $q->correctas }}/{{ count($d['quiz']) }}</td>
                            <td class="num">{{ $q->puntos }}</td>
                            <td>
                                <form method="POST" action="{{ route('instructor.quiz.reiniciar', [$aprendiz, $d['numero']]) }}" onsubmit="return confirm('¿Reiniciar el quiz del día {{ $d['numero'] }}? El aprendiz podrá responderlo otra vez.')">
                                    @csrf<button class="boton peligro" type="submit" style="min-height:36px;padding:6px 12px">Reiniciar quiz</button>
                                </form>
                            </td>
                        @else
                            <td colspan="4" class="ayuda">Sin responder</td>
                        @endif
                    </tr>
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
</main>
@endsection
