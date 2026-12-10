<?php

return [
    // Contraseña del panel del instructor. Defínela en el archivo .env.
    'instructor_password' => env('INSTRUCTOR_PASSWORD'),

    // Archivo con días, ejercicios, pruebas y quizzes.
    'archivo' => resource_path('curso/curso.json'),

    // Tamaño máximo de un archivo .py, en kilobytes.
    'max_kb' => 100,
];
