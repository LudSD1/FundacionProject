<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cursos;
use Carbon\Carbon;

class CursosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Generamos fechas base desde Abril
        $abril_inicio = Carbon::create(2026, 4, 5, 8, 0, 0);
        $mayo_inicio = Carbon::create(2026, 5, 10, 8, 0, 0);
        $junio_inicio = Carbon::create(2026, 6, 2, 8, 0, 0);

        $cursos = [
            // Curso 1: Empezó en Abril y ya terminó (ideal para mostrar historial y certificados)
            [
                'nombreCurso' => 'Programación en Python desde Cero',
                'codigoCurso' => 'PY-100',
                'descripcionC' => 'Un curso completo paso a paso para dominar las bases de Python, ideal para principiantes que buscan adentrarse en la programación.',
                'fecha_ini' => $abril_inicio,
                'fecha_fin' => $abril_inicio->copy()->addWeeks(6), // Terminó en mayo
                'archivoContenidodelCurso' => 'docs/python_basico_silabo.pdf',
                'notaAprobacion' => 70,
                'formato' => 'virtual',
                'docente_id' => 2, // Asignado a tu docente principal
                'edad_dirigida' => 'Adolescentes y Adultos',
                'nivel' => 'Principiante',
                'precio' => 150.00,
                'imagen' => 'cursos/python_course.jpg', // Asumiendo que tienes esta imagen o similar
                'duracion' => 40,
                'cupos' => 30,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $abril_inicio,
                'updated_at' => $abril_inicio,
            ],
            // Curso 2: Empezó en Mayo, sigue activo
            [
                'nombreCurso' => 'Diseño UX/UI Avanzado',
                'codigoCurso' => 'UX-201',
                'descripcionC' => 'Aprende a diseñar interfaces atractivas y pensar en la experiencia de usuario utilizando Figma corporativo.',
                'fecha_ini' => $mayo_inicio,
                'fecha_fin' => $mayo_inicio->copy()->addWeeks(8), // Termina en Julio
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 65,
                'formato' => 'híbrido',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Intermedio',
                'precio' => 200.00,
                'imagen' => 'cursos/ux_ui_avanzado.jpg',
                'duracion' => 60,
                'cupos' => 20,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $mayo_inicio,
                'updated_at' => $mayo_inicio,
            ],
            // Curso 3: Empezó en Abril corto
            [
                'nombreCurso' => 'Taller de Fotografía Digital',
                'codigoCurso' => 'FOTO-01',
                'descripcionC' => 'Domina tu cámara DSLR y aprende técnicas de iluminación y encuadre en este taller intensivo.',
                'fecha_ini' => $abril_inicio->copy()->addDays(15), 
                'fecha_fin' => $abril_inicio->copy()->addDays(45), // Terminó a finales de Mayo
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 60,
                'formato' => 'presencial',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Principiante',
                'precio' => 100.00,
                'imagen' => 'cursos/fotografia.jpg',
                'duracion' => 20,
                'cupos' => 15,
                'visibilidad' => 'Solo Registrados',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $abril_inicio->copy()->addDays(10),
                'updated_at' => $abril_inicio->copy()->addDays(10),
            ],
            // Curso 4: Empezó en Junio, nuevecito
            [
                'nombreCurso' => 'Marketing Digital para Emprendedores',
                'codigoCurso' => 'MKT-EMP',
                'descripcionC' => 'Campañas de Facebook Ads, Google Ads y estrategias de contenido en redes sociales para despegar tu negocio.',
                'fecha_ini' => $junio_inicio,
                'fecha_fin' => $junio_inicio->copy()->addMonths(2), // Hasta Agosto
                'archivoContenidodelCurso' => 'docs/mkt_silabo.pdf',
                'notaAprobacion' => 75,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Avanzado',
                'precio' => 180.00,
                'imagen' => 'cursos/marketing.jpg',
                'duracion' => 50,
                'cupos' => 40,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $junio_inicio->copy()->subDays(10),
                'updated_at' => $junio_inicio->copy()->subDays(10),
            ],
            // Curso 5: A punto de empezar o reciente
            [
                'nombreCurso' => 'Introducción a la Inteligencia Artificial',
                'codigoCurso' => 'IA-101',
                'descripcionC' => 'Conceptos básicos de machine learning, uso de prompts y cómo aplicar IA en tareas cotidianas.',
                'fecha_ini' => Carbon::now()->subDays(5),
                'fecha_fin' => Carbon::now()->addWeeks(5),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 70,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Adolescentes y Adultos',
                'nivel' => 'Principiante',
                'precio' => 120.00,
                'imagen' => 'cursos/ia_curso.jpg',
                'duracion' => 25,
                'cupos' => 50,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(15),
            ],
            // Congreso / Evento (Solo para Certificados)
            [
                'nombreCurso' => 'Congreso Internacional de Tecnología Educativa',
                'codigoCurso' => 'CONITE-2026',
                'descripcionC' => 'Evento anual de tecnología educativa (congreso). Se entrega aval de participación.',
                'fecha_ini' => Carbon::parse('2026-05-15 08:00:00'),
                'fecha_fin' => Carbon::parse('2026-05-18 18:00:00'),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 0, // No aplica
                'formato' => 'presencial',
                'tipo' => 'Congreso',
                'docente_id' => 2,
                'edad_dirigida' => 'Profesionales',
                'nivel' => 'General',
                'precio' => 50.00,
                'imagen' => 'cursos/congreso.jpg',
                'duracion' => 24,
                'cupos' => 200,
                'visibilidad' => 'Público',
                'certificados_activados' => true,
                'created_at' => Carbon::parse('2026-05-01 08:00:00'),
                'updated_at' => Carbon::parse('2026-05-01 08:00:00'),
            ],
            // --- NUEVOS CURSOS PARA MEJORAR RECOMENDACIONES ---
            [
                'nombreCurso' => 'Desarrollo Frontend con React',
                'codigoCurso' => 'JS-ADV',
                'descripcionC' => 'Aprende React desde las bases hasta hooks avanzados y gestión del estado.',
                'fecha_ini' => $mayo_inicio->copy()->addDays(5),
                'fecha_fin' => $mayo_inicio->copy()->addWeeks(10),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 70,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Intermedio',
                'precio' => 160.00,
                'imagen' => 'cursos/react.jpg',
                'duracion' => 55,
                'cupos' => 45,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $mayo_inicio,
                'updated_at' => $mayo_inicio,
            ],
            [
                'nombreCurso' => 'Bases de Datos con MongoDB',
                'codigoCurso' => 'DB-SQL',
                'descripcionC' => 'Domina NoSQL y estructura bases de datos escalables para la web moderna.',
                'fecha_ini' => $abril_inicio->copy()->subDays(10),
                'fecha_fin' => $abril_inicio->copy()->addWeeks(4),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 75,
                'formato' => 'híbrido',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Avanzado',
                'precio' => 190.00,
                'imagen' => 'cursos/mongodb.jpg',
                'duracion' => 35,
                'cupos' => 25,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => true,
                'created_at' => $abril_inicio->copy()->subDays(20),
                'updated_at' => $abril_inicio->copy()->subDays(20),
            ],
            [
                'nombreCurso' => 'Ilustración Digital con Procreate',
                'codigoCurso' => 'ILL-2D',
                'descripcionC' => 'Crea impresionantes ilustraciones desde tu iPad, técnicas de color y sombreado.',
                'fecha_ini' => $junio_inicio->copy()->addDays(2),
                'fecha_fin' => $junio_inicio->copy()->addWeeks(6),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 60,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Jóvenes y Adultos',
                'nivel' => 'Principiante',
                'precio' => 110.00,
                'imagen' => 'cursos/procreate.jpg',
                'duracion' => 30,
                'cupos' => 50,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $junio_inicio,
                'updated_at' => $junio_inicio,
            ],
            [
                'nombreCurso' => 'Inglés Intermedio B1',
                'codigoCurso' => 'ENG-B1',
                'descripcionC' => 'Mejora tu fluidez y comprensión lectora para un desempeño profesional global.',
                'fecha_ini' => $abril_inicio,
                'fecha_fin' => $abril_inicio->copy()->addWeeks(12),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 80,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Intermedio',
                'precio' => 250.00,
                'imagen' => 'cursos/english.jpg',
                'duracion' => 80,
                'cupos' => 30,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $abril_inicio->copy()->subDays(10),
                'updated_at' => $abril_inicio->copy()->subDays(10),
            ],
            [
                'nombreCurso' => 'Finanzas Personales e Inversiones',
                'codigoCurso' => 'FIN-PER',
                'descripcionC' => 'Administra tu dinero de forma inteligente, ahorra y realiza tus primeras inversiones.',
                'fecha_ini' => Carbon::now()->subDays(2),
                'fecha_fin' => Carbon::now()->addWeeks(4),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 65,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Principiante',
                'precio' => 90.00,
                'imagen' => 'cursos/finanzas.jpg',
                'duracion' => 20,
                'cupos' => 100,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
            [
                'nombreCurso' => 'Alimentación Consciente y Nutrición',
                'codigoCurso' => 'NUT-01',
                'descripcionC' => 'Aprende a nutrir tu cuerpo, diseñar menús equilibrados y vivir más sano.',
                'fecha_ini' => $mayo_inicio->copy()->subDays(15),
                'fecha_fin' => $mayo_inicio->copy()->addDays(15),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 60,
                'formato' => 'presencial',
                'docente_id' => 2,
                'edad_dirigida' => 'General',
                'nivel' => 'General',
                'precio' => 50.00,
                'imagen' => 'cursos/nutricion.jpg',
                'duracion' => 16,
                'cupos' => 40,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => true,
                'created_at' => $mayo_inicio->copy()->subDays(25),
                'updated_at' => $mayo_inicio->copy()->subDays(25),
            ],
            [
                'nombreCurso' => 'Apps Nativas con React Native',
                'codigoCurso' => 'REACT-NAT',
                'descripcionC' => 'Crea verdaderas apps iOS y Android con una base de código en JavaScript.',
                'fecha_ini' => $junio_inicio->copy()->addDays(10),
                'fecha_fin' => $junio_inicio->copy()->addWeeks(8),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 75,
                'formato' => 'virtual',
                'docente_id' => 2,
                'edad_dirigida' => 'Profesionales',
                'nivel' => 'Avanzado',
                'precio' => 220.00,
                'imagen' => 'cursos/react_native.jpg',
                'duracion' => 60,
                'cupos' => 35,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $junio_inicio,
                'updated_at' => $junio_inicio,
            ],
            [
                'nombreCurso' => 'Estrategias de Posicionamiento SEO',
                'codigoCurso' => 'SEO-PRO',
                'descripcionC' => 'Optimiza tu web, estructura contenidos y domina los motores de búsqueda.',
                'fecha_ini' => $mayo_inicio,
                'fecha_fin' => $mayo_inicio->copy()->addWeeks(6),
                'archivoContenidodelCurso' => null,
                'notaAprobacion' => 70,
                'formato' => 'híbrido',
                'docente_id' => 2,
                'edad_dirigida' => 'Adultos',
                'nivel' => 'Intermedio',
                'precio' => 130.00,
                'imagen' => 'cursos/seo.jpg',
                'duracion' => 40,
                'cupos' => 20,
                'visibilidad' => 'Público',
                'tipo' => 'Curso',
                'certificados_activados' => false,
                'created_at' => $mayo_inicio->copy()->subDays(5),
                'updated_at' => $mayo_inicio->copy()->subDays(5),
            ]
        ];

        Cursos::insert($cursos);

        // Mapeo de Categorías para los cursos
        $categoriasMapping = [
            'PY-100' => [10, 21], // Tecnología, Programación Web
            'UX-201' => [11, 27], // Diseño Gráfico, UX/UI
            'FOTO-01' => [11, 28], // Diseño Gráfico, Fotografía
            'MKT-EMP' => [12, 32], // Negocios, Marketing Digital
            'IA-101' => [10, 24], // Tecnología, Inteligencia Artificial
            'CONITE-2026' => [10, 23], // Tecnología, Redes e infraestructura
            'JS-ADV' => [10, 21], // Tecnología, Programación Web
            'DB-SQL' => [10, 22], // Tecnología, Bases de Datos
            'ILL-2D' => [11, 29], // Diseño, Ilustración
            'ENG-B1' => [14, 42], // Idiomas, Inglés
            'FIN-PER' => [12, 33], // Negocios, Finanzas
            'NUT-01' => [15, 47], // Salud, Nutrición
            'REACT-NAT' => [10, 25], // Tecnología, Aplicaciones Móviles
            'SEO-PRO' => [12, 32], // Negocios, Marketing Digital
        ];

        foreach ($categoriasMapping as $codigo => $cats) {
            $curso = Cursos::where('codigoCurso', $codigo)->first();
            if ($curso) {
                $curso->categorias()->sync($cats);
            }
        }
    }
}
