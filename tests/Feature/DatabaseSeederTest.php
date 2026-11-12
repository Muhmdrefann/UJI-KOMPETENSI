<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_one_demo_account_for_each_user_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 6);

        foreach (UserRole::cases() as $role) {
            $this->assertDatabaseHas('users', [
                'email' => "{$role->value}@ujikom.test",
                'role' => $role->value,
                'is_active' => true,
            ]);

            $user = User::query()->where('email', "{$role->value}@ujikom.test")->firstOrFail();

            $this->assertTrue(Hash::check(config('app.demo_user_password'), $user->password));
        }

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 6);
    }
}
