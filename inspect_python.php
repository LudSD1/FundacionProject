<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Cursos;

$curso = Cursos::where('nombreCurso', 'LIKE', '%python%')->first();

if (!$curso) {
    echo "Curso de python no encontrado.\n";
} else {
    echo "Curso encontrado: ID={$curso->id}, Nombre={$curso->nombreCurso}\n";
    
    // Obtener actividades (y recursos) asociadas al curso
    $actividades = \App\Models\Actividad::whereHas('subtema.tema', function($q) use ($curso) {
        $q->where('curso_id', $curso->id);
    })->get();

    $recursos = \App\Models\RecursoSubtema::whereHas('subtema.tema', function($q) use ($curso) {
        $q->where('curso_id', $curso->id);
    })->get();

    echo "Total actividades: " . $actividades->count() . "\n";
    echo "Total recursos: " . $recursos->count() . "\n";
}
