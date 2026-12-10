<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use Illuminate\Http\Request;

class AccesoController extends Controller
{
    public function formulario(Request $request)
    {
        if ($request->session()->has('aprendiz_id')) {
            return redirect()->route('plataforma');
        }

        return view('acceso');
    }

    public function ingresar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:120'],
            'documento' => ['required', 'regex:/^[0-9]{5,15}$/'],
            'ficha' => ['nullable', 'regex:/^[0-9]{4,12}$/'],
        ], [
            'nombre.required' => 'Escribe tu nombre completo.',
            'nombre.min' => 'Escribe tu nombre completo.',
            'documento.required' => 'Escribe tu número de documento.',
            'documento.regex' => 'El documento debe tener solo números (entre 5 y 15 dígitos).',
            'ficha.regex' => 'La ficha debe tener solo números.',
        ]);

        // Si el documento ya existe, entra con el nombre que quedó registrado la primera vez.
        $aprendiz = Aprendiz::firstOrCreate(
            ['documento' => $datos['documento']],
            ['nombre' => trim(preg_replace('/\s+/', ' ', $datos['nombre'])), 'ficha' => $datos['ficha'] ?? null]
        );
        if (! $aprendiz->ficha && ! empty($datos['ficha'])) {
            $aprendiz->ficha = $datos['ficha'];
        }
        $aprendiz->ultimo_ingreso = now();
        $aprendiz->save();

        $request->session()->regenerate();
        $request->session()->put('aprendiz_id', $aprendiz->id);

        return redirect()->route('plataforma');
    }

    public function salir(Request $request)
    {
        $request->session()->forget('aprendiz_id');
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}
