<?php

namespace App\Http\Controllers;

use App\Support\Curso;
use App\Support\Puntaje;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificadoController extends Controller
{
    public function descargar(Request $request)
    {
        $aprendiz = $request->attributes->get('aprendiz');
        $puntaje = Puntaje::de($aprendiz);

        if (! $puntaje['aprobado']) {
            return redirect()->route('plataforma')
                ->with('aviso', "Aún no alcanzas los {$puntaje['aprobacion']} puntos para aprobar el curso.");
        }

        $logo = public_path('img/logo-sena.jpg');
        $pdf = Pdf::loadView('pdf.certificado', [
            'aprendiz' => $aprendiz,
            'puntaje' => $puntaje,
            'curso' => Curso::datos(),
            'logo' => is_file($logo) ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($logo)) : null,
            'fecha' => now()->locale('es')->translatedFormat('j \d\e F \d\e Y'),
        ])->setPaper('letter', 'landscape');

        return $pdf->download('felicitaciones-'.$aprendiz->documento.'.pdf');
    }
}
