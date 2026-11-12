<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('app:create-super-admin')]
#[Description('Create the first super admin account interactively')]
class CreateSuperAdmin extends Command
{
    public function handle(): int
    {
        $attributes = [
            'name' => $this->ask('Nama lengkap'),
            'email' => strtolower((string) $this->ask('Email sekolah')),
            'identity' => $this->ask('NIS/NIP (opsional)') ?: null,
        ];

        $validator = Validator::make($attributes, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'identity' => ['nullable', 'string', 'max:255', 'unique:users,identity'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi (minimal 12 karakter)');

        if (! is_string($password) || mb_strlen($password) < 12) {
            $this->error('Kata sandi harus memiliki minimal 12 karakter.');

            return self::FAILURE;
        }

        if (! hash_equals($password, (string) $this->secret('Ulangi kata sandi'))) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        User::query()->create([
            ...$attributes,
            'role' => UserRole::SuperAdmin,
            'is_active' => true,
            'password' => $password,
        ]);

        $this->info('Akun super admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
