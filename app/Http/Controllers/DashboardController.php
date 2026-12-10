<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Página de inicio: el dashboard del curso.
     * El público ve la versión sin soluciones ni quizzes; el instructor con sesión ve la completa.
     */
    public function index(Request $request)
    {
        $vista = $request->session()->get('instructor') === true ? 'dashboard.instructor' : 'dashboard.publico';

        return response()->view($vista)->header('Cache-Control', 'private, no-store');
    }
}
