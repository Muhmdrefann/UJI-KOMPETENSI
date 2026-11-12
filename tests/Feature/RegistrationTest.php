<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_open_the_registration_form(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('Buat akun siswa');
        $response->assertSee('NIS/NIP');
    }

    public function test_registration_creates_a_pending_student_and_sends_a_verification_email(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Siswa Baru',
            'identity' => 'SISWA-003',
            'email' => ' siswa.baru@example.test ',
            'password' => 'school-password',
            'password_confirmation' => 'school-password',
            'role' => UserRole::SuperAdmin->value,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Pendaftaran berhasil. Silakan verifikasi email Anda sebelum masuk.');

        $user = User::query()->where('email', 'siswa.baru@example.test')->firstOrFail();

        $this->assertModelExists($user);
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertFalse($user->is_active);
        $this->assertTrue($user->registration_pending);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_registration_rejects_duplicate_email_and_school_identity(): void
    {
        User::factory()->create([
            'email' => 'existing@example.test',
            'identity' => 'SISWA-004',
        ]);

        $response = $this->post(route('register.store'), [
            'name' => 'Pendaftar Duplikat',
            'identity' => 'SISWA-004',
            'email' => 'EXISTING@example.test',
            'password' => 'school-password',
            'password_confirmation' => 'school-password',
        ]);

        $response->assertSessionHasErrors(['email', 'identity']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_a_confirmed_password_of_at_least_eight_characters(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pendaftar Baru',
            'identity' => 'SISWA-005',
            'email' => 'new.student@example.test',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_a_pending_student_can_log_in_but_cannot_access_reports_before_verifying_email(): void
    {
        $user = User::factory()->unverified()->create([
            'identity' => 'SISWA-006',
            'is_active' => false,
            'registration_pending' => true,
            'password' => 'school-password',
        ]);

        $this->post(route('login.store'), [
            'identifier' => $user->identity,
            'password' => 'school-password',
        ])->assertRedirect(route('reports.index'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('reports.index'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_a_signed_verification_link_activates_a_pending_student_account(): void
    {
        $user = User::factory()->unverified()->create([
            'identity' => 'SISWA-007',
            'is_active' => false,
            'registration_pending' => true,
        ]);
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->getKey(), 'hash' => sha1($user->email)],
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect(route('reports.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
            'registration_pending' => false,
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_an_unsigned_verification_link_cannot_activate_a_pending_student_account(): void
    {
        $user = User::factory()->unverified()->create([
            'identity' => 'SISWA-008',
            'is_active' => false,
            'registration_pending' => true,
        ]);

        $this->actingAs($user)
            ->get(route('verification.verify', ['id' => $user->getKey(), 'hash' => sha1($user->email)]))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
            'registration_pending' => true,
            'email_verified_at' => null,
        ]);
    }

    public function test_a_pending_student_can_resend_the_verification_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create([
            'is_active' => false,
            'registration_pending' => true,
        ]);

        $response = $this->actingAs($user)->post(route('verification.send'));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Tautan verifikasi telah dikirim ulang ke email Anda.');
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_an_inactive_staff_account_cannot_log_in(): void
    {
        $user = User::factory()->unverified()->create([
            'role' => UserRole::FacilitiesAdmin,
            'identity' => 'ADMIN-001',
            'is_active' => false,
            'registration_pending' => false,
            'password' => 'school-password',
        ]);

        $this->post(route('login.store'), [
            'identifier' => $user->identity,
            'password' => 'school-password',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest();
    }
}
