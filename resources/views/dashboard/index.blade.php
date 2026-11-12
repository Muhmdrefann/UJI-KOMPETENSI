@extends('layouts.app')

@section('title', 'Dasbor | SaranaSekolah')

@section('content')
    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-hero-kicker">
                <span aria-hidden="true"></span>
                PANTAU FASILITAS SEKOLAH
            </span>
            <h1>Ringkasan fasilitas</h1>
            <p>Semua laporan dan proses penanganan fasilitas, dalam satu ringkasan.</p>
        </div>
        <div class="dashboard-hero-aside">
            <div class="dashboard-attention {{ $summary['overdue_reports'] > 0 ? 'dashboard-attention-alert' : '' }}">
                <span class="dashboard-attention-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 8v4.2m0 3.8h.01M10.3 4.7 3.8 16a2 2 0 0 0 1.7 3h13a2 2 0 0 0 1.7-3l-6.5-11.3a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="dashboard-attention-copy">
                    <small>Melewati tenggat</small>
                    <strong>{{ number_format($summary['overdue_reports'], 0, ',', '.') }} laporan</strong>
                </span>
                <span class="dashboard-attention-caption">{{ $summary['overdue_reports'] > 0 ? 'Perlu ditinjau' : 'Semua terkendali' }}</span>
            </div>
            <div class="dashboard-hero-bottom">
                <span class="dashboard-open-count">
                    <strong>{{ number_format($summary['open_reports'], 0, ',', '.') }}</strong>
                    <span>laporan masih terbuka</span>
                </span>
                <a class="button dashboard-hero-button" href="{{ route('reports.index') }}">
                    Lihat antrean
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section class="dashboard-account-card" aria-label="Pengaturan akun">
        <div class="dashboard-account-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/>
                <path d="M5.5 19a6.5 6.5 0 0 1 13 0M19 5v4m-2-2h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="dashboard-account-copy">
            <strong>Kelola akun Anda</strong>
            <span>Perbarui informasi profil dan kata sandi dengan aman.</span>
        </div>
        <a class="button dashboard-account-button" href="{{ route('account.settings') }}">
            Pengaturan akun
            <span aria-hidden="true">→</span>
        </a>
    </section>

    <section class="summary-grid" aria-label="Ringkasan laporan">
        <article class="summary-card summary-card-total">
            <span>Total laporan</span>
            <strong>{{ $summary['total_reports'] }}</strong>
            <small>Seluruh laporan tercatat</small>
        </article>
        <article class="summary-card summary-card-open">
            <span>Laporan terbuka</span>
            <strong>{{ $summary['open_reports'] }}</strong>
            <small>Menunggu atau dalam penanganan</small>
        </article>
        <article class="summary-card summary-card-overdue {{ $summary['overdue_reports'] > 0 ? 'summary-card-alert' : '' }}">
            <span>Melewati tenggat</span>
            <strong>{{ $summary['overdue_reports'] }}</strong>
            <small>Belum selesai setelah tenggat</small>
        </article>
        <article class="summary-card summary-card-response">
            <span>Rata-rata waktu respons</span>
            <strong>{{ $summary['average_response_hours'] === null ? '—' : number_format($summary['average_response_hours'], 1, ',', '.').' jam' }}</strong>
            <small>Dari laporan dibuat hingga ditinjau</small>
        </article>
        <article class="summary-card summary-card-resolution">
            <span>Rata-rata waktu penyelesaian</span>
            <strong>{{ $summary['average_resolution_hours'] === null ? '—' : number_format($summary['average_resolution_hours'], 1, ',', '.').' jam' }}</strong>
            <small>Dari laporan dibuat hingga selesai</small>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="section-heading">
            <div>
                <h2>Status laporan</h2>
                <p class="muted">Jumlah laporan pada setiap tahap penanganan.</p>
            </div>
        </div>
        <div class="status-grid">
            @foreach (\App\Enums\ReportStatus::cases() as $status)
                <div class="status-summary">
                    <span class="status status-{{ $status->value }}">{{ $status->label() }}</span>
                    <strong>{{ $summary['statuses'][$status->value] }}</strong>
                </div>
            @endforeach
        </div>
    </section>

    <section class="dashboard-panel">
        <div class="section-heading">
            <div>
                <h2>Prioritas</h2>
                <p class="muted">Prioritas ditetapkan oleh admin sarana prasarana.</p>
            </div>
        </div>
        <div class="priority-grid">
            @foreach (\App\Enums\ReportPriority::cases() as $priority)
                <div class="priority-summary">
                    <span>{{ $priority->label() }}</span>
                    <strong>{{ $summary['priorities'][$priority->value] }}</strong>
                </div>
            @endforeach
        </div>
    </section>

    <div class="dashboard-columns">
        <section class="dashboard-panel">
            <h2>Laporan per kategori</h2>
            @if ($categories->isEmpty())
                <div class="dashboard-empty">
                    <span aria-hidden="true">⌁</span>
                    <p class="muted">Belum ada laporan untuk ditampilkan.</p>
                </div>
            @else
                <ul class="metric-list">
                    @foreach ($categories as $category)
                        <li><span>{{ $category->name }}</span><strong>{{ $category->report_count }}</strong></li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section class="dashboard-panel">
            <h2>Lokasi dengan laporan terbanyak</h2>
            @if ($locations->isEmpty())
                <div class="dashboard-empty">
                    <span aria-hidden="true">⌁</span>
                    <p class="muted">Belum ada laporan untuk ditampilkan.</p>
                </div>
            @else
                <ul class="metric-list">
                    @foreach ($locations as $location)
                        <li><span>{{ $location->location }}</span><strong>{{ $location->report_count }}</strong></li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
