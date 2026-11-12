@extends('layouts.app')

@section('title', 'Verifikasi Email | SaranaSekolah')

@section('content')
    <section class="login-page verification-page" aria-label="Verifikasi email">
        <div class="login-story">
            <div class="login-story-content">
                <span class="login-kicker">
                    <span class="login-kicker-dot" aria-hidden="true"></span>
                    SATU LANGKAH LAGI
                </span>
                <h1>Pastikan akunmu <span>benar-benar milikmu.</span></h1>
                <p class="login-story-description">Verifikasi email membantu menjaga keamanan akun dan memastikan pembaruan laporan sampai kepadamu.</p>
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
                        <rect x="3.5" y="5" width="17" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
                        <path d="m5 7 7 5.5L19 7m-5.8 7.2 2.4 2.4 4.2-4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="eyebrow">AKTIVASI AKUN</span>
                <h2>Periksa emailmu</h2>
                <p class="login-card-description">Kami mengirim tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Buka email tersebut untuk mengaktifkan akun dan mulai menggunakan SaranaSekolah.</p>

                <form method="POST" action="{{ route('verification.send') }}" class="login-form verification-form">
                    @csrf
                    <button class="button login-submit" type="submit">
                        Kirim ulang tautan verifikasi
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M16.5 8A6.5 6.5 0 0 0 5 5.2L3.5 7M3.5 7V3.5M3.5 7H7m-3.5 5A6.5 6.5 0 0 0 15 14.8l1.5-1.8m0 0v3.5m0-3.5H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <div class="login-help">
                    <span class="login-help-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M8.2 7.5a1.9 1.9 0 1 1 3.4 1.2c-.8.9-1.6 1-1.6 2.3M10 14h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <p>Belum menerima email? Periksa folder spam atau kirim ulang tautan verifikasi.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
