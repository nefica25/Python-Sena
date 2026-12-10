<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Ajuste;
use App\Models\Aprendiz;
use App\Models\Entrega;
use App\Models\QuizIntento;
use App\Support\Curso;
use App\Support\Puntaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class PanelController extends Controller
{
    public function formulario(Request $request)
    {
        if ($request->session()->get('instructor') === true) {
            return redirect()->route('instructor.panel');
        }

        return view('instructor.acceso', ['sinClave' => empty(config('curso.instructor_password'))]);
    }

    public function ingresar(Request $request)
    {
        $request->validate(['clave' => ['required', 'string']]);
        $clave = (string) config('curso.instructor_password');

        if ($clave === '' || ! hash_equals($clave, (string) $request->input('clave'))) {
            return back()->withErrors(['clave' => 'Contraseña incorrecta.']);
        }

        $request->session()->regenerate();
        $request->session()->put('instructor', true);

        return redirect()->route('instructor.panel');
    }

    public function salir(Request $request)
    {
        $request->session()->forget('instructor');
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }

    public function panel(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $ficha = trim((string) $request->query('ficha', ''));

        $aprendices = Aprendiz::query()
            ->when($buscar !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('documento', 'like', "%{$buscar}%")))
            ->when($ficha !== '', fn ($q) => $q->where('ficha', $ficha))
            ->orderBy('nombre')
            ->get()
            ->map(fn ($a) => ['aprendiz' => $a, 'puntaje' => Puntaje::de($a)]);

        return view('instructor.panel', [
            'filas' => $aprendices,
            'dias' => Curso::dias(),
            'diasHabilitados' => Curso::diasHabilitados(),
            'fichas' => Aprendiz::query()->whereNotNull('ficha')->distinct()->orderBy('ficha')->pluck('ficha'),
            'buscar' => $buscar,
            'ficha' => $ficha,
            'maximo' => Curso::puntosMaximos(),
            'aprobacion' => Curso::puntosAprobacion(),
            'entregasHoy' => Entrega::query()->whereDate('created_at', today())->count(),
        ]);
    }

    public function habilitarDias(Request $request)
    {
        $numeros = array_map(fn ($d) => (int) $d['numero'], Curso::dias());
        $elegidos = array_values(array_intersect($numeros, array_map('intval', (array) $request->input('dias', []))));
        Ajuste::guardar('dias_habilitados', implode(',', $elegidos));

        return back()->with('aviso', $elegidos ? 'Días habilitados: '.implode(', ', $elegidos).'.' : 'Ningún día quedó habilitado.');
    }

    public function aprendiz(Aprendiz $aprendiz)
    {
        return view('instructor.aprendiz', [
            'aprendiz' => $aprendiz,
            'puntaje' => Puntaje::de($aprendiz),
            'dias' => Curso::dias(),
            'entregas' => $aprendiz->entregas()->latest()->get()->groupBy('ejercicio'),
            'quizzes' => $aprendiz->quizIntentos()->get()->keyBy('dia'),
        ]);
    }

    public function verEntrega(Entrega $entrega)
    {
        $codigo = Storage::disk('local')->exists($entrega->archivo)
            ? Storage::disk('local')->get($entrega->archivo)
            : null;

        return view('instructor.entrega', [
            'entrega' => $entrega->load('aprendiz'),
            'ejercicio' => Curso::ejercicio($entrega->ejercicio),
            'codigo' => $codigo,
        ]);
    }

    public function descargarEntrega(Entrega $entrega)
    {
        abort_unless(Storage::disk('local')->exists($entrega->archivo), 404);
        $nombre = $entrega->aprendiz->documento.'_'.basename($entrega->archivo);

        return Storage::disk('local')->download($entrega->archivo, $nombre, ['Content-Type' => 'text/x-python; charset=UTF-8']);
    }

    public function reiniciarQuiz(Aprendiz $aprendiz, int $dia)
    {
        QuizIntento::where('aprendiz_id', $aprendiz->id)->where('dia', $dia)->delete();

        return back()->with('aviso', "Se reinició el quiz del día {$dia} para {$aprendiz->nombre}.");
    }

    public function exportarCsv()
    {
        $dias = Curso::dias();
        $nombre = 'puntajes-python-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($dias) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM para que Excel lea bien las tildes
            $encabezado = ['Nombre', 'Documento', 'Ficha'];
            foreach ($dias as $d) {
                $encabezado[] = 'Día '.$d['numero'];
            }
            array_push($encabezado, 'Total', 'Máximo', 'Estado');
            fputcsv($salida, $encabezado, ';');

            Aprendiz::query()->orderBy('nombre')->each(function (Aprendiz $a) use ($salida, $dias) {
                $p = Puntaje::de($a);
                $fila = [$a->nombre, $a->documento, $a->ficha];
                foreach ($dias as $d) {
                    $fila[] = $p['por_dia'][$d['numero']]['puntos'];
                }
                array_push($fila, $p['total'], $p['maximo'], $p['aprobado'] ? 'Aprobado' : 'En proceso');
                fputcsv($salida, $fila, ';');
            });
            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function descargarZip()
    {
        abort_unless(class_exists(ZipArchive::class), 500, 'El servidor necesita la extensión zip de PHP.');

        $temporal = tempnam(sys_get_temp_dir(), 'entregas');
        $zip = new ZipArchive();
        $zip->open($temporal, ZipArchive::OVERWRITE);
        Entrega::query()->with('aprendiz')->orderBy('id')->each(function (Entrega $e) use ($zip) {
            if (Storage::disk('local')->exists($e->archivo)) {
                $carpeta = $e->aprendiz->documento.'_'.preg_replace('/[^A-Za-z0-9]+/', '_', (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $e->aprendiz->nombre));
                $zip->addFromString($carpeta.'/'.basename($e->archivo), Storage::disk('local')->get($e->archivo));
            }
        });
        if ($zip->numFiles === 0) {
            $zip->addFromString('LEEME.txt', 'Todavía no hay entregas.');
        }
        $zip->close();

        return response()->download($temporal, 'entregas-python-'.now()->format('Y-m-d').'.zip')->deleteFileAfterSend();
    }
}
