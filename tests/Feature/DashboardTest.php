<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\FacilityCategory;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_facilities_admin_can_view_report_summary_metrics(): void
    {
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-11-10 12:00:00'));
        $admin = User::factory()->create(['role' => UserRole::FacilitiesAdmin]);
        $reporter = User::factory()->create();
        $category = FacilityCategory::query()->create(['name' => 'Kelistrikan']);

        $firstReport = Report::query()->create([
            'ticket_number' => 'ADU-2026-0001',
            'reporter_id' => $reporter->id,
            'category_id' => $category->id,
            'location' => 'Gedung A',
            'title' => 'Lampu kelas mati',
            'description' => 'Lampu tidak menyala.',
            'reporter_urgency' => 'high',
            'priority' => 'critical',
            'status' => 'new',
        ]);
        $firstReport->forceFill([
            'created_at' => Carbon::parse('2026-11-10 08:00:00'),
            'due_at' => Carbon::parse('2026-11-10 11:00:00'),
        ])->saveQuietly();
        $initialEvent = $firstReport->events()->create([
            'user_id' => $admin->id,
            'status' => 'new',
            'message' => 'Laporan dibuat.',
        ]);
        $initialEvent->forceFill(['created_at' => Carbon::parse('2026-11-10 08:00:00')])->saveQuietly();
        $responseEvent = $firstReport->events()->create([
            'user_id' => $admin->id,
            'status' => 'verified',
            'message' => 'Laporan ditinjau.',
        ]);
        $responseEvent->forceFill(['created_at' => Carbon::parse('2026-11-10 10:00:00')])->saveQuietly();

        $completedReport = Report::query()->create([
            'ticket_number' => 'ADU-2026-0002',
            'reporter_id' => $reporter->id,
            'category_id' => $category->id,
            'location' => 'Gedung B',
            'title' => 'Kipas rusak',
            'description' => 'Kipas tidak berfungsi.',
            'reporter_urgency' => 'medium',
            'priority' => 'medium',
            'status' => 'completed',
        ]);
        $completedReport->forceFill([
            'created_at' => Carbon::parse('2026-11-10 08:00:00'),
            'completed_at' => Carbon::parse('2026-11-10 11:00:00'),
        ])->saveQuietly();

        $this->actingAs($admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('Ringkasan fasilitas')
            ->assertSee('Kelistrikan')
            ->assertSee('Gedung A')
            ->assertViewHas('summary', fn (array $summary): bool => $summary['total_reports'] === 2
                && $summary['statuses']['new'] === 1
                && $summary['statuses']['completed'] === 1
                && $summary['priorities']['critical'] === 1
                && $summary['overdue_reports'] === 1
                && $summary['average_response_hours'] === 2.0
                && $summary['average_resolution_hours'] === 3.0);
    }

    public function test_principal_can_view_the_dashboard_but_students_cannot(): void
    {
        $this->withoutVite();
        $principal = User::factory()->create(['role' => UserRole::Principal]);
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($principal)
            ->get(route('dashboard.index'))
            ->assertOk();

        $this->actingAs($student)
            ->get(route('dashboard.index'))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_to_sign_in_before_opening_the_dashboard(): void
    {
        $this->get(route('dashboard.index'))
            ->assertRedirect(route('login'));
    }
}
