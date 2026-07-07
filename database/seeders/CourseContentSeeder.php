<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cursos;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CourseContentSeeder extends Seeder
{
    public function run()
    {
        $cursos = Cursos::all();
        
        foreach ($cursos as $curso) {
            if (strtolower($curso->tipo) === 'congreso') {
                $this->command->info("Omitiendo contenido para congreso: " . $curso->nombreCurso);
                continue;
            }

            // Si el curso ya tiene temas, lo saltamos para no arruinar los datos reales
            $tieneTemas = DB::table('temas')->where('curso_id', $curso->id)->exists();
            if ($tieneTemas) {
                $this->command->info("Omitiendo (ya tiene temas reales): " . $curso->nombreCurso);
                continue;
            }

            $this->command->info("Generando contenido para el curso: " . $curso->nombreCurso);
            
            // Usaremos la fecha base del curso para fechar sus contenidos
            $fecha_base = $curso->fecha_ini ? Carbon::parse($curso->fecha_ini) : Carbon::now();
            $subtemaId = null; // Para el cuestionario final

            // 1. Crear 3 módulos (Temas) por curso
            for ($i = 1; $i <= 3; $i++) {
                $temaId = DB::table('temas')->insertGetId([
                    'titulo_tema' => "Módulo $i: " . $this->getTemaName($i, $curso->nombreCurso),
                    'descripcion' => "Este es un módulo base detallado número $i donde exploraremos todos los fundamentos de " . $curso->nombreCurso,
                    'curso_id' => $curso->id,
                    'created_at' => $fecha_base,
                    'updated_at' => $fecha_base,
                ]);

                // 2. Crear 2 Subtemas por tema
                for ($j = 1; $j <= 2; $j++) {
                    $subtemaId = DB::table('subtemas')->insertGetId([
                        'titulo_subtema' => "Lección $i.$j",
                        'descripcion' => "Exploraremos a fondo los conceptos clave correspondientes a la lección $i.$j.",
                        'tema_id' => $temaId,
                        'created_at' => $fecha_base,
                        'updated_at' => $fecha_base,
                    ]);

                    // 3. Crear 2 Recursos por Subtema
                    DB::table('recurso_subtemas')->insert([
                        [
                            'nombreRecurso' => "Video Teórico $i.$j",
                            'descripcionRecursos' => "Video que detalla el tema.",
                            'tipoRecurso' => 'Video',
                            'archivoRecurso' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4', // Video genérico válido
                            'subtema_id' => $subtemaId,
                            'created_at' => $fecha_base,
                            'updated_at' => $fecha_base,
                        ],
                        [
                            'nombreRecurso' => "Lectura Suplementaria $i.$j",
                            'descripcionRecursos' => "Material escrito complementario.",
                            'tipoRecurso' => 'Documento',
                            'archivoRecurso' => 'docs/lectura_ejemplo.pdf', // Archivo dummy
                            'subtema_id' => $subtemaId,
                            'created_at' => $fecha_base,
                            'updated_at' => $fecha_base,
                        ]
                    ]);

                    // 4. Crear 1 Actividad de tipo "Tarea" por Subtema
                    DB::table('actividades')->insert([
                        'titulo' => "Práctica Calificada $i.$j",
                        'descripcion' => "Realiza el ejercicio descrito en los recursos y súbelo.",
                        'tipo_actividad_id' => 1, // 1 asumiendo Tarea
                        'fecha_inicio' => $fecha_base,
                        'fecha_limite' => $fecha_base->copy()->addWeeks(1),
                        'subtema_id' => $subtemaId,
                        'created_at' => $fecha_base,
                        'updated_at' => $fecha_base,
                    ]);
                }
            }

            // 5. Crear 1 Actividad Global tipo "Cuestionario" para el último subtema creado
            $actividadExamenId = DB::table('actividades')->insertGetId([
                'titulo' => "Examen Final del Curso",
                'descripcion' => "Esta es la evaluación final. Resuelve el cuestionario.",
                'tipo_actividad_id' => 2, // 2 asumiendo Cuestionario
                'fecha_inicio' => $fecha_base->copy()->addWeeks(2),
                'fecha_limite' => $fecha_base->copy()->addWeeks(3),
                'subtema_id' => $subtemaId, // Lo atamos al último subtema
                'created_at' => $fecha_base->copy()->addWeeks(2),
                'updated_at' => $fecha_base->copy()->addWeeks(2),
            ]);

            // Crear el Cuestionario asociado a la Actividad
            $cuestionarioId = DB::table('cuestionarios')->insertGetId([
                'actividad_id' => $actividadExamenId,
                'mostrar_resultados' => true,
                'max_intentos' => 3,
                'tiempo_limite' => 60, // Minutos
                'created_at' => $fecha_base->copy()->addWeeks(2),
                'updated_at' => $fecha_base->copy()->addWeeks(2),
            ]);

            // Crear 3 Preguntas para el Cuestionario
            for ($k = 1; $k <= 3; $k++) {
                $preguntaId = DB::table('preguntas')->insertGetId([
                    'cuestionario_id' => $cuestionarioId,
                    'enunciado' => "Pregunta evaluativa número $k. ¿Cuál es el concepto central de este contenido?",
                    'tipo' => 'Opcion_Multiple', // Opcion_Multiple, etc...
                    'puntaje' => 33.3, // 100 dividido entre 3
                    'created_at' => $fecha_base,
                    'updated_at' => $fecha_base,
                ]);

                // Crear 3 Opciones para la Pregunta (Solo 1 responde Verdadera)
                DB::table('respuestas')->insert([
                    ['pregunta_id' => $preguntaId, 'contenido' => "Respuesta Incorrecta A", 'es_correcta' => false, 'created_at' => $fecha_base, 'updated_at' => $fecha_base],
                    ['pregunta_id' => $preguntaId, 'contenido' => "Respuesta Correcta B", 'es_correcta' => true, 'created_at' => $fecha_base, 'updated_at' => $fecha_base],
                    ['pregunta_id' => $preguntaId, 'contenido' => "Respuesta Incorrecta C", 'es_correcta' => false, 'created_at' => $fecha_base, 'updated_at' => $fecha_base],
                ]);
            }
        }

        $this->command->info("¡Temas, recursos, actividades y CUESTIONARIOS creados dinámicamente para todos los cursos!");
    }

    private function getTemaName($index, $courseName) {
        $temas = [
            1 => "Introducción y Fundamentos Básicos",
            2 => "Desarrollo Intermedio y Herramientas Prácticas",
            3 => "Estrategias Avanzadas y Examen Final",
        ];
        return $temas[$index] ?? "Tema General $index";
    }
}
