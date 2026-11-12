@extends('layouts.app')

@section('title', 'Masuk | SaranaSekolah')

@section('content')
    <section class="login-page" aria-label="Masuk ke SaranaSekolah">
        <div class="login-story">
            <div class="login-story-content">
                <span class="login-kicker">
                    <span class="login-kicker-dot" aria-hidden="true"></span>
                    PORTAL WARGA SEKOLAH
                </span>
                <h1>Ruang belajar nyaman, <span>dimulai dari kepedulian.</span></h1>
                <p class="login-story-description">Sampaikan kendala fasilitas dan ikuti proses penanganannya dalam satu tempat.</p>

                <div class="login-benefits" aria-label="Manfaat SaranaSekolah">
                    <div class="login-benefit">
                        <span class="login-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 3.8 19 7v5.1c0 4.1-2.8 6.8-7 8.1-4.2-1.3-7-4-7-8.1V7l7-3.2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>
                            <strong>Laporkan dengan mudah</strong>
                            <small>Sampaikan kondisi fasilitas di sekolah.</small>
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
                            <strong>Pantau tindak lanjut</strong>
                            <small>Lihat perkembangan laporanmu kapan saja.</small>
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
                        <path d="M5 19.5V6.2L12 3l7 3.2v13.3M3.5 19.5h17M8.5 9.2h.01M15.5 9.2h.01M8.5 12.5h.01M15.5 12.5h.01M10 19.5v-3.3h4v3.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
                <h2>Masuk ke akun</h2>
                <p class="login-card-description">Gunakan akun sekolah untuk melanjutkan.</p>

                <form method="POST" action="{{ route('login.store') }}" class="login-form">
                    @csrf
                    <div class="login-field">
                        <label for="identifier">Email atau NIS/NIP</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <circle cx="10" cy="6.3" r="3" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M4.5 16.4c.5-2.5 2.4-4 5.5-4s5 1.5 5.5 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" placeholder="Masukkan email atau NIS/NIP" autocomplete="username" @if ($errors->has('identifier')) aria-describedby="identifier-error" aria-invalid="true" @endif required autofocus>
                        </div>
                        @error('identifier') <span id="identifier-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi</label>
                        <div class="login-input-wrap">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="4" y="8.5" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M6.5 8.5V6a3.5 3.5 0 0 1 7 0v2.5M10 11.5v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" @if ($errors->has('password')) aria-describedby="password-error" aria-invalid="true" @endif required>
                        </div>
                        @error('password') <span id="password-error" class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <label class="login-remember">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya</span>
                    </label>

                    <button class="button login-submit" type="submit">
                        Masuk ke akun
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h11m-4.5-4.5L15 10l-4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <p class="login-register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>

                <div class="login-help">
                    <span class="login-help-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M8.2 7.5a1.9 1.9 0 1 1 3.4 1.2c-.8.9-1.6 1-1.6 2.3M10 14h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <p>Gunakan email aktif untuk menerima pembaruan laporan dan verifikasi akun.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
