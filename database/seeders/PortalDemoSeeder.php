<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ContentPage;
use App\Models\StudentAchievement;
use Illuminate\Database\Seeder;

class PortalDemoSeeder extends Seeder
{
    private const MENU_ITEMS = [
        'historia' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 1],
        'organigrama' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 2],
        'vision-mision' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 3],
        'directorio' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 4],
        'mensaje-directora' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 5],
        'por-que-elegirnos' => ['menu_group' => 'nosotros', 'menu_subgroup' => null, 'menu_order' => 6],
        'programa-de-estudios' => ['menu_group' => 'gestion-institucional', 'menu_subgroup' => 'Procesos académicos', 'menu_order' => 1],
        'admision-2027-i' => ['menu_group' => 'gestion-institucional', 'menu_subgroup' => 'Procesos académicos', 'menu_order' => 2],
        'matricula' => ['menu_group' => 'gestion-institucional', 'menu_subgroup' => 'Procesos académicos', 'menu_order' => 3],
        'reglamento-institucional' => ['menu_group' => 'gestion-institucional', 'menu_subgroup' => 'Documentos de gestión', 'menu_order' => 4],
        'manual-procesos-academicos' => ['menu_group' => 'gestion-institucional', 'menu_subgroup' => 'Documentos de gestión', 'menu_order' => 5],
        'convocatorias' => ['menu_group' => 'de-interes', 'menu_subgroup' => null, 'menu_order' => 1],
        'talleres' => ['menu_group' => 'de-interes', 'menu_subgroup' => null, 'menu_order' => 2],
        'convenios' => ['menu_group' => 'de-interes', 'menu_subgroup' => null, 'menu_order' => 3],
        'logros-estudiantes' => ['menu_group' => 'de-interes', 'menu_subgroup' => null, 'menu_order' => 4],
        'mesa-de-partes-virtual' => ['menu_group' => 'entorno-virtual', 'menu_subgroup' => null, 'menu_order' => 1],
        'biblioteca-virtual' => ['menu_group' => 'entorno-virtual', 'menu_subgroup' => null, 'menu_order' => 2],
    ];

    public function run(): void
    {
        $pages = [
            [
                'title' => 'Historia',
                'slug' => 'historia',
                'category' => 'nosotros',
                'excerpt' => 'Conoce la historia y los hitos de nuestra comunidad educativa.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Aquí se publicará la reseña histórica oficial de I.E.P. JESAL. Reemplaza este texto con los hitos y fechas verificados por la institución.',
            ],
            [
                'title' => 'Organigrama',
                'slug' => 'organigrama',
                'category' => 'nosotros',
                'excerpt' => 'Consulta la estructura institucional de I.E.P. JESAL.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Sube el organigrama vigente en PDF o imagen desde Filament y reemplaza este texto de muestra.',
            ],
            [
                'title' => 'Visión y misión',
                'slug' => 'vision-mision',
                'category' => 'nosotros',
                'excerpt' => 'La visión y misión orientan nuestro trabajo educativo.',
                'body' => "VISIÓN (MUESTRA): formar estudiantes íntegros, comprometidos con su aprendizaje y su comunidad.\n\nMISIÓN (MUESTRA): brindar una educación de calidad con formación en valores y acompañamiento cercano.\n\nReemplaza estos textos de demostración por la versión institucional aprobada.",
            ],
            [
                'title' => 'Directorio',
                'slug' => 'directorio',
                'category' => 'nosotros',
                'excerpt' => 'Información de contacto de la comunidad educativa.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Agrega aquí los cargos y datos de contacto oficiales de la plana directiva y docente.',
            ],
            [
                'title' => 'Mensaje de la directora',
                'slug' => 'mensaje-directora',
                'category' => 'nosotros',
                'excerpt' => 'Un saludo de bienvenida a las familias y estudiantes.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Este espacio está preparado para el mensaje de la directora. Añade el nombre y el texto aprobados por la institución antes de publicarlo.',
            ],
            [
                'title' => 'Por qué elegirnos',
                'slug' => 'por-que-elegirnos',
                'category' => 'nosotros',
                'excerpt' => 'Una propuesta educativa con valores, cercanía y exigencia.',
                'body' => "Nuestra propuesta se apoya en tres pilares: formación en valores e integral, acompañamiento personalizado y educación de calidad con exigencia.\n\nCONTENIDO DE DEMOSTRACIÓN. Completa esta sección con información institucional verificada.",
            ],
            [
                'title' => 'Programa de estudios',
                'slug' => 'programa-de-estudios',
                'category' => 'academico',
                'excerpt' => 'Conoce la propuesta para Inicial, Primaria y Secundaria.',
                'body' => 'La institución brinda los niveles de Inicial, Primaria y Secundaria. CONTENIDO DE DEMOSTRACIÓN: añade aquí los programas, enfoques y mallas curriculares oficiales.',
            ],
            [
                'title' => 'Admisión 2027-I',
                'slug' => 'admision-2027-i',
                'category' => 'academico',
                'excerpt' => 'Solicita orientación para el proceso de admisión 2027-I.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Completa los requisitos, fechas, vacantes y pasos del proceso con información oficial. Para informes, comunícate al 992 123 985 o al 906 928 177.',
            ],
            [
                'title' => 'Matrícula',
                'slug' => 'matricula',
                'category' => 'academico',
                'excerpt' => 'Información y orientación para el proceso de matrícula.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Añade aquí los requisitos y pasos vigentes para matrícula y ratificación.',
            ],
            [
                'title' => 'Reglamento institucional',
                'slug' => 'reglamento-institucional',
                'category' => 'gestion',
                'excerpt' => 'Consulta el reglamento institucional vigente.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Sube el PDF oficial y completa el año o periodo de vigencia desde Filament.',
            ],
            [
                'title' => 'Manual de procesos académicos',
                'slug' => 'manual-procesos-academicos',
                'category' => 'gestion',
                'excerpt' => 'Consulta el manual de procesos académicos vigente.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Sube el PDF oficial y completa el año o periodo de vigencia desde Filament.',
            ],
            [
                'title' => 'Convocatorias',
                'slug' => 'convocatorias',
                'category' => 'gestion',
                'excerpt' => 'Revisa convocatorias y avisos publicados por la institución.',
                'body' => 'Las convocatorias publicadas se mostrarán debajo de esta presentación. Los avisos de esta página son datos de demostración.',
            ],
            [
                'title' => 'Talleres',
                'slug' => 'talleres',
                'category' => 'gestion',
                'excerpt' => 'Actividades y talleres para nuestra comunidad educativa.',
                'body' => 'Los talleres publicados se mostrarán debajo de esta presentación. Los avisos de esta página son datos de demostración.',
            ],
            [
                'title' => 'Convenios',
                'slug' => 'convenios',
                'category' => 'gestion',
                'excerpt' => 'Conoce los convenios y alianzas institucionales.',
                'body' => 'Los convenios publicados se mostrarán debajo de esta presentación. Los avisos de esta página son datos de demostración.',
            ],
            [
                'title' => 'Seguimiento a egresados – Logros de estudiantes',
                'slug' => 'logros-estudiantes',
                'category' => 'gestion',
                'excerpt' => 'Celebramos el esfuerzo y los logros de nuestros estudiantes y egresados.',
                'body' => 'Los logros publicados se mostrarán debajo de esta presentación. Los avisos de esta página son datos de demostración; reemplázalos por resultados verificados.',
            ],
            [
                'title' => 'Mesa de partes virtual',
                'slug' => 'mesa-de-partes-virtual',
                'category' => 'entorno',
                'excerpt' => 'Canal de atención institucional para la presentación de documentos.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Esta página informativa es editable desde Filament. El formulario de envío y seguimiento de expedientes se habilitará en una fase posterior.',
            ],
            [
                'title' => 'Biblioteca virtual',
                'slug' => 'biblioteca-virtual',
                'category' => 'entorno',
                'excerpt' => 'Recursos de consulta para acompañar el aprendizaje.',
                'body' => 'CONTENIDO DE DEMOSTRACIÓN. Esta página informativa es editable desde Filament. El catálogo descargable y sus filtros por nivel y grado se habilitarán en una fase posterior.',
            ],
        ];

        foreach ($pages as $page) {
            $menuItem = self::MENU_ITEMS[$page['slug']];
            $contentPage = ContentPage::query()->firstOrCreate(
                ['slug' => $page['slug']],
                [
                    ...$page,
                    ...$menuItem,
                    'is_published' => true,
                    'show_in_menu' => true,
                ],
            );

            if (! $contentPage->wasRecentlyCreated && $contentPage->menu_group === null) {
                $contentPage->fill([
                    ...$menuItem,
                    'show_in_menu' => true,
                ])->save();
            }
        }

        $announcements = [
            [
                'title' => 'Bienvenidos a la comunidad JESAL (muestra)',
                'slug' => 'bienvenida-comunidad-jesal-muestra',
                'category' => 'noticia',
                'excerpt' => 'Un espacio para compartir novedades de la comunidad educativa.',
                'body' => 'PUBLICACIÓN DE DEMOSTRACIÓN. Reemplaza este contenido con una noticia institucional aprobada.',
                'is_featured' => true,
            ],
            [
                'title' => 'Convocatoria de ejemplo — Admisión 2027-I',
                'slug' => 'convocatoria-admision-muestra',
                'category' => 'convocatoria',
                'excerpt' => 'Ejemplo de cómo aparecerá una convocatoria en el portal.',
                'body' => 'PUBLICACIÓN DE DEMOSTRACIÓN. Añade requisitos y fechas oficiales antes de compartir este aviso.',
                'is_featured' => false,
            ],
            [
                'title' => 'Taller para estudiantes (muestra)',
                'slug' => 'taller-estudiantes-muestra',
                'category' => 'taller',
                'excerpt' => 'Ejemplo de ficha para presentar un taller institucional.',
                'body' => 'PUBLICACIÓN DE DEMOSTRACIÓN. Sustituye por el nombre, fecha y descripción confirmados del taller.',
                'is_featured' => false,
            ],
            [
                'title' => 'Alianza educativa (muestra)',
                'slug' => 'alianza-educativa-muestra',
                'category' => 'convenio',
                'excerpt' => 'Ejemplo de presentación de un convenio o alianza.',
                'body' => 'PUBLICACIÓN DE DEMOSTRACIÓN. Sustituye por información de un convenio vigente y autorizado.',
                'is_featured' => false,
            ],
            [
                'title' => 'Logro estudiantil (muestra)',
                'slug' => 'logro-estudiantil-muestra',
                'category' => 'logro',
                'excerpt' => 'Ejemplo para mostrar un logro de estudiantes o egresados.',
                'body' => 'PUBLICACIÓN DE DEMOSTRACIÓN. Reemplaza por un logro verificado y autorizado para su publicación.',
                'is_featured' => false,
            ],
        ];

        foreach ($announcements as $index => $announcement) {
            Announcement::query()->firstOrCreate(
                ['slug' => $announcement['slug']],
                [
                    ...$announcement,
                    'is_published' => true,
                    'published_at' => now()->subDays($index),
                ],
            );
        }

        $studentAchievements = [
            [
                'student_name' => 'Estudiante de ejemplo 01',
                'career' => 'Medicina Humana',
                'university' => 'Universidad Nacional de San Antonio Abad del Cusco',
                'achievement_type' => 'ingresante',
                'score' => '18.75 / 20',
                'cohort_year' => 2026,
                'photo_url' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=85',
                'photo_alt' => 'Foto de ejemplo de una estudiante en un entorno educativo',
                'description' => 'Datos ficticios para mostrar el diseño. Reemplázalos por información verificada y autorizada.',
                'is_demo' => true,
                'show_on_home' => true,
                'is_published' => true,
                'sort_order' => 1,
                'published_at' => now()->subDays(2),
            ],
            [
                'student_name' => 'Estudiante de ejemplo 02',
                'career' => 'Ingeniería Civil',
                'university' => 'Universidad Nacional de Ingeniería',
                'achievement_type' => 'primer_puesto',
                'score' => '17.90 / 20',
                'cohort_year' => 2026,
                'photo_url' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1200&q=85',
                'photo_alt' => 'Foto de ejemplo de estudiantes trabajando en equipo',
                'description' => 'Datos ficticios para mostrar el diseño. Reemplázalos por información verificada y autorizada.',
                'is_demo' => true,
                'show_on_home' => true,
                'is_published' => true,
                'sort_order' => 2,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($studentAchievements as $studentAchievement) {
            StudentAchievement::query()->firstOrCreate(
                [
                    'student_name' => $studentAchievement['student_name'],
                    'cohort_year' => $studentAchievement['cohort_year'],
                ],
                $studentAchievement,
            );
        }
    }
}
