<?php

namespace Tests\Feature;

use App\Models\FacilityCategory;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_view_only_their_own_notifications(): void
    {
        $this->withoutVite();
        $recipient = User::factory()->create();
        $otherUser = User::factory()->create();
        $report = $this->makeReport($recipient);
        $recipient->notify(new ReportStatusChanged($report));
        $otherUser->notify(new ReportStatusChanged($report));

        $this->actingAs($recipient)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Lampu kelas mati')
            ->assertSee($report->ticket_number)
            ->assertViewHas('notifications', fn ($notifications): bool => $notifications->total() === 1);
    }

    public function test_opening_a_notification_marks_it_as_read_and_opens_its_report(): void
    {
        $recipient = User::factory()->create();
        $report = $this->makeReport($recipient);
        $recipient->notify(new ReportStatusChanged($report));
        $notification = $recipient->notifications()->firstOrFail();

        $response = $this->actingAs($recipient)
            ->patch(route('notifications.read', $notification->id));

        $response->assertRedirect(route('reports.show', $report));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_a_user_cannot_open_another_users_notification(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $report = $this->makeReport($owner);
        $owner->notify(new ReportStatusChanged($report));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($otherUser)
            ->patch(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_guests_are_redirected_before_opening_the_notification_inbox(): void
    {
        $this->get(route('notifications.index'))
            ->assertRedirect(route('login'));
    }

    private function makeReport(User $reporter): Report
    {
        $category = FacilityCategory::query()->create(['name' => 'Kelistrikan']);

        return Report::query()->create([
            'ticket_number' => 'ADU-2026-0001',
            'reporter_id' => $reporter->id,
            'category_id' => $category->id,
            'location' => 'Gedung A',
            'title' => 'Lampu kelas mati',
            'description' => 'Lampu tidak menyala.',
            'reporter_urgency' => 'medium',
            'status' => 'new',
        ]);
    }
}
