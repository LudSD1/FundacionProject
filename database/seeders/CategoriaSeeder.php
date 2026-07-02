<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();


        $categorias = [

            [10, 'Tecnología e Informática', 'tecnologia-e-informatica',
             'Cursos sobre computación, software y herramientas digitales.', null],

                [20, 'Ofimática',           'ofimatica',
                 'Word, Excel, PowerPoint y herramientas de oficina.', 10],
                [21, 'Programación Web',    'programacion-web',
                 'HTML, CSS, JavaScript, PHP y frameworks modernos.', 10],
                [22, 'Bases de Datos',      'bases-de-datos',
                 'SQL, MySQL, PostgreSQL, MongoDB y diseño de BD.', 10],
                [23, 'Redes e Infraestructura', 'redes-e-infraestructura',
                 'Redes, servidores, cloud computing y ciberseguridad.', 10],
                [24, 'Inteligencia Artificial', 'inteligencia-artificial',
                 'Machine learning, deep learning y automatización con IA.', 10],
                [25, 'Aplicaciones Móviles', 'aplicaciones-moviles',
                 'Desarrollo Android, iOS, Flutter y React Native.', 10],

            // ── 2. DISEÑO Y ARTES VISUALES ───────────────────────────
            [11, 'Diseño y Artes Visuales', 'diseno-y-artes-visuales',
             'Diseño gráfico, digital, fotografía e ilustración.', null],

                [26, 'Diseño Gráfico',      'diseno-grafico',
                 'Photoshop, Illustrator, Canva y diseño editorial.', 11],
                [27, 'Diseño UX/UI',        'diseno-ux-ui',
                 'Experiencia de usuario, Figma, wireframes y prototipos.', 11],
                [28, 'Fotografía',          'fotografia',
                 'Fotografía básica, edición, iluminación y retrato.', 11],
                [29, 'Ilustración Digital', 'ilustracion-digital',
                 'Dibujo digital, Procreate, Clip Studio Paint.', 11],
                [30, 'Video y Edición',     'video-y-edicion',
                 'Premiere, DaVinci Resolve, After Effects y producción.', 11],

            // ── 3. NEGOCIOS Y EMPRENDIMIENTO ─────────────────────────
            [12, 'Negocios y Emprendimiento', 'negocios-y-emprendimiento',
             'Habilidades de negocio, gestión y emprendimiento.', null],

                [31, 'Administración de Empresas', 'administracion-de-empresas',
                 'Gestión empresarial, planificación y liderazgo.', 12],
                [32, 'Marketing Digital',   'marketing-digital',
                 'SEO, redes sociales, email marketing y publicidad online.', 12],
                [33, 'Finanzas y Contabilidad', 'finanzas-y-contabilidad',
                 'Contabilidad básica, finanzas personales y empresariales.', 12],
                [34, 'Ventas y Negociación', 'ventas-y-negociacion',
                 'Técnicas de venta, negociación y atención al cliente.', 12],
                [35, 'Emprendimiento',      'emprendimiento',
                 'Cómo crear y gestionar tu propio negocio desde cero.', 12],
                [36, 'Gestión de Proyectos', 'gestion-de-proyectos',
                 'Metodologías ágiles, Scrum, Kanban y PMI.', 12],

            // ── 4. EDUCACIÓN Y CIENCIAS ──────────────────────────────
            [13, 'Educación y Ciencias', 'educacion-y-ciencias',
             'Cursos académicos y de formación científica.', null],

                [37, 'Matemáticas',         'matematicas',
                 'Aritmética, álgebra, geometría y cálculo.', 13],
                [38, 'Ciencias Naturales',  'ciencias-naturales',
                 'Biología, química, física y ciencias de la tierra.', 13],
                [39, 'Historia y Geografía', 'historia-y-geografia',
                 'Historia universal, geografía y ciencias sociales.', 13],
                [40, 'Pedagogía y Docencia', 'pedagogia-y-docencia',
                 'Técnicas de enseñanza, planificación y evaluación.', 13],
                [41, 'Investigación',       'investigacion',
                 'Metodología de investigación, redacción académica y APA.', 13],

            // ── 5. IDIOMAS ───────────────────────────────────────────
            [14, 'Idiomas', 'idiomas-cursos',
             'Aprende idiomas del mundo desde cero o mejora tu nivel.', null],

                [42, 'Inglés',              'ingles',
                 'Inglés básico, intermedio, avanzado y conversacional.', 14],
                [43, 'Portugués',           'portugues',
                 'Portugués general y orientado a negocios.', 14],
                [44, 'Francés',             'frances',
                 'Francés básico e intermedio.', 14],
                [45, 'Italiano',            'italiano',
                 'Italiano para viajes y negocios.', 14],
                [46, 'Lengua de Señas',     'lengua-de-senas',
                 'Lengua de señas boliviana (LSB) y comunicación inclusiva.', 14],

            // ── 6. SALUD Y BIENESTAR ─────────────────────────────────
            [15, 'Salud y Bienestar', 'salud-y-bienestar',
             'Cursos de salud física, mental y hábitos de vida saludable.', null],

                [47, 'Nutrición y Alimentación', 'nutricion-y-alimentacion',
                 'Alimentación sana, dietas y educación nutricional.', 15],
                [48, 'Psicología y Salud Mental', 'psicologia-y-salud-mental',
                 'Bienestar emocional, manejo del estrés y habilidades sociales.', 15],
                [49, 'Primeros Auxilios',   'primeros-auxilios',
                 'RCP, atención de emergencias y botiquín básico.', 15],
                [50, 'Actividad Física',    'actividad-fisica',
                 'Ejercicio en casa, deportes y acondicionamiento físico.', 15],

            // ── 7. ARTES Y CULTURA ───────────────────────────────────
            [16, 'Artes y Cultura', 'artes-y-cultura',
             'Música, teatro, escritura y expresión artística.', null],

                [51, 'Música',              'musica',
                 'Teoría musical, canto, guitarra y producción musical.', 16],
                [52, 'Escritura Creativa',  'escritura-creativa',
                 'Redacción, narrativa, poesía y escritura profesional.', 16],
                [53, 'Teatro y Oratoria',   'teatro-y-oratoria',
                 'Expresión corporal, hablar en público y comunicación.', 16],
                [54, 'Artesanía y Manualidades', 'artesania-y-manualidades',
                 'Tejido, cerámica, pintura y trabajos manuales.', 16],

            // ── 8. DERECHO Y CIENCIAS SOCIALES ──────────────────────
            [17, 'Derecho y Ciencias Sociales', 'derecho-y-ciencias-sociales',
             'Formación jurídica, derechos ciudadanos y sociedad.', null],

                [55, 'Derecho Básico',      'derecho-basico',
                 'Introducción al derecho, derechos y obligaciones.', 17],
                [56, 'Derechos Humanos',    'derechos-humanos',
                 'Derechos fundamentales, igualdad y justicia social.', 17],
                [57, 'Trabajo Social',      'trabajo-social',
                 'Intervención social, comunidad y desarrollo humano.', 17],

            // ── 9. MEDIO AMBIENTE Y SOSTENIBILIDAD ───────────────────
            [18, 'Medio Ambiente y Sostenibilidad', 'medio-ambiente-y-sostenibilidad',
             'Educación ambiental, ecología y desarrollo sostenible.', null],

                [58, 'Ecología y Conservación', 'ecologia-y-conservacion',
                 'Biodiversidad, ecosistemas y áreas protegidas.', 18],
                [59, 'Energías Renovables', 'energias-renovables',
                 'Solar, eólica y alternativas energéticas limpias.', 18],
                [60, 'Gestión de Residuos', 'gestion-de-residuos',
                 'Reciclaje, residuos sólidos y economía circular.', 18],

            // ── 10. AGRICULTURA Y GANADERÍA ──────────────────────────
            [19, 'Agricultura y Ganadería', 'agricultura-y-ganaderia',
             'Técnicas agrícolas, pecuarias y producción rural.', null],

                [61, 'Agricultura Orgánica', 'agricultura-organica',
                 'Cultivo sin químicos, compostaje y huertos urbanos.', 19],
                [62, 'Ganadería y Veterinaria', 'ganaderia-y-veterinaria',
                 'Cuidado de animales, producción lechera y avicultura.', 19],
                [63, 'Riego y Suelos',      'riego-y-suelos',
                 'Técnicas de riego, conservación de suelos y fertilización.', 19],
        ];

        foreach ($categorias as [$id, $name, $slug, $description, $parent_id]) {
            // Evitar duplicados si ya existe
            if (DB::table('categoria')->where('id', $id)->exists()) {
                continue;
            }

            DB::table('categoria')->insert([
                'id'          => $id,
                'name'        => $name,
                'slug'        => $slug,
                'description' => $description,
                'image'       => null,
                'parent_id'   => $parent_id,
                'created_at'  => $now,
                'updated_at'  => $now,
                'deleted_at'  => null,
            ]);
        }
    }
}
