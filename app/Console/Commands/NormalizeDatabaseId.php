<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class NormalizeDatabaseId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:normalize-ids';

    protected $description = 'Normaliza los IDs altos (ej. 500) a consecutivos en la base de datos para la presentación';

    public function handle()
    {
        $this->info("Iniciando normalización de IDs de Base de Datos...");

        try {
            \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

            // 1. Normalize Cursos
            $curso = \Illuminate\Support\Facades\DB::table('cursos')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            while ($curso) {
                $oldId = $curso->id;
                $newId = \Illuminate\Support\Facades\DB::table('cursos')->where('id', '<', 150)->max('id') + 1;
                if (!$newId) $newId = 1;
                
                \Illuminate\Support\Facades\DB::table('cursos')->where('id', $oldId)->update(['id' => $newId]);
                \Illuminate\Support\Facades\DB::table('temas')->where('curso_id', $oldId)->update(['curso_id' => $newId]);
                \Illuminate\Support\Facades\DB::table('inscritos')->where('cursos_id', $oldId)->update(['cursos_id' => $newId]);
                
                $this->info("Curso ID $oldId normalizado a $newId");
                $curso = \Illuminate\Support\Facades\DB::table('cursos')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            }
            $maxCurso = \Illuminate\Support\Facades\DB::table('cursos')->max('id') ?? 0;
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE cursos AUTO_INCREMENT = ".($maxCurso + 1));

            // 2. Normalize Temas
            $tema = \Illuminate\Support\Facades\DB::table('temas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            while ($tema) {
                $oldId = $tema->id;
                $newId = \Illuminate\Support\Facades\DB::table('temas')->where('id', '<', 150)->max('id') + 1;
                if (!$newId) $newId = 1;

                \Illuminate\Support\Facades\DB::table('temas')->where('id', $oldId)->update(['id' => $newId]);
                \Illuminate\Support\Facades\DB::table('subtemas')->where('tema_id', $oldId)->update(['tema_id' => $newId]);
                
                $this->info("Tema ID $oldId normalizado a $newId");
                $tema = \Illuminate\Support\Facades\DB::table('temas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            }
            $maxTema = \Illuminate\Support\Facades\DB::table('temas')->max('id') ?? 0;
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE temas AUTO_INCREMENT = ".($maxTema + 1));

            // 3. Normalize Subtemas
            $subtema = \Illuminate\Support\Facades\DB::table('subtemas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            while ($subtema) {
                $oldId = $subtema->id;
                $newId = \Illuminate\Support\Facades\DB::table('subtemas')->where('id', '<', 150)->max('id') + 1;
                if (!$newId) $newId = 1;

                \Illuminate\Support\Facades\DB::table('subtemas')->where('id', $oldId)->update(['id' => $newId]);
                \Illuminate\Support\Facades\DB::table('actividades')->where('subtema_id', $oldId)->update(['subtema_id' => $newId]);
                \Illuminate\Support\Facades\DB::table('recurso_subtemas')->where('subtema_id', $oldId)->update(['subtema_id' => $newId]);
                
                $this->info("Subtema ID $oldId normalizado a $newId");
                $subtema = \Illuminate\Support\Facades\DB::table('subtemas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            }
            $maxSubtema = \Illuminate\Support\Facades\DB::table('subtemas')->max('id') ?? 0;
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE subtemas AUTO_INCREMENT = ".($maxSubtema + 1));

            // 4. Normalize Actividades
            $actividad = \Illuminate\Support\Facades\DB::table('actividades')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            while ($actividad) {
                $oldId = $actividad->id;
                $newId = \Illuminate\Support\Facades\DB::table('actividades')->where('id', '<', 150)->max('id') + 1;
                if (!$newId) $newId = 1;

                \Illuminate\Support\Facades\DB::table('actividades')->where('id', $oldId)->update(['id' => $newId]);
                \Illuminate\Support\Facades\DB::table('entregas_archivos')->where('actividad_id', $oldId)->update(['actividad_id' => $newId]);
                \Illuminate\Support\Facades\DB::table('calificaciones_entregas')->where('actividad_id', $oldId)->update(['actividad_id' => $newId]);
                \Illuminate\Support\Facades\DB::table('actividad_completions')
                    ->where('completable_type', 'App\Models\Actividad')
                    ->where('completable_id', $oldId)
                    ->update(['completable_id' => $newId]);
                
                $this->info("Actividad ID $oldId normalizada a $newId");
                $actividad = \Illuminate\Support\Facades\DB::table('actividades')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            }
            $maxActividad = \Illuminate\Support\Facades\DB::table('actividades')->max('id') ?? 0;
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE actividades AUTO_INCREMENT = ".($maxActividad + 1));

            // 5. Normalize Recursos
            $recurso = \Illuminate\Support\Facades\DB::table('recurso_subtemas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            while ($recurso) {
                $oldId = $recurso->id;
                $newId = \Illuminate\Support\Facades\DB::table('recurso_subtemas')->where('id', '<', 150)->max('id') + 1;
                if (!$newId) $newId = 1;

                \Illuminate\Support\Facades\DB::table('recurso_subtemas')->where('id', $oldId)->update(['id' => $newId]);
                \Illuminate\Support\Facades\DB::table('actividad_completions')
                    ->where('completable_type', 'App\Models\RecursoSubtema')
                    ->where('completable_id', $oldId)
                    ->update(['completable_id' => $newId]);
                
                $this->info("Recurso ID $oldId normalizado a $newId");
                $recurso = \Illuminate\Support\Facades\DB::table('recurso_subtemas')->where('id', '>=', 150)->orderBy('id', 'asc')->first();
            }
            $maxRecurso = \Illuminate\Support\Facades\DB::table('recurso_subtemas')->max('id') ?? 0;
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE recurso_subtemas AUTO_INCREMENT = ".($maxRecurso + 1));

            \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

            $this->info("¡Base de datos normalizada con éxito! Los auto_increments han sido ajustados.");
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
            $this->error("Error durante la normalización: " . $e->getMessage());
        }
    }
}
