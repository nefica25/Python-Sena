<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizIntento extends Model
{
    protected $table = 'quiz_intentos';

    protected $fillable = ['aprendiz_id', 'dia', 'respuestas', 'correctas', 'puntos'];

    protected $casts = ['respuestas' => 'array'];

    public function aprendiz(): BelongsTo
    {
        return $this->belongsTo(Aprendiz::class);
    }
}
