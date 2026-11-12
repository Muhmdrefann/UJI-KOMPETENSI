@extends('layouts.app')

@section('title', 'Pengaturan Akun | SaranaSekolah')

@section('content')
    <section class="account-settings-page">
        <header class="account-settings-hero">
            <span class="dashboard-hero-kicker">
                <span aria-hidden="true"></span>
                KEAMANAN DAN PROFIL
            </span>
            <h1>Pengaturan akun</h1>
            <p>Kelola informasi profil dan jaga keamanan akun SaranaSekolah Anda.</p>
        </header>

        <div class="account-settings-grid">
            <section class="account-settings-card">
                <div class="account-settings-heading">
                    <span class="account-settings-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M5.5 19a6.5 6.5 0 0 1 13 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span>
                        <strong>Informasi profil</strong>
                        <small>Perbarui nama dan email yang digunakan pada akun.</small>
                    </span>
                </div>

                <form method="POST" action="{{ route('account.profile.update') }}" class="account-settings-form">
                    @csrf
                    @method('PATCH')
                    <div class="report-form-fields">
                        <div class="report-form-field">
                            <label for="name">Nama lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="report-form-field">
                            <label for="identity">NIS/NIP</label>
                            <input id="identity" type="text" value="{{ $user->identity ?: 'Belum diatur' }}" disabled>
                            <span class="account-field-hint">NIS/NIP tidak dapat diubah dari pengaturan akun.</span>
                        </div>

                        <div class="report-form-field">
                            <label for="email">Alamat email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            <span class="account-field-hint">Mengubah email akan meminta verifikasi ulang.</span>
                        </div>

                        <div class="report-form-field">
                            <label for="profile_current_password">Kata sandi saat ini</label>
                            <input id="profile_current_password" name="current_password" type="password" autocomplete="current-password" required>
                            @error('current_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button class="button account-settings-submit" type="submit">Simpan perubahan profil</button>
                </form>
            </section>

            <section class="account-settings-card">
                <div class="account-settings-heading">
                    <span class="account-settings-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span>
                        <strong>Ubah kata sandi</strong>
                        <small>Gunakan kata sandi kuat yang belum pernah digunakan sebelumnya.</small>
                    </span>
                </div>

                <form method="POST" action="{{ route('account.password.update') }}" class="account-settings-form">
                    @csrf
                    @method('PATCH')
                    <div class="report-form-fields">
                        <div class="report-form-field">
                            <label for="password_current_password">Kata sandi saat ini</label>
                            <input id="password_current_password" name="current_password" type="password" autocomplete="current-password" required>
                            @error('current_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="report-form-field">
                            <label for="new_password">Kata sandi baru</label>
                            <input id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" required>
                            @error('new_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="report-form-field">
                            <label for="new_password_confirmation">Konfirmasi kata sandi baru</label>
                            <input id="new_password_confirmation" name="new_password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>

                    <button class="button account-settings-submit" type="submit">Perbarui kata sandi</button>
                </form>
            </section>
        </div>
    </section>
@endsection
