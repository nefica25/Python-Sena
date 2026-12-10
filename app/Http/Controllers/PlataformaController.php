<?php

namespace App\Http\Controllers;

use App\Support\Curso;
use App\Support\Puntaje;
use Illuminate\Http\Request;

class PlataformaController extends Controller
{
    public function index(Request $request)
    {
        $aprendiz = $request->attributes->get('aprendiz');

        $puntaje = Puntaje::de($aprendiz);

        // Datos que el navegador del aprendiz necesita (sin las respuestas de los quizzes).
        $datosCliente = [
            'curso' => Curso::paraCliente(),
            'puntaje' => $puntaje,
            'habilitados' => Curso::diasHabilitados(),
            'rutas' => [
                'entregas' => route('entregas.guardar'),
                'quiz' => url('/quiz'),
                'worker' => asset('calificador/worker.js'),
            ],
        ];

        return view('plataforma', [
            'aprendiz' => $aprendiz,
            'puntaje' => $puntaje,
            'datosCliente' => $datosCliente,
        ]);
    }
}
