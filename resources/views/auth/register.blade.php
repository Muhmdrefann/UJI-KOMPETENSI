@extends('layouts.app')

@section('title', 'Daftar Akun | SaranaSekolah')

@section('content')
    <section class="login-page" aria-label="Daftar akun SaranaSekolah">
        <div class="login-story">
            <div class="login-story-content">
                <span class="login-kicker">
                    <span class="login-kicker-dot" aria-hidden="true"></span>
                    BERGABUNG DENGAN WARGA SEKOLAH
                </span>
                <h1>Mulai peduli, <span>mulai dari sini.</span></h1>
                <p class="login-story-description">Buat akun untuk melaporkan fasilitas yang perlu diperbaiki dan memantau tindak lanjutnya.</p>

                <div class="login-benefits" aria-label="Keuntungan mendaftar">
                    <div class="login-benefit">
                        <span class="login-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M7 3.8h7l4 4v12.4H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="M14 4v4h4M8.5 13h7M8.5 16.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>
                            <strong>Laporkan fasilitas</strong>
                            <small>Sampaikan masalah langsung ke petugas.</small>
                        </span>
                    </div>
                    <div class="login-benefit">
                        <span class="login-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4.5 6.5h15v12h-15zM8 3.8v5.4M16 3.8v5.4M4.5 10h15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="m9 14 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>
                            <strong>Pantau perkembangannya</strong>
                            <small>Dapatkan kabar terbaru melalui email.</small>
                        </span>
                    </div>
                </div>
            </div>

            <div class="login-story-footer">
                <span class="login-footer-mark" aria-hidden="true">S</span>
                <span><strong>SaranaSekolah</strong><small>Peduli fasilitas, peduli sesama.</small></span>
                <svg class="login-footer-decoration" viewBox="0 0 150 150" fill="none" aria-hidden="true">
                    <circle cx="75" cy="75" r="44" stroke="currentColor"/>
                    <circle cx="75" cy="75" r="62" stroke="currentColor"/>
                    <circle cx="75" cy="75" r="80" stroke="currentColor"/>
                </svg>
            </div>
        </div>

        <div class="login-panel">
            <div class="login-card">
                <span class="login-card-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20M9.5 10.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="eyebrow">PENDAFTARAN AKUN BARU</span>
                <h2>Buat akun siswa</h2>
                <p class="login-card-description">Isi data sekolah dan verifikasi email untuk mengaktifkan akun.</p>

                <form method="POST" action="{{ route('register.store') }}" class="login-form register-form">
                    @csrf
                    <div class="login-field">
                        <label for="name">Nama lengkap</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <circle cx="10" cy="6.3" r="3" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M4.5 16.4c.5-2.5 2.4-4 5.5-4s5 1.5 5.5 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama sesuai data sekolah" autocomplete="name" @if ($errors->has('name')) aria-describedby="name-error" aria-invalid="true" @endif required autofocus>
                        </div>
                        @error('name') <span id="name-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-field">
                        <label for="identity">NIS/NIP</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="3.5" y="4.5" width="13" height="11" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <circle cx="7.5" cy="9" r="1.5" stroke="currentColor" stroke-width="1.3"/>
                                <path d="M5.5 13c.3-1.1 1-1.7 2-1.7s1.7.6 2 1.7M11.5 8h2.5M11.5 11h2.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                            </svg>
                            <input id="identity" name="identity" type="text" value="{{ old('identity') }}" placeholder="Masukkan NIS atau NIP" autocomplete="off" @if ($errors->has('identity')) aria-describedby="identity-error" aria-invalid="true" @endif required>
                        </div>
                        @error('identity') <span id="identity-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-field">
                        <label for="email">Email aktif</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="3" y="4.5" width="14" height="11" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="m4 6 6 4.5L16 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" @if ($errors->has('email')) aria-describedby="email-error" aria-invalid="true" @endif required>
                        </div>
                        @error('email') <span id="email-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="4" y="8.5" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M6.5 8.5V6a3.5 3.5 0 0 1 7 0v2.5M10 11.5v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" @if ($errors->has('password')) aria-describedby="password-error" aria-invalid="true" @endif required>
                        </div>
                        @error('password') <span id="password-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="4" y="8.5" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M6.5 8.5V6a3.5 3.5 0 0 1 7 0v2.5m-6 5 1.5 1.5 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                        </div>
                    </div>

                    <button class="button login-submit" type="submit">
                        Daftar dan verifikasi email
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h11m-4.5-4.5L15 10l-4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <p class="login-register-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

                <div class="login-help">
                    <span class="login-help-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M8.2 7.5a1.9 1.9 0 1 1 3.4 1.2c-.8.9-1.6 1-1.6 2.3M10 14h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <p>Akun baru memiliki akses siswa dan aktif setelah email berhasil diverifikasi.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
