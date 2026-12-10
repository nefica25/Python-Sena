<?php

namespace App\Support;

use App\Models\Ajuste;
use RuntimeException;

/**
 * Lee el contenido del curso (días, ejercicios, pruebas y quizzes) desde resources/curso/curso.json.
 */
class Curso
{
    private static ?array $datos = null;

    public static function datos(): array
    {
        if (self::$datos === null) {
            $json = file_get_contents(config('curso.archivo'));
            $datos = json_decode($json, true);
            if (! is_array($datos)) {
                throw new RuntimeException('El archivo curso.json no es válido.');
            }
            self::$datos = $datos;
        }

        return self::$datos;
    }

    public static function dias(): array
    {
        return self::datos()['dias'];
    }

    public static function dia(int $numero): ?array
    {
        foreach (self::dias() as $dia) {
            if ((int) $dia['numero'] === $numero) {
                return $dia;
            }
        }

        return null;
    }

    /** Devuelve el ejercicio y el número del día al que pertenece. */
    public static function ejercicio(string $codigo): ?array
    {
        foreach (self::dias() as $dia) {
            foreach ($dia['ejercicios'] as $ejercicio) {
                if ($ejercicio['codigo'] === $codigo) {
                    return $ejercicio + ['dia' => (int) $dia['numero']];
                }
            }
        }

        return null;
    }

    public static function puntosPorEjercicio(): int
    {
        return (int) self::datos()['puntos_por_ejercicio'];
    }

    public static function puntosPorPregunta(): int
    {
        return (int) self::datos()['puntos_por_pregunta'];
    }

    public static function puntosDia(array $dia): int
    {
        return count($dia['ejercicios']) * self::puntosPorEjercicio()
            + count($dia['quiz']) * self::puntosPorPregunta();
    }

    public static function puntosMaximos(): int
    {
        return array_sum(array_map(fn ($d) => self::puntosDia($d), self::dias()));
    }

    public static function puntosAprobacion(): int
    {
        return (int) ceil(self::puntosMaximos() * self::datos()['porcentaje_aprobacion'] / 100);
    }

    /** Días que el instructor ha habilitado (por defecto solo el 1). */
    public static function diasHabilitados(): array
    {
        $valor = Ajuste::obtener('dias_habilitados', '1');

        return array_values(array_filter(array_map('intval', explode(',', (string) $valor))));
    }

    public static function diaHabilitado(int $numero): bool
    {
        return in_array($numero, self::diasHabilitados(), true);
    }

    /** Datos para el navegador del aprendiz: sin las respuestas del quiz. */
    public static function paraCliente(): array
    {
        $dias = array_map(function (array $dia) {
            $dia['quiz'] = array_map(fn ($p) => [
                'pregunta' => $p['pregunta'],
                'codigo' => $p['codigo'] ?? '',
                'opciones' => $p['opciones'],
            ], $dia['quiz']);

            return $dia;
        }, self::dias());

        return [
            'curso' => self::datos()['curso'],
            'puntos_por_ejercicio' => self::puntosPorEjercicio(),
            'puntos_por_pregunta' => self::puntosPorPregunta(),
            'puntos_maximos' => self::puntosMaximos(),
            'puntos_aprobacion' => self::puntosAprobacion(),
            'dias' => $dias,
        ];
    }
}
