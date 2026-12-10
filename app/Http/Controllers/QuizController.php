<?php

namespace App\Http\Controllers;

use App\Models\QuizIntento;
use App\Support\Curso;
use App\Support\Puntaje;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function guardar(Request $request, int $dia)
    {
        $aprendiz = $request->attributes->get('aprendiz');
        $datosDia = Curso::dia($dia);
        if (! $datosDia) {
            return response()->json(['mensaje' => 'Ese día no existe.'], 404);
        }
        if (! Curso::diaHabilitado($dia)) {
            return response()->json(['mensaje' => 'Este día todavía no está habilitado.'], 403);
        }
        if (QuizIntento::where('aprendiz_id', $aprendiz->id)->where('dia', $dia)->exists()) {
            return response()->json(['mensaje' => 'Ya respondiste el quiz de este día.'], 409);
        }

        $preguntas = $datosDia['quiz'];
        $respuestas = $request->input('respuestas');
        if (! is_array($respuestas) || count($respuestas) !== count($preguntas)) {
            return response()->json(['mensaje' => 'Responde todas las preguntas antes de enviar.'], 422);
        }

        $correctas = 0;
        $revision = [];
        foreach ($preguntas as $i => $pregunta) {
            $elegida = is_numeric($respuestas[$i] ?? null) ? (int) $respuestas[$i] : -1;
            $ok = $elegida === (int) $pregunta['respuesta'];
            $correctas += $ok ? 1 : 0;
            $revision[] = ['elegida' => $elegida, 'correcta' => (int) $pregunta['respuesta'], 'ok' => $ok];
        }
        $puntos = $correctas * Curso::puntosPorPregunta();

        QuizIntento::create([
            'aprendiz_id' => $aprendiz->id,
            'dia' => $dia,
            'respuestas' => array_map(fn ($r) => $r['elegida'], $revision),
            'correctas' => $correctas,
            'puntos' => $puntos,
        ]);

        return response()->json([
            'mensaje' => "Quiz enviado: {$correctas} de ".count($preguntas)." correctas, {$puntos} puntos.",
            'revision' => $revision,
            'puntaje' => Puntaje::de($aprendiz),
        ]);
    }
}
