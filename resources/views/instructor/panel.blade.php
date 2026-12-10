@extends('layouts.app')

@section('titulo', 'Panel del instructor')

@section('usuario')
    @include('instructor._usuario')
@endsection

@section('contenido')
@php
    $aprobados = $filas->where('puntaje.aprobado', true)->count();
    $promedio = $filas->count() ? round($filas->avg('puntaje.total')) : 0;
@endphp
<main class="envoltura panel">
    <h1>Panel del instructor</h1>

    <div class="metricas">
        <div><b>{{ $filas->count() }}</b>aprendices{{ $ficha !== '' ? ' en la ficha '.$ficha : '' }}</div>
        <div><b>{{ $aprobados }}</b>ya aprobaron (≥ {{ $aprobacion }} pts)</div>
        <div><b>{{ $promedio }}</b>puntos en promedio, de {{ $maximo }}</div>
        <div><b>{{ $entregasHoy }}</b>entregas hoy</div>
    </div>

    <section class="tarjeta" style="margin-bottom:20px">
        <h3 style="margin-bottom:10px">Días habilitados para los aprendices</h3>
        <form method="POST" action="{{ route('instructor.dias') }}" class="fila-herr" style="margin:0">
            @csrf
            <div class="dias-check">
                @foreach ($dias as $d)
                    <label><input type="checkbox" name="dias[]" value="{{ $d['numero'] }}" @checked(in_array((int) $d['numero'], $diasHabilitados, true))> Día {{ $d['numero'] }} · {{ $d['titulo'] }}</label>
                @endforeach
            </div>
            <button class="boton" type="submit">Guardar</button>
        </form>
    </section>

    <div class="fila-herr">
        <form method="GET" action="{{ route('instructor.panel') }}">
            <div><label for="buscar">Buscar</label><input type="search" id="buscar" name="buscar" value="{{ $buscar }}" placeholder="Nombre o documento"></div>
            <div><label for="ficha">Ficha</label>
                <select id="ficha" name="ficha">
                    <option value="">Todas</option>
                    @foreach ($fichas as $f)<option value="{{ $f }}" @selected($f === $ficha)>{{ $f }}</option>@endforeach
                </select>
            </div>
            <button class="boton borde" type="submit">Filtrar</button>
        </form>
        <span style="flex:1"></span>
        <a class="boton borde" href="{{ route('instructor.exportar') }}">Exportar puntajes (Excel CSV)</a>
        <a class="boton borde" href="{{ route('instructor.zip') }}">Descargar todas las entregas (.zip)</a>
    </div>

    <div class="tabla">
        <table>
            <thead>
            <tr>
                <th>Aprendiz</th><th>Documento</th><th>Ficha</th>
                @foreach ($dias as $d)<th class="num">Día {{ $d['numero'] }}</th>@endforeach
                <th class="num">Total</th><th>Estado</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($filas as $fila)
                @php
                    $a = $fila['aprendiz'];
                    $p = $fila['puntaje'];
                @endphp
                <tr>
                    <td><a href="{{ route('instructor.aprendiz', $a) }}">{{ $a->nombre }}</a></td>
                    <td>{{ $a->documento }}</td>
                    <td>{{ $a->ficha }}</td>
                    @foreach ($dias as $d)<td class="num">{{ $p['por_dia'][$d['numero']]['puntos'] }}</td>@endforeach
                    <td class="num"><b>{{ $p['total'] }}</b>/{{ $p['maximo'] }}</td>
                    <td>@if ($p['aprobado'])<span class="estado-aprob">Aprobado</span>@else<span class="estado-proc">En proceso</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="{{ 5 + count($dias) }}">Todavía no hay aprendices. Comparte la dirección de la plataforma para que ingresen con su nombre y documento.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="ayuda">Cada día vale 40 puntos: 3 ejercicios de 10 puntos y un quiz de 5 preguntas de 2 puntos. De cada ejercicio cuenta la mejor entrega.</p>
</main>
@endsection
