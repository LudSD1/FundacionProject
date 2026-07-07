<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cursos;
use App\Models\Foro;
use App\Models\ForoMensaje;
use App\Models\Inscritos;
use Carbon\Carbon;

class ForosSeeder extends Seeder
{
    public function run()
    {
        $cursos = Cursos::all();

        foreach ($cursos as $curso) {
            $this->command->info("Creando foros para: {$curso->nombreCurso}");

            // Crear 1 o 2 foros por curso
            $numForos = rand(1, 2);
            for ($i = 1; $i <= $numForos; $i++) {
                $foro = Foro::create([
                    'nombreForo' => "Foro de Discusión $i: " . $curso->nombreCurso,
                    'SubtituloForo' => "Hablemos sobre los temas del curso",
                    'descripcionForo' => "Este foro es un espacio para compartir dudas, conocimientos y debatir sobre el contenido del curso.",
                    'fechaFin' => Carbon::now()->addDays(rand(10, 30)),
                    'cursos_id' => $curso->id,
                    'estado' => 'abierto',
                    'progreso' => false,
                ]);

                // Obtener estudiantes inscritos en el curso
                $inscritos = Inscritos::where('cursos_id', $curso->id)->get();
                $estudiantesIds = $inscritos->pluck('estudiante_id')->toArray();

                if (empty($estudiantesIds)) continue;

                // Forzar que Bodoque (id 3) participe si está inscrito
                if (in_array(3, $estudiantesIds)) {
                    $participantes = [3];
                    $otros = array_diff($estudiantesIds, [3]);
                    $participantes = array_merge($participantes, array_slice($otros, 0, 3));
                } else {
                    $participantes = array_slice($estudiantesIds, 0, 4);
                }

                $mensajesPrevios = [];

                // Crear mensajes principales
                foreach ($participantes as $index => $estudiante_id) {
                    $mensajePrincipal = ForoMensaje::create([
                        'tituloMensaje' => "Consulta sobre el tema " . ($index + 1),
                        'mensaje' => "Hola a todos, me gustaría preguntar sobre algunos aspectos de lo avanzado recientemente. ¿Alguien tiene alguna recomendación?",
                        'estudiante_id' => $estudiante_id,
                        'foro_id' => $foro->id,
                        'respuesta_a' => null,
                        'created_at' => Carbon::now()->subDays(rand(1, 5))->subHours(rand(1, 12)),
                    ]);

                    $mensajesPrevios[] = $mensajePrincipal->id;
                }

                // Crear respuestas
                foreach ($participantes as $index => $estudiante_id) {
                    if (rand(1, 100) > 30 && !empty($mensajesPrevios)) {
                        $respuesta_a = $mensajesPrevios[array_rand($mensajesPrevios)];
                        
                        // Evitar responder a sí mismo en lo posible
                        $mensajePadre = ForoMensaje::find($respuesta_a);
                        if ($mensajePadre && $mensajePadre->estudiante_id == $estudiante_id) continue;

                        ForoMensaje::create([
                            'tituloMensaje' => "Re: Consulta sobre el tema",
                            'mensaje' => "Hola, respecto a tu duda, creo que lo mejor es revisar los recursos adjuntos en la plataforma, a mí me sirvió mucho.",
                            'estudiante_id' => $estudiante_id,
                            'foro_id' => $foro->id,
                            'respuesta_a' => $respuesta_a,
                            'created_at' => Carbon::now()->subDays(rand(0, 1))->subHours(rand(1, 12)),
                        ]);
                    }
                }
            }
        }
        
        $this->command->info("¡Foros y mensajes de discusión creados exitosamente!");
    }
}
