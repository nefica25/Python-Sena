<?php

namespace App\Support;

use App\Models\Aprendiz;

/**
 * Calcula los puntos de un aprendiz: la mejor entrega de cada ejercicio más el quiz de cada día.
 */
class Puntaje
{
    public static function de(Aprendiz $aprendiz): array
    {
        $mejores = $aprendiz->entregas()
            ->selectRaw('ejercicio, MAX(puntos) as mejor, COUNT(*) as intentos')
            ->groupBy('ejercicio')
            ->get()
            ->keyBy('ejercicio');

        $quizzes = $aprendiz->quizIntentos()->get()->keyBy('dia');

        $porDia = [];
        $total = 0;
        foreach (Curso::dias() as $dia) {
            $n = (int) $dia['numero'];
            $ejercicios = [];
            $suma = 0;
            foreach ($dia['ejercicios'] as $ej) {
                $fila = $mejores->get($ej['codigo']);
                $mejor = $fila ? (int) $fila->mejor : null;
                $ejercicios[$ej['codigo']] = [
                    'mejor' => $mejor,
                    'intentos' => $fila ? (int) $fila->intentos : 0,
                ];
                $suma += $mejor ?? 0;
            }
            $quiz = $quizzes->get($n);
            $puntosQuiz = $quiz ? (int) $quiz->puntos : 0;
            $suma += $puntosQuiz;
            $porDia[$n] = [
                'ejercicios' => $ejercicios,
                'quiz' => $quiz ? ['correctas' => (int) $quiz->correctas, 'puntos' => $puntosQuiz, 'total' => count($dia['quiz'])] : null,
                'puntos' => $suma,
                'maximo' => Curso::puntosDia($dia),
            ];
            $total += $suma;
        }

        return [
            'por_dia' => $porDia,
            'total' => $total,
            'maximo' => Curso::puntosMaximos(),
            'aprobacion' => Curso::puntosAprobacion(),
            'aprobado' => $total >= Curso::puntosAprobacion(),
        ];
    }
}
