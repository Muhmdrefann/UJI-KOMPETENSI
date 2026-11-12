<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\FacilityCategory;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_log_in_with_their_school_identity(): void
    {
        $user = User::factory()->create([
            'identity' => 'SISWA-001',
            'password' => 'school-password',
        ]);

        $response = $this->post(route('login.store'), [
            'identifier' => 'SISWA-001',
            'password' => 'school-password',
        ]);

        $response->assertRedirect(route('reports.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_users_cannot_log_in(): void
    {
        User::factory()->create([
            'identity' => 'SISWA-002',
            'is_active' => false,
            'password' => 'school-password',
        ]);

        $this->post(route('login.store'), [
            'identifier' => 'SISWA-002',
            'password' => 'school-password',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest();
    }

    public function test_a_user_can_submit_a_report_with_compressed_private_photos(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $user = User::factory()->create();
        $category = FacilityCategory::query()->create(['name' => 'Kelistrikan']);

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'title' => 'Lampu kelas mati',
            'category_id' => $category->id,
            'location' => 'Gedung A, ruang 12',
            'description' => 'Lampu tidak menyala sejak pagi.',
            'reporter_urgency' => 'medium',
            'is_anonymous' => '1',
            'photos' => [UploadedFile::fake()->image('lampu.jpg', 32, 32)],
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $report = Report::query()->firstOrFail();
        $response->assertRedirect(route('reports.show', $report));
        $this->assertSame('ADU-'.now()->format('Y').'-'.str_pad((string) $report->id, 4, '0', STR_PAD_LEFT), $report->ticket_number);
        $this->assertTrue($report->is_anonymous);
        $this->assertDatabaseHas('report_events', [
            'report_id' => $report->id,
            'status' => 'new',
            'message' => 'Laporan dibuat.',
        ]);
        $this->assertCount(1, $report->attachments);
        $this->assertStringEndsWith('.webp', $report->attachments->first()->path);
        Storage::disk('local')->assertExists($report->attachments->first()->path);
    }

    public function test_reports_and_photos_are_not_visible_to_other_users(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = FacilityCategory::query()->create(['name' => 'Toilet']);
        $report = Report::query()->create([
            'ticket_number' => 'ADU-2026-0001',
            'reporter_id' => $owner->id,
            'category_id' => $category->id,
            'location' => 'Blok B',
            'title' => 'Kran bocor',
            'description' => 'Air terus mengalir.',
            'reporter_urgency' => 'low',
            'status' => 'new',
            'is_anonymous' => false,
        ]);
        $path = 'reports/'.$report->id.'/photo.webp';
        Storage::disk('local')->put($path, 'image');
        $attachment = $report->attachments()->create([
            'uploaded_by' => $owner->id,
            'path' => $path,
            'kind' => 'initial',
        ]);

        $this->actingAs($otherUser)
            ->get(route('reports.show', $report))
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->get(route('attachments.show', $attachment))
            ->assertNotFound();
    }

    public function test_anonymous_reporter_identity_is_visible_only_to_super_admins(): void
    {
        $this->withoutVite();

        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::FacilitiesAdmin]);
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
        $category = FacilityCategory::query()->create(['name' => 'Ruang Kelas']);
        $report = Report::query()->create([
            'ticket_number' => 'ADU-2026-0001',
            'reporter_id' => $owner->id,
            'category_id' => $category->id,
            'location' => 'Kelas 8A',
            'title' => 'Kursi rusak',
            'description' => 'Kaki kursi patah.',
            'reporter_urgency' => 'low',
            'status' => 'new',
            'is_anonymous' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Anonim')
            ->assertDontSee($owner->name);

        $this->actingAs($superAdmin)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee($owner->name);
    }

    public function test_anonymous_reporter_identity_is_hidden_from_facilities_admin_report_list(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create(['name' => 'Nama Pelapor Rahasia']);
        $admin = User::factory()->create(['role' => UserRole::FacilitiesAdmin]);
        $report = $this->makeReport($owner, ['is_anonymous' => true]);

        $this->actingAs($admin)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Pelapor anonim')
            ->assertDontSee('Nama Pelapor Rahasia');

        $this->actingAs(User::factory()->create(['role' => UserRole::SuperAdmin]))
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Nama Pelapor Rahasia');
    }

    public function test_admin_can_verify_and_assign_a_report_to_an_active_technician(): void
    {
        $this->withoutVite();
        Notification::fake();
        $reporter = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::FacilitiesAdmin]);
        $technician = User::factory()->create(['role' => UserRole::Technician]);
        $report = $this->makeReport($reporter);

        $response = $this->actingAs($admin)->patch(route('reports.update', $report), [
            'status' => 'assigned',
            'priority' => 'critical',
            'assigned_to' => $technician->id,
            'due_at' => '2026-11-05T12:00',
        ]);

        $response->assertRedirect(route('reports.show', $report));
        $this->assertSame('assigned', $report->fresh()->status->value);
        $this->assertSame('critical', $report->fresh()->priority->value);
        $this->assertSame($technician->id, $report->fresh()->assigned_to);
        $this->assertDatabaseHas('report_events', [
            'report_id' => $report->id,
            'status' => 'assigned',
        ]);
        Notification::assertSentTo($reporter, ReportStatusChanged::class);
    }

    public function test_assigned_technician_must_upload_repair_evidence_to_complete_a_report(): void
    {
        $this->withoutVite();
        Notification::fake();
        Storage::fake('local');
        $reporter = User::factory()->create();
        $technician = User::factory()->create(['role' => UserRole::Technician]);
        $report = $this->makeReport($reporter, [
            'status' => 'assigned',
            'assigned_to' => $technician->id,
        ]);

        $this->actingAs($technician)
            ->patch(route('reports.update', $report), ['status' => 'completed'])
            ->assertSessionHasErrors('completion_photo');

        $response = $this->actingAs($technician)->patch(route('reports.update', $report), [
            'status' => 'completed',
            'note' => 'Lampu sudah diganti.',
            'completion_photo' => UploadedFile::fake()->image('perbaikan.jpg', 32, 32),
        ]);

        $response->assertRedirect(route('reports.show', $report));
        $this->assertSame('completed', $report->fresh()->status->value);
        $this->assertDatabaseHas('report_attachments', [
            'report_id' => $report->id,
            'kind' => 'repair',
        ]);
        Notification::assertSentTo($reporter, ReportStatusChanged::class);
    }

    public function test_reporter_can_reopen_a_completed_report_with_a_reason(): void
    {
        $this->withoutVite();
        Notification::fake();
        $reporter = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::FacilitiesAdmin]);
        $report = $this->makeReport($reporter, ['status' => 'completed']);

        $this->actingAs($reporter)->patch(route('reports.update', $report), [
            'status' => 'reopened',
            'note' => 'Kerusakan masih terjadi.',
        ])->assertRedirect(route('reports.show', $report));

        $this->assertSame('reopened', $report->fresh()->status->value);
        $this->assertNull($report->fresh()->completed_at);
        $this->assertDatabaseHas('report_events', [
            'report_id' => $report->id,
            'status' => 'reopened',
            'message' => 'Kerusakan masih terjadi.',
        ]);
        Notification::assertSentTo($admin, ReportStatusChanged::class);
    }

    public function test_reporter_can_confirm_a_completed_report_and_submit_a_rating(): void
    {
        $this->withoutVite();
        Notification::fake();
        Storage::fake('local');
        $reporter = User::factory()->create();
        $technician = User::factory()->create(['role' => UserRole::Technician]);
        $report = $this->makeReport($reporter, [
            'status' => 'completed',
            'assigned_to' => $technician->id,
        ]);

        $response = $this->actingAs($reporter)->patch(route('reports.update', $report), [
            'status' => 'completed',
            'score' => 5,
            'comment' => 'Perbaikan cepat dan rapi.',
        ]);

        $response->assertRedirect(route('reports.show', $report));
        $this->assertNotNull($report->fresh()->reporter_confirmed_at);
        $this->assertDatabaseHas('report_ratings', [
            'report_id' => $report->id,
            'score' => 5,
            'comment' => 'Perbaikan cepat dan rapi.',
        ]);
        $this->assertDatabaseHas('report_events', [
            'report_id' => $report->id,
            'status' => 'completed',
            'message' => 'Pelapor mengonfirmasi perbaikan.',
        ]);
        Notification::assertNothingSent();

        $this->actingAs($reporter)->patch(route('reports.update', $report), [
            'status' => 'reopened',
            'note' => 'Masalah kembali muncul.',
        ])->assertRedirect(route('reports.show', $report));

        $this->assertDatabaseMissing('report_ratings', ['report_id' => $report->id]);
        $this->assertNull($report->fresh()->reporter_confirmed_at);

        $this->actingAs($technician)->patch(route('reports.update', $report), [
            'status' => 'completed',
            'completion_photo' => UploadedFile::fake()->image('perbaikan-kedua.jpg', 32, 32),
        ])->assertRedirect(route('reports.show', $report));

        $this->actingAs($reporter)->patch(route('reports.update', $report), [
            'status' => 'completed',
            'score' => 4,
        ])->assertRedirect(route('reports.show', $report));

        $this->assertDatabaseHas('report_ratings', [
            'report_id' => $report->id,
            'score' => 4,
        ]);
    }

    public function test_reporter_must_rate_the_completed_report_with_a_score_from_one_to_five(): void
    {
        $reporter = User::factory()->create();
        $report = $this->makeReport($reporter, ['status' => 'completed']);

        $this->actingAs($reporter)->patch(route('reports.update', $report), [
            'status' => 'completed',
            'score' => 6,
        ])->assertSessionHasErrors('score');

        $this->assertNull($report->fresh()->reporter_confirmed_at);
        $this->assertDatabaseMissing('report_ratings', ['report_id' => $report->id]);
    }

    private function makeReport(User $reporter, array $attributes = []): Report
    {
        $category = FacilityCategory::query()->firstOrCreate(['name' => 'Kelistrikan']);

        return Report::query()->create(array_merge([
            'ticket_number' => 'ADU-2026-'.str_pad((string) (Report::query()->count() + 1), 4, '0', STR_PAD_LEFT),
            'reporter_id' => $reporter->id,
            'category_id' => $category->id,
            'location' => 'Gedung A',
            'title' => 'Lampu kelas mati',
            'description' => 'Lampu tidak menyala.',
            'reporter_urgency' => 'medium',
            'status' => 'new',
            'is_anonymous' => false,
        ], $attributes));
    }
}
