<?php

namespace App\Http\Middleware;

use App\Models\Aprendiz;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AprendizAutenticado
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('aprendiz_id');
        $aprendiz = $id ? Aprendiz::find($id) : null;

        if (! $aprendiz) {
            $request->session()->forget('aprendiz_id');
            if ($request->expectsJson()) {
                return response()->json(['mensaje' => 'Tu sesión terminó. Vuelve a ingresar.'], 401);
            }

            return redirect()->route('acceso');
        }

        $request->attributes->set('aprendiz', $aprendiz);

        return $next($request);
    }
}
