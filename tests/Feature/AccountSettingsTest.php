<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_verified_user_can_open_account_settings(): void
    {
        $user = User::factory()->create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@example.test',
            'identity' => 'SISWA-010',
        ]);

        $this->actingAs($user)
            ->get(route('account.settings'))
            ->assertOk()
            ->assertSee('Pengaturan akun')
            ->assertSee('SISWA-010')
            ->assertSee('siswa@example.test');
    }

    public function test_a_guest_cannot_open_account_settings(): void
    {
        $this->get(route('account.settings'))
            ->assertRedirect(route('login'));
    }

    public function test_an_unverified_user_is_redirected_to_email_verification(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('account.settings'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_a_user_can_update_their_profile_without_changing_their_identity_or_role(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'siswa@example.test',
            'identity' => 'SISWA-011',
            'role' => UserRole::Student,
        ]);

        $response = $this->actingAs($user)->patch(route('account.profile.update'), [
            'name' => 'Nama Baru',
            'email' => ' SISWA@example.test ',
            'current_password' => 'password',
            'identity' => 'ADMIN-999',
            'role' => UserRole::SuperAdmin->value,
            'is_active' => false,
        ]);

        $response->assertRedirect(route('account.settings'));
        $response->assertSessionHas('success', 'Informasi akun berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'siswa@example.test',
            'identity' => 'SISWA-011',
            'role' => UserRole::Student->value,
            'is_active' => true,
        ]);
    }

    public function test_changing_the_email_requires_verification_of_the_new_address(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'old@example.test',
            'identity' => 'SISWA-012',
        ]);

        $response = $this->actingAs($user)->patch(route('account.profile.update'), [
            'name' => $user->name,
            'email' => ' NEW@example.test ',
            'current_password' => 'password',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $response->assertSessionHas('success', 'Email diperbarui. Silakan verifikasi alamat email baru Anda.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'new@example.test',
            'email_verified_at' => null,
        ]);
        Notification::assertSentTo($user->fresh(), VerifyEmail::class);
    }

    public function test_profile_update_rejects_an_email_used_by_another_account(): void
    {
        $user = User::factory()->create(['email' => 'first@example.test']);
        User::factory()->create(['email' => 'taken@example.test']);

        $response = $this->actingAs($user)->patch(route('account.profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'taken@example.test',
            'current_password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => 'first@example.test',
        ]);
    }

    public function test_profile_update_rejects_an_incorrect_current_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'siswa@example.test',
        ]);

        $response = $this->actingAs($user)->patch(route('account.profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'siswa@example.test',
            'current_password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Lama',
        ]);
    }

    public function test_a_user_can_change_their_password_with_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $response = $this->actingAs($user)->patch(route('account.password.update'), [
            'current_password' => 'old-password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'new-secure-password',
        ]);

        $response->assertRedirect(route('account.settings'));
        $response->assertSessionHas('success', 'Kata sandi berhasil diperbarui.');
        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_a_user_cannot_change_their_password_with_an_invalid_confirmation(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $response = $this->actingAs($user)->patch(route('account.password.update'), [
            'current_password' => 'old-password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'different-password',
        ]);

        $response->assertSessionHasErrors('new_password');
        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_a_user_cannot_change_their_password_with_an_incorrect_current_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $response = $this->actingAs($user)->patch(route('account.password.update'), [
            'current_password' => 'incorrect-password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'new-secure-password',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_a_user_cannot_set_a_password_shorter_than_eight_characters(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $response = $this->actingAs($user)->patch(route('account.password.update'), [
            'current_password' => 'old-password',
            'new_password' => 'short',
            'new_password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('new_password');
        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }
}
