<?php

namespace Tests\Feature;

use App\Filament\Resources\StudentAchievements\Pages\CreateStudentAchievement;
use App\Models\StudentAchievement;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StudentAchievementFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_keeps_the_institution_image_first_and_shows_only_ready_student_achievements(): void
    {
        StudentAchievement::query()->create($this->achievementData([
            'student_name' => 'Estudiante de ejemplo 01',
            'career' => 'Medicina Humana',
            'university' => 'Universidad Nacional de San Antonio Abad del Cusco',
            'achievement_type' => 'ingresante',
            'score' => '18.75 / 20',
            'photo_url' => 'https://images.unsplash.com/photo-example.jpg',
            'is_demo' => true,
        ]));

        StudentAchievement::query()->create($this->achievementData([
            'student_name' => 'Estudiante no publicado',
            'is_published' => false,
        ]));

        StudentAchievement::query()->create($this->achievementData([
            'student_name' => 'Estudiante de publicación futura',
            'published_at' => now()->addDay(),
        ]));

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'photo-1509062522246-3755977927d7',
                'Orgullo JESALIANO',
                'Estudiante de ejemplo 01',
                '18.75 / 20',
                'Medicina Humana',
                'Universidad Nacional de San Antonio Abad del Cusco',
            ])
            ->assertSee('Ejemplo de diseño')
            ->assertDontSee('Estudiante no publicado')
            ->assertDontSee('Estudiante de publicación futura');
    }

    public function test_homepage_escapes_student_supplied_content(): void
    {
        StudentAchievement::query()->create($this->achievementData([
            'student_name' => '<script>alert(1)</script>',
            'career' => '<img src=x onerror=alert(1)>',
            'university' => '<svg onload=alert(1)>',
            'photo_alt' => '<script>alert(2)</script>',
        ]));

        $this->get('/')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', escape: false)
            ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', escape: false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', escape: false)
            ->assertSee('&lt;svg onload=alert(1)&gt;', escape: false)
            ->assertDontSee('<script>alert(1)</script>', escape: false)
            ->assertDontSee('<script>alert(2)</script>', escape: false)
            ->assertDontSee('<img src=x onerror=alert(1)>', escape: false)
            ->assertDontSee('<svg onload=alert(1)>', escape: false);
    }

    public function test_filament_editor_can_publish_a_student_achievement(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('super_admin', 'web'));
        Filament::setCurrentPanel(Filament::getPanel('admin-jesal'));
        $this->actingAs($user);

        Livewire::test(CreateStudentAchievement::class)
            ->fillForm([
                'student_name' => 'Estudiante JESAL',
                'career' => 'Ingeniería Civil',
                'university' => 'Universidad Nacional de Ingeniería',
                'achievement_type' => 'primer_puesto',
                'score' => '17.90 / 20',
                'cohort_year' => 2027,
                'photo_url' => 'https://images.unsplash.com/photo-example.jpg',
                'photo_alt' => 'Estudiante en un aula',
                'description' => 'Logro autorizado para publicación.',
                'sort_order' => 1,
                'published_at' => now(),
                'show_on_home' => true,
                'is_published' => true,
                'is_demo' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('student_achievements', [
            'student_name' => 'Estudiante JESAL',
            'achievement_type' => 'primer_puesto',
            'is_published' => true,
            'show_on_home' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function achievementData(array $overrides = []): array
    {
        return array_replace([
            'student_name' => 'Estudiante JESAL',
            'career' => 'Ingeniería Civil',
            'university' => 'Universidad Nacional de Ingeniería',
            'achievement_type' => 'ingresante',
            'score' => '17.90 / 20',
            'cohort_year' => 2026,
            'photo_url' => 'https://images.unsplash.com/photo-example.jpg',
            'photo_alt' => 'Estudiante en un aula',
            'description' => null,
            'is_demo' => false,
            'show_on_home' => true,
            'is_published' => true,
            'sort_order' => 1,
            'published_at' => now()->subDay(),
        ], $overrides);
    }
}
