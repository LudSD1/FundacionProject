<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Cursos;
use App\Models\Inscritos;

$bodoque = User::find(3);
$curso = Cursos::find(200);

if ($bodoque && $curso) {
    $inscrito = Inscritos::where('cursos_id', $curso->id)->where('estudiante_id', $bodoque->id)->first();
    if ($inscrito) {
        echo "Inscrito ID: {$inscrito->id}, Progreso: {$inscrito->progreso}, Completado: {$inscrito->completado}\n";
        
        $completions = $inscrito->actividadCompletions()->get();
        echo "Actividades completadas: " . $completions->count() . "\n";
        foreach ($completions as $c) {
            echo "  - Type: {$c->completable_type}, ID: {$c->completable_id}, Date: {$c->completed_at}\n";
        }

        $entregas = \App\Models\EntregaArchivo::where('user_id', $bodoque->id)->get();
        echo "Entregas: " . $entregas->count() . "\n";
        foreach ($entregas as $e) {
            echo "  - ActividadID: {$e->actividad_id}, Archivo: {$e->archivo}\n";
        }
        
    } else {
        echo "Bodoque no esta inscrito en el curso marketing\n";
    }
}
