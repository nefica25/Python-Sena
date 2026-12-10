<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstructorAutenticado
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('instructor') !== true) {
            return redirect()->route('acceso');
        }

        return $next($request);
    }
}
