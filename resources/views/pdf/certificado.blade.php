<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #13263b; }
    .hoja { position: absolute; top: 28px; left: 28px; right: 28px; bottom: 28px; border: 6px solid #3776ab; }
    .franja { position: absolute; top: 0; left: 0; right: 0; height: 14px; background: #ffd43b; }
    .contenido { text-align: center; padding: 46px 70px 0; }
    .logo { width: 96px; height: 96px; }
    .centro { font-size: 13px; color: #3776ab; font-weight: bold; margin-top: 8px; letter-spacing: .5px; }
    .red { font-size: 11px; color: #566372; margin-top: 2px; }
    h1 { font-size: 46px; color: #3776ab; margin: 22px 0 4px; }
    .sub { font-size: 16px; color: #566372; margin: 0; }
    .nombre { font-size: 32px; font-weight: bold; margin: 10px 0 2px; }
    .doc { font-size: 13px; color: #566372; margin: 0; }
    .texto { font-size: 17px; line-height: 1.5; margin: 18px auto 0; width: 80%; }
    .puntos { display: inline-block; margin-top: 16px; background: #ffd43b; color: #13263b; font-weight: bold; font-size: 15px; padding: 6px 18px; border-radius: 16px; }
    .firmas { width: 82%; margin: 40px auto 0; border-collapse: collapse; }
    .firmas td { width: 50%; text-align: center; font-size: 12px; color: #566372; padding: 0 30px; vertical-align: top; }
    .firmas .linea { border-top: 1px solid #13263b; margin-bottom: 6px; }
    .firmas b { color: #13263b; font-size: 13px; }
    .nota { text-align: center; font-size: 9px; color: #8a96a3; margin-top: 22px; }
</style>
</head>
<body>
<div class="hoja">
    <div class="franja"></div>
    <div class="contenido">
        @if ($logo)<img class="logo" src="{{ $logo }}" alt="SENA">@endif
        <div class="centro">{{ $curso['centro'] }}</div>
        <div class="red">Red: {{ $curso['red'] }}</div>
        <h1>¡Felicitaciones!</h1>
        <p class="nombre">{{ $aprendiz->nombre }}</p>
        <p class="doc">Documento {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif</p>
        <p class="texto">Has aprobado la evaluación del curso <b>{{ $curso['curso'] }}</b> ({{ $curso['horas'] }} horas): variables, decisiones y ciclos, listas y funciones, archivos y manejo de errores, y consumo de APIs con Python y Postman.</p>
        <span class="puntos">{{ $puntaje['total'] }} de {{ $puntaje['maximo'] }} puntos</span>
        <table class="firmas">
            <tr>
                <td><div class="linea"></div><b>{{ $curso['instructor'] }}</b><br>Instructor</td>
                <td><div class="linea"></div><b>{{ $fecha }}</b><br>Fecha de aprobación</td>
            </tr>
        </table>
        <div class="nota">Constancia generada por la plataforma del curso. No reemplaza la certificación oficial del SENA.</div>
    </div>
</div>
</body>
</html>
