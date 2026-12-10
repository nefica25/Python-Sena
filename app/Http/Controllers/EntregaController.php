<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Support\Curso;
use App\Support\Puntaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EntregaController extends Controller
{
    public function guardar(Request $request)
    {
        $aprendiz = $request->attributes->get('aprendiz');

        $request->validate([
            'ejercicio' => ['required', 'string', 'max:10'],
            'archivo' => ['required', 'file', 'max:'.config('curso.max_kb')],
            'aprobadas' => ['required', 'integer', 'min:0'],
            'total' => ['required', 'integer', 'min:1'],
            'detalle' => ['nullable', 'string', 'max:60000'],
        ], [
            'archivo.required' => 'Selecciona tu archivo .py.',
            'archivo.max' => 'El archivo es demasiado grande (máximo '.config('curso.max_kb').' KB).',
        ]);

        $ejercicio = Curso::ejercicio($request->input('ejercicio'));
        if (! $ejercicio) {
            return response()->json(['mensaje' => 'Ese ejercicio no existe.'], 422);
        }
        if (! Curso::diaHabilitado($ejercicio['dia'])) {
            return response()->json(['mensaje' => 'Este día todavía no está habilitado.'], 403);
        }

        $archivo = $request->file('archivo');
        if (strtolower($archivo->getClientOriginalExtension()) !== 'py') {
            return response()->json(['mensaje' => 'El archivo debe tener la extensión .py'], 422);
        }
        $contenido = file_get_contents($archivo->getRealPath());
        if ($contenido === false || ! mb_check_encoding($contenido, 'UTF-8')) {
            return response()->json(['mensaje' => 'Guarda el archivo con codificación UTF-8 (en VS Code es la opción por defecto).'], 422);
        }

        $total = count($ejercicio['pruebas']);
        $aprobadas = (int) $request->input('aprobadas');
        if ((int) $request->input('total') !== $total || $aprobadas > $total) {
            return response()->json(['mensaje' => 'El resultado de las pruebas no coincide. Recarga la página e intenta de nuevo.'], 422);
        }
        $puntos = (int) round(Curso::puntosPorEjercicio() * $aprobadas / $total);

        $detalle = json_decode((string) $request->input('detalle', '[]'), true);
        $detalle = is_array($detalle) ? array_slice($detalle, 0, 20) : [];

        $ruta = 'entregas/'.$aprendiz->documento.'/'.$ejercicio['codigo'].'_'.now()->format('Ymd_His').'.py';
        Storage::disk('local')->put($ruta, $contenido);

        Entrega::create([
            'aprendiz_id' => $aprendiz->id,
            'ejercicio' => $ejercicio['codigo'],
            'archivo' => $ruta,
            'nombre_original' => mb_substr($archivo->getClientOriginalName(), 0, 200),
            'aprobadas' => $aprobadas,
            'total_pruebas' => $total,
            'puntos' => $puntos,
            'detalle' => $detalle,
        ]);

        $puntaje = Puntaje::de($aprendiz);

        return response()->json([
            'mensaje' => "Entrega guardada: {$aprobadas} de {$total} pruebas, {$puntos} puntos.",
            'puntos' => $puntos,
            'puntaje' => $puntaje,
        ]);
    }
}
