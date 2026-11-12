<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            'Ruang Kelas',
            'Toilet',
            'Laboratorium',
            'Perpustakaan',
            'Lapangan/Olahraga',
            'Kelistrikan',
            'Air & Sanitasi',
            'Kantin',
            'Keamanan',
            'Taman & Kebersihan',
            'Lainnya',
        ] as $name) {
            DB::table('facility_categories')->updateOrInsert(
                ['name' => $name],
                ['is_active' => true, 'updated_at' => now(), 'created_at' => now()],
            );
        }

        if (app()->isProduction()) {
            return;
        }

        $demoUserPassword = config('app.demo_user_password');

        if (! is_string($demoUserPassword) || $demoUserPassword === '') {
            return;
        }

        foreach (UserRole::cases() as $role) {
            User::firstOrCreate(
                ['email' => "{$role->value}@ujikom.test"],
                [
                    'name' => "{$role->label()} Demo",
                    'role' => $role,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => $demoUserPassword,
                ],
            );
        }
    }
}
