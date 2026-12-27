<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\ContentPage;
use App\Models\StudentAchievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_published_announcements_only(): void
    {
        Announcement::create([
            'title' => 'Feria de ciencias',
            'slug' => 'feria-de-ciencias',
            'category' => 'noticia',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        Announcement::create([
            'title' => 'Borrador interno',
            'slug' => 'borrador-interno',
            'category' => 'noticia',
            'is_published' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Feria de ciencias')
            ->assertDontSee('Borrador interno');
    }

    public function test_institutional_page_can_be_published_and_displayed(): void
    {
        ContentPage::create([
            'title' => 'Nuestra historia',
            'slug' => 'historia',
            'category' => 'nosotros',
            'body' => 'Una historia institucional para compartir.',
            'is_published' => true,
        ]);

        $this->get(route('public.pages.show', ['slug' => 'historia']))
            ->assertOk()
            ->assertSee('Una historia institucional para compartir.');
    }

    public function test_unpublished_announcement_is_not_publicly_accessible(): void
    {
        Announcement::create([
            'title' => 'Convocatoria privada',
            'slug' => 'convocatoria-privada',
            'category' => 'convocatoria',
            'is_published' => false,
        ]);

        $this->get(route('public.announcements.show', ['slug' => 'convocatoria-privada']))
            ->assertNotFound();
    }

    public function test_published_announcement_detail_is_rendered(): void
    {
        Announcement::create([
            'title' => 'Logro estudiantil',
            'slug' => 'logro-estudiantil',
            'category' => 'logro',
            'body' => 'Celebramos el esfuerzo de nuestra comunidad.',
            'is_published' => true,
        ]);

        $this->get(route('public.announcements.show', ['slug' => 'logro-estudiantil']))
            ->assertOk()
            ->assertSee('Celebramos el esfuerzo de nuestra comunidad.');
    }

    public function test_published_announcement_renders_its_image_gallery(): void
    {
        $announcement = Announcement::create([
            'title' => 'Ciclo de verano',
            'slug' => 'ciclo-de-verano',
            'category' => 'convocatoria',
            'cover_image' => 'announcements/portada.webp',
            'images' => [
                'announcements/gallery/actividad-1.webp',
                'announcements/gallery/actividad-2.webp',
            ],
            'is_published' => true,
        ]);

        $this->get(route('public.announcements.show', ['slug' => $announcement->slug]))
            ->assertOk()
            ->assertSee(asset('storage/announcements/gallery/actividad-1.webp'), false)
            ->assertSee(asset('storage/announcements/gallery/actividad-2.webp'), false)
            ->assertSee('data-gallery-carousel', false)
            ->assertSee('data-gallery-thumbnail', false)
            ->assertSee('data-gallery-dialog', false);

        $this->assertSame([
            'announcements/gallery/actividad-1.webp',
            'announcements/gallery/actividad-2.webp',
        ], $announcement->fresh()->images);
    }

    public function test_published_announcement_renders_editable_content_blocks(): void
    {
        $announcement = Announcement::create([
            'title' => 'Convocatoria con bloques',
            'slug' => 'convocatoria-con-bloques',
            'category' => 'convocatoria',
            'content_blocks' => [
                [
                    'type' => 'text',
                    'data' => [
                        'heading' => 'Información importante',
                        'content' => '<p>Inscripciones disponibles para el nuevo ciclo.</p>',
                    ],
                ],
                [
                    'type' => 'document',
                    'data' => [
                        'title' => 'Cronograma',
                        'description' => 'Fechas del ciclo',
                        'file' => 'content-blocks/documents/cronograma.pdf',
                    ],
                ],
                [
                    'type' => 'faq',
                    'data' => [
                        'title' => 'Preguntas frecuentes',
                        'items' => [
                            [
                                'question' => '¿Dónde puedo inscribirme?',
                                'answer' => 'En la institución o mediante WhatsApp.',
                            ],
                        ],
                    ],
                ],
            ],
            'is_published' => true,
        ]);

        $this->get(route('public.announcements.show', ['slug' => $announcement->slug]))
            ->assertOk()
            ->assertSee('Información importante')
            ->assertSee('Inscripciones disponibles para el nuevo ciclo.')
            ->assertSee('Cronograma')
            ->assertSee('¿Dónde puedo inscribirme?');
    }

    public function test_navigation_contains_all_requested_menu_sections(): void
    {
        Artisan::call('db:seed');

        $this->get('/')
            ->assertOk()
            ->assertSee('Nosotros')
            ->assertSee('Historia')
            ->assertSee('Organigrama')
            ->assertSee('Visión y misión')
            ->assertSee('Directorio')
            ->assertSee('Mensaje de la directora')
            ->assertSee('Por qué elegirnos')
            ->assertSee('Gestión institucional')
            ->assertSee('Procesos académicos')
            ->assertSee('Programa de estudios')
            ->assertSee('Admisión 2027-I')
            ->assertSee('Matrícula')
            ->assertSee('Documentos de gestión')
            ->assertSee('Reglamento institucional')
            ->assertSee('Manual de procesos académicos')
            ->assertSee('De interés')
            ->assertSee('Convocatorias')
            ->assertSee('Talleres')
            ->assertSee('Convenios')
            ->assertSee('Seguimiento a egresados – Logros de estudiantes')
            ->assertSee('Entorno virtual')
            ->assertSee('Mesa de partes virtual')
            ->assertSee('Biblioteca virtual');
    }

    public function test_navigation_uses_page_order_and_hides_unpublished_or_disabled_items(): void
    {
        ContentPage::create([
            'title' => 'Enlace después',
            'slug' => 'enlace-despues',
            'category' => 'gestion',
            'menu_group' => 'gestion-institucional',
            'menu_subgroup' => 'Documentos de gestión',
            'menu_order' => 2,
            'show_in_menu' => true,
            'is_published' => true,
        ]);

        ContentPage::create([
            'title' => 'Enlace primero',
            'slug' => 'enlace-primero',
            'category' => 'gestion',
            'menu_group' => 'gestion-institucional',
            'menu_subgroup' => 'Documentos de gestión',
            'menu_order' => 1,
            'show_in_menu' => true,
            'is_published' => true,
        ]);

        ContentPage::create([
            'title' => 'Enlace sin publicar',
            'slug' => 'enlace-sin-publicar',
            'category' => 'gestion',
            'menu_group' => 'gestion-institucional',
            'menu_order' => 3,
            'show_in_menu' => true,
            'is_published' => false,
        ]);

        ContentPage::create([
            'title' => 'Enlace oculto',
            'slug' => 'enlace-oculto',
            'category' => 'gestion',
            'menu_group' => 'gestion-institucional',
            'menu_order' => 4,
            'show_in_menu' => false,
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Gestión institucional')
            ->assertSee('Documentos de gestión')
            ->assertSeeInOrder(['Enlace primero', 'Enlace después'])
            ->assertDontSee('Enlace sin publicar')
            ->assertDontSee('Enlace oculto');
    }

    public function test_announcement_section_lists_only_its_published_category(): void
    {
        Announcement::create([
            'title' => 'Convocatoria de ejemplo',
            'slug' => 'convocatoria-ejemplo',
            'category' => 'convocatoria',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Taller de ejemplo',
            'slug' => 'taller-ejemplo',
            'category' => 'taller',
            'is_published' => true,
        ]);

        $this->get(route('public.pages.show', ['slug' => 'convocatorias']))
            ->assertOk()
            ->assertSee('Convocatoria de ejemplo')
            ->assertDontSee('Taller de ejemplo');
    }

    public function test_demo_seeder_creates_all_samples_once(): void
    {
        Artisan::call('db:seed');
        Artisan::call('db:seed');

        $this->assertSame(17, ContentPage::query()->count());
        $this->assertSame(5, Announcement::query()->count());
        $this->assertSame(2, StudentAchievement::query()->count());
    }
}
