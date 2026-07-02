<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cursos;
use App\Models\Inscritos;
use App\Models\Actividad;
use App\Models\RecursoSubtema;
use App\Models\NotaEntrega;
use App\Models\ActividadCompletion;
use App\Models\EntregaArchivo;
use Carbon\Carbon;

class SimulateCourseDataSeeder extends Seeder
{
    public function run()
    {
        $cursos = Cursos::all();
        
        // Obtener estudiantes (Omitir id = 2)
        $estudiantes = User::whereNotIn('id', [2])->where('id', '>', 2)->get(); 

        foreach ($cursos as $curso) {
            $this->command->info("Simulando datos para: {$curso->nombreCurso}");
            $curso_id = $curso->id;
            
            // Fecha base de inscripciones según inicio de curso
            $fechaBaseCurso = $curso->fecha_ini ? Carbon::parse($curso->fecha_ini) : Carbon::now()->subMonths(2);

            $actividades = Actividad::whereHas('subtema.tema', function($q) use ($curso_id) {
                $q->where('curso_id', $curso_id);
            })->get();

            $recursos = RecursoSubtema::whereHas('subtema.tema', function($q) use ($curso_id) {
                $q->where('curso_id', $curso_id);
            })->get();

            // Solo inscribimos a una porción aleatoria de estudiantes en cada curso para que no todos tengan lo mismo
            // El curso de Python lo forzamos a tener a todos
            $porcentajeInscritos = str_contains($curso->nombreCurso, 'Python') ? 100 : rand(40, 80);
            
            foreach ($estudiantes as $estudiante) {
                // Forzar que el estudiante con id=3 (Bodoque) participe en todos y no sea omitido
                if ($estudiante->id != 3 && rand(1, 100) > $porcentajeInscritos) continue; 

                // Fecha de inscripción (unos días después del inicio del curso)
                $fechaInscripcion = $fechaBaseCurso->copy()->addDays(rand(0, 10))->addHours(rand(1, 24));
                // Asegurar que no sea futura
                if ($fechaInscripcion->isFuture()) $fechaInscripcion = Carbon::now()->subDays(1);

                $inscrito = Inscritos::firstOrCreate([
                    'estudiante_id' => $estudiante->id,
                    'cursos_id' => $curso->id,
                ], [
                    'progreso' => 0,
                    'completado' => false,
                    'pago_completado' => true,
                    'created_at' => $fechaInscripcion,
                    'updated_at' => $fechaInscripcion,
                ]);

                // Completación de Recursos
                foreach ($recursos as $recurso) {
                    if ($estudiante->id == 3 || rand(1, 100) <= 90) { 
                        $fechaRecurso = $fechaInscripcion->copy()->addDays(rand(1, 20));
                        if ($fechaRecurso->isFuture()) $fechaRecurso = Carbon::now()->subHours(rand(1, 10));

                        ActividadCompletion::updateOrCreate([
                            'completable_type' => RecursoSubtema::class,
                            'completable_id' => $recurso->id,
                            'inscritos_id' => $inscrito->id,
                        ], [
                            'completed' => true,
                            'completed_at' => $fechaRecurso,
                            'created_at' => $fechaRecurso,
                            'updated_at' => $fechaRecurso,
                        ]);
                    }
                }

                // Actividades
                foreach ($actividades as $act) {
                    // Cuestionarios o Tareas
                    if ($estudiante->id == 3 || rand(1, 100) <= 85) {
                        $fechaActividad = $fechaInscripcion->copy()->addDays(rand(5, 30));
                        if ($fechaActividad->isFuture()) $fechaActividad = Carbon::now()->subHours(rand(1, 5));

                        ActividadCompletion::updateOrCreate([
                            'completable_type' => Actividad::class,
                            'completable_id' => $act->id,
                            'inscritos_id' => $inscrito->id,
                        ], [
                            'completed' => true,
                            'completed_at' => $fechaActividad,
                            'created_at' => $fechaActividad,
                            'updated_at' => $fechaActividad,
                        ]);

                        // Entregas (Solo si es tarea)
                        $isCuestionario = str_contains(strtolower($act->tituloActividad ?? ''), 'examen') || str_contains(strtolower($act->tipoActividad ?? ''), 'cuestionario');
                        
                        if (!$isCuestionario) {
                            \Illuminate\Support\Facades\DB::table('entregas_archivos')->updateOrInsert([
                                'user_id' => $estudiante->id,
                                'actividad_id' => $act->id,
                            ], [
                                'archivo' => 'entregas/demo_tarea.pdf',
                                'comentario' => 'Tarea entregada.',
                                'fecha_entrega' => $fechaActividad,
                                'created_at' => $fechaActividad,
                                'updated_at' => $fechaActividad,
                            ]);
                        }

                        // Notas
                        \Illuminate\Support\Facades\DB::table('calificaciones_entregas')->updateOrInsert([
                            'inscripcion_id' => $inscrito->id,
                            'actividad_id' => $act->id,
                        ], [
                            'nota' => rand(65, 100),
                            'retroalimentacion' => 'Buen trabajo, evaluado automáticamente.',
                            'created_at' => $fechaActividad->copy()->addDays(1),
                            'updated_at' => $fechaActividad->copy()->addDays(1),
                        ]);
                    }
                }

                $inscrito->actualizarProgreso();
            }
        }
        $this->command->info('Estadísticas e inscripciones históricas generadas en todos los cursos.');
    }
}
