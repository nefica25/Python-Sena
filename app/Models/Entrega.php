<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = ['aprendiz_id', 'ejercicio', 'archivo', 'nombre_original', 'aprobadas', 'total_pruebas', 'puntos', 'detalle'];

    protected $casts = ['detalle' => 'array'];

    public function aprendiz(): BelongsTo
    {
        return $this->belongsTo(Aprendiz::class);
    }
}
