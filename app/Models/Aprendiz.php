<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aprendiz extends Model
{
    protected $table = 'aprendices';

    protected $fillable = ['nombre', 'documento', 'ficha', 'ultimo_ingreso'];

    protected $casts = ['ultimo_ingreso' => 'datetime'];

    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class);
    }

    public function quizIntentos(): HasMany
    {
        return $this->hasMany(QuizIntento::class);
    }
}
