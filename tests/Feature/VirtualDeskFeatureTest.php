<?php

namespace Tests\Feature;

use App\Filament\Resources\VirtualDeskRequests\Pages\EditVirtualDeskRequest;
use App\Mail\VirtualDeskSubmissionReceipt;
use App\Models\ContentPage;
use App\Models\StudentAchievement;
use App\Models\User;
use App\Models\VirtualDeskRequest;
use App\VirtualDeskStatus;
use Database\Seeders\MesaPartesRoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class VirtualDeskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_submission_stores_a_private_pdf_and_sends_a_receipt(): void
    {
        Mail::fake();
        Storage::fake('local');

        $response = $this->post(route('public.virtual-desk.store'), $this->submissionData([
            'code' => 'FORGED-CODE',
            'status' => VirtualDeskStatus::Attended->value,
            'internal_notes' => 'No debe permitirse desde el formulario.',
        ]));

        $response->assertRedirectToRoute('public.virtual-desk.track');

        $deskRequest = VirtualDeskRequest::query()->sole();
        $this->assertMatchesRegularExpression('/^MP-\d{4}-[A-Z0-9]{10}$/', $deskRequest->code);
        $this->assertSame(VirtualDeskStatus::Received, $deskRequest->status);
        $this->assertNull($deskRequest->internal_notes);
        $this->assertDatabaseHas('virtual_desk_requests', [
            'id' => $deskRequest->id,
            'email' => 'familia@example.com',
            'status' => VirtualDeskStatus::Received->value,
        ]);
        Storage::disk('local')->assertExists($deskRequest->document_path);
        Mail::assertSent(
            VirtualDeskSubmissionReceipt::class,
            fn (VirtualDeskSubmissionReceipt $mail): bool => $mail->deskRequest->is($deskRequest),
        );

        $this->get(route('public.virtual-desk.track'))
            ->assertOk()
            ->assertSeeText($deskRequest->code);
    }

    public function test_public_submission_rejects_missing_fields_without_storing_or_sending(): void
    {
        Mail::fake();
        Storage::fake('local');

        $response = $this->from(route('public.virtual-desk.create'))
            ->followingRedirects()
            ->post(route('public.virtual-desk.store'), []);

        $response->assertOk()
            ->assertSeeText('El campo nombre completo es obligatorio.')
            ->assertSeeText('El campo correo electrónico es obligatorio.')
            ->assertSeeText('El campo documento PDF es obligatorio.');
        $this->assertDatabaseCount('virtual_desk_requests', 0);
        Storage::disk('local')->assertDirectoryEmpty('virtual-desk');
        Mail::assertNothingOutgoing();
    }

    public function test_public_submission_rejects_a_non_pdf_attachment(): void
    {
        Mail::fake();
        Storage::fake('local');

        $response = $this->from(route('public.virtual-desk.create'))
            ->followingRedirects()
            ->post(route('public.virtual-desk.store'), $this->submissionData([
                'document' => UploadedFile::fake()->create('solicitud.txt', 10, 'text/plain'),
            ]));

        $response->assertOk()
            ->assertSeeText('El documento debe ser un archivo PDF.');
        $this->assertDatabaseCount('virtual_desk_requests', 0);
        Storage::disk('local')->assertDirectoryEmpty('virtual-desk');
        Mail::assertNothingOutgoing();
    }

    public function test_applicant_can_track_a_request_with_the_matching_code_and_email(): void
    {
        $deskRequest = $this->createDeskRequest([
            'code' => 'MP-2026-ABC123XYZ0',
            'subject' => 'Solicitud de constancia',
            'internal_notes' => 'Nota privada de secretaría.',
        ]);
        $deskRequest->activities()->create([
            'action' => 'submitted',
            'to_status' => VirtualDeskStatus::Received->value,
        ]);

        $this->post(route('public.virtual-desk.lookup'), [
            'code' => strtolower($deskRequest->code),
            'email' => 'FAMILIA@EXAMPLE.COM',
        ])->assertRedirectToRoute('public.virtual-desk.track');

        $this->get(route('public.virtual-desk.track'))
            ->assertOk()
            ->assertSeeText($deskRequest->code)
            ->assertSeeText('Solicitud de constancia')
            ->assertSeeText('Recibido')
            ->assertSeeText('Historial de atención')
            ->assertDontSeeText('Nota privada de secretaría.')
            ->assertDontSeeText('familia@example.com');
    }

    public function test_applicant_cannot_track_a_request_with_a_different_email(): void
    {
        $deskRequest = $this->createDeskRequest();

        $this->from(route('public.virtual-desk.track'))
            ->followingRedirects()
            ->post(route('public.virtual-desk.lookup'), [
                'code' => $deskRequest->code,
                'email' => 'otra-persona@example.com',
            ])
            ->assertOk()
            ->assertSeeText('No encontramos un expediente con esos datos.')
            ->assertDontSeeText($deskRequest->code);
    }

    public function test_mesa_de_partes_page_link_opens_the_submission_form(): void
    {
        $this->get(route('public.pages.show', ['slug' => 'mesa-de-partes-virtual']))
            ->assertRedirectToRoute('public.virtual-desk.create');
    }

    public function test_mesa_partes_role_can_view_and_update_but_cannot_create_or_delete_requests(): void
    {
        $user = User::factory()->create();
        $this->assignDeskPermissions($user, [
            'ViewAny:VirtualDeskRequest',
            'View:VirtualDeskRequest',
            'Update:VirtualDeskRequest',
        ]);
        $deskRequest = $this->createDeskRequest();

        $this->assertTrue($user->can('viewAny', VirtualDeskRequest::class));
        $this->assertTrue($user->can('view', $deskRequest));
        $this->assertTrue($user->can('update', $deskRequest));
        $this->assertFalse($user->can('create', VirtualDeskRequest::class));
        $this->assertFalse($user->can('delete', $deskRequest));
        $this->assertFalse($user->can('viewAny', ContentPage::class));
        $this->assertFalse($user->can('viewAny', StudentAchievement::class));
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin-jesal')));
    }

    public function test_user_without_request_permissions_is_forbidden_from_downloading_private_documents(): void
    {
        Storage::fake('local');
        $deskRequest = $this->createDeskRequest();
        Storage::disk('local')->put($deskRequest->document_path, '%PDF-1.4 test document');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.virtual-desk.documents.download', ['deskRequest' => $deskRequest]))
            ->assertForbidden();
    }

    public function test_mesa_partes_user_can_manage_only_requests_and_download_private_pdfs(): void
    {
        Storage::fake('local');
        $deskRequest = $this->createDeskRequest();
        $deskRequest->activities()->create([
            'action' => 'submitted',
            'to_status' => VirtualDeskStatus::Received->value,
        ]);
        Storage::disk('local')->put($deskRequest->document_path, '%PDF-1.4 test document');
        $user = User::factory()->create();
        $this->assignDeskPermissions($user, [
            'ViewAny:VirtualDeskRequest',
            'View:VirtualDeskRequest',
            'Update:VirtualDeskRequest',
        ]);

        $this->actingAs($user)
            ->get('/admin-jesal/virtual-desk-requests')
            ->assertOk()
            ->assertSeeText($deskRequest->code);

        $this->get(route('filament.admin-jesal.resources.virtual-desk-requests.view', [
            'record' => $deskRequest,
        ]))
            ->assertOk()
            ->assertSeeText('Descargar PDF')
            ->assertSeeText('Historial de atención');

        $this->get(route('filament.admin-jesal.resources.virtual-desk-requests.edit', [
            'record' => $deskRequest,
        ]))
            ->assertOk()
            ->assertSeeText('Área / oficina asignada');

        $this->get(route('admin.virtual-desk.documents.download', [
            'deskRequest' => $deskRequest,
        ]))
            ->assertDownload('expediente-'.$deskRequest->code.'.pdf')
            ->assertStreamedContent('%PDF-1.4 test document');

        $this->get('/admin-jesal/virtual-desk-requests/create')->assertNotFound();
        $this->get('/admin-jesal/content-pages')->assertForbidden();
        $this->get('/admin-jesal/announcements')->assertForbidden();
        $this->get('/admin-jesal/student-achievements')->assertForbidden();
        $this->get('/admin-jesal/shield/roles')->assertForbidden();
    }

    public function test_role_seeder_grants_super_admin_only_to_the_existing_support_account(): void
    {
        $supportUser = User::factory()->create([
            'email' => 'soporte@jesal.edu.pe',
        ]);

        $this->seed(MesaPartesRoleSeeder::class);

        $this->assertTrue($supportUser->fresh()->hasRole('super_admin'));
        $this->assertTrue($supportUser->fresh()->can('viewAny', StudentAchievement::class));

        $this->actingAs($supportUser->fresh())
            ->get('/admin-jesal/student-achievements')
            ->assertOk()
            ->assertSeeText('Logros estudiantiles');

        $this->assertSame(
            [
                'Update:VirtualDeskRequest',
                'View:VirtualDeskRequest',
                'ViewAny:VirtualDeskRequest',
            ],
            Role::findByName('mesa_partes', 'web')->permissions->pluck('name')->sort()->values()->all(),
        );
    }

    public function test_filament_status_update_records_history_and_resolution_time(): void
    {
        $deskRequest = $this->createDeskRequest();
        $user = User::factory()->create();
        $this->assignDeskPermissions($user, [
            'ViewAny:VirtualDeskRequest',
            'View:VirtualDeskRequest',
            'Update:VirtualDeskRequest',
        ]);
        Filament::setCurrentPanel(Filament::getPanel('admin-jesal'));
        $this->actingAs($user);

        Livewire::test(EditVirtualDeskRequest::class, ['record' => $deskRequest->id])
            ->fillForm([
                'status' => VirtualDeskStatus::Attended->value,
                'assigned_area' => 'Secretaría',
                'internal_notes' => 'Se atendió la solicitud.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $deskRequest->refresh();
        $this->assertSame(VirtualDeskStatus::Attended, $deskRequest->status);
        $this->assertNotNull($deskRequest->resolved_at);
        $this->assertDatabaseHas('virtual_desk_activities', [
            'virtual_desk_request_id' => $deskRequest->id,
            'user_id' => $user->id,
            'action' => 'transferred',
            'from_status' => VirtualDeskStatus::Received->value,
            'to_status' => VirtualDeskStatus::Attended->value,
            'to_area' => 'Secretaría',
        ]);
    }

    public function test_filament_requires_an_area_when_a_request_is_derived(): void
    {
        $deskRequest = $this->createDeskRequest();
        $user = User::factory()->create();
        $this->assignDeskPermissions($user, [
            'ViewAny:VirtualDeskRequest',
            'View:VirtualDeskRequest',
            'Update:VirtualDeskRequest',
        ]);
        Filament::setCurrentPanel(Filament::getPanel('admin-jesal'));
        $this->actingAs($user);

        Livewire::test(EditVirtualDeskRequest::class, ['record' => $deskRequest->id])
            ->fillForm([
                'status' => VirtualDeskStatus::Derived->value,
                'assigned_area' => null,
            ])
            ->call('save')
            ->assertHasFormErrors(['assigned_area' => 'required']);

        $this->assertSame(VirtualDeskStatus::Received, $deskRequest->fresh()->status);
        $this->assertDatabaseCount('virtual_desk_activities', 0);
    }

    public function test_receipt_escapes_applicant_name_and_request_subject(): void
    {
        $deskRequest = $this->createDeskRequest([
            'full_name' => '<script>alert(1)</script>',
            'subject' => '<img src=x onerror=alert(1)>',
        ]);

        $mail = new VirtualDeskSubmissionReceipt($deskRequest);
        $mail->assertSeeInHtml('<script>alert(1)</script>');
        $mail->assertSeeInHtml('<img src=x onerror=alert(1)>');
        $mail->assertDontSeeInHtml('<script>alert(1)</script>', escape: false);
        $mail->assertDontSeeInHtml('<img src=x onerror=alert(1)>', escape: false);
    }

    /**
     * @return array<string, mixed>
     */
    private function submissionData(array $overrides = []): array
    {
        return array_replace([
            'full_name' => 'Familia JESAL',
            'email' => 'familia@example.com',
            'phone' => '999111222',
            'subject' => 'Solicitud de información',
            'description' => 'Solicito información sobre el trámite.',
            'document' => UploadedFile::fake()->create('solicitud.pdf', 20, 'application/pdf'),
            'privacy' => '1',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createDeskRequest(array $overrides = []): VirtualDeskRequest
    {
        return VirtualDeskRequest::query()->create(array_replace([
            'code' => 'MP-2026-TESTCODE1234',
            'full_name' => 'Familia JESAL',
            'email' => 'familia@example.com',
            'phone' => '999111222',
            'subject' => 'Solicitud de información',
            'description' => 'Solicito información sobre el trámite.',
            'document_path' => 'virtual-desk/solicitud.pdf',
            'status' => VirtualDeskStatus::Received,
            'received_at' => now(),
        ], $overrides));
    }

    /**
     * @param  list<string>  $permissionNames
     */
    private function assignDeskPermissions(User $user, array $permissionNames): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permissions = collect($permissionNames)
            ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));
        $role = Role::findOrCreate('mesa_partes', 'web');
        $role->syncPermissions($permissions);
        $user->assignRole($role);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
