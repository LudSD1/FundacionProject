<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Inscritos;
use App\Models\ActividadCompletion;
use App\Models\EntregaArchivo;
use App\Models\NotaEntrega;

echo "--- RESUMEN DE LOS DATOS GENERADOS ---\n";
echo "Estudiantes inscritos en Marketing Digital (ID 200): " . Inscritos::where('cursos_id', 200)->count() . "\n";
echo "Total de actividades completadas: " . ActividadCompletion::whereHas('inscrito', function($q) { $q->where('cursos_id', 200); })->count() . "\n";
echo "Total de archivos de tarea subidos en disco: " . EntregaArchivo::count() . "\n";
echo "Total de notas de entregas generadas: " . NotaEntrega::whereHas('inscripcion', function($q) { $q->where('cursos_id', 200); })->count() . "\n";
echo "--------------------------------------\n";

