@extends('layouts.app')

@section('title', 'Laporan Fasilitas | SaranaSekolah')

@section('content')
    <section class="reports-hero">
        <div class="reports-hero-copy">
            <span class="eyebrow">PUSAT PENGADUAN</span>
            <h1>Laporan fasilitas</h1>
            <p class="muted">Pantau laporan dan tindak lanjut fasilitas sekolah.</p>
        </div>

        <div class="reports-hero-aside">
            <div class="reports-hero-note" aria-label="Informasi pelaporan">
                <span class="reports-hero-note-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3.5 14.6 8.8l5.9.9-4.25 4.15 1 5.85L12 16.9l-5.25 2.8 1-5.85L3.5 9.7l5.9-.9L12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="m9.2 11.8 1.8 1.8 3.8-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>Peduli fasilitas, peduli sesama</strong>
                    <small>Laporanmu membantu sekolah menjadi lebih nyaman.</small>
                </span>
            </div>
            <a class="button reports-create-button" href="{{ route('reports.create') }}">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Buat laporan
            </a>
        </div>
    </section>

    <section class="reports-toolbar" aria-label="Pencarian dan filter laporan">
        <div class="reports-toolbar-heading">
            <div>
                <span class="eyebrow">RUANG PANTAU</span>
                <h2>Daftar laporan</h2>
            </div>
            <span class="report-count">{{ number_format($reports->total(), 0, ',', '.') }} laporan</span>
        </div>
        <form class="filter-bar" method="GET" action="{{ route('reports.index') }}">
            <div class="filter-search">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="8.75" cy="8.75" r="5.75" stroke="currentColor" stroke-width="1.6"/>
                    <path d="m13 13 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <label class="sr-only" for="q">Cari laporan</label>
                <input id="q" name="q" type="search" placeholder="Cari tiket, judul, atau lokasi" value="{{ request('q') }}">
            </div>
            <label class="sr-only" for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="category">Kategori</label>
            <select id="category" name="category">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="button filter-submit" type="submit">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 4h14l-5.5 6.2v4.3L8.5 16v-5.8L3 4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
                Terapkan
            </button>
            @if (request()->filled('q') || request()->filled('status') || request()->filled('category'))
                <a class="filter-reset" href="{{ route('reports.index') }}">Reset</a>
            @endif
        </form>
    </section>

    @if ($reports->isEmpty())
        <section class="empty-state">
            <span class="empty-icon" aria-hidden="true">
                @if (request()->filled('q') || request()->filled('status') || request()->filled('category'))
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.6"/>
                        <path d="m16 16 4.5 4.5M8.2 10.8h5.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 3.8h7l4 4v12.4H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M14 4v4h4M8.5 13h7M8.5 16.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                @endif
            </span>
            @if (request()->filled('q') || request()->filled('status') || request()->filled('category'))
                <h2>Tidak ada laporan yang cocok</h2>
                <p class="muted">Coba ubah kata kunci atau filter untuk menemukan laporan yang kamu cari.</p>
                <a class="button button-secondary" href="{{ route('reports.index') }}">Hapus semua filter</a>
            @else
                <h2>Belum ada laporan</h2>
                <p class="muted">Saat menemukan fasilitas yang perlu diperbaiki, kirim laporan agar dapat ditindaklanjuti.</p>
                <a class="button" href="{{ route('reports.create') }}">Buat laporan pertama</a>
            @endif
        </section>
    @else
        <div class="report-list">
            @foreach ($reports as $report)
                <a class="report-card" href="{{ route('reports.show', $report) }}">
                    <div class="report-card-top">
                        <span class="ticket">{{ $report->ticket_number }}</span>
                        <span class="status status-{{ $report->status->value }}">{{ $report->status->label() }}</span>
                    </div>
                    <h2>{{ $report->title }}</h2>
                    <div class="report-card-details">
                        <span class="report-category">{{ $report->category->name }}</span>
                        <span class="report-location">
                            <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                                <path d="M14.25 7.5c0 3.75-5.25 8.25-5.25 8.25S3.75 11.25 3.75 7.5a5.25 5.25 0 1 1 10.5 0Z" stroke="currentColor" stroke-width="1.4"/>
                                <circle cx="9" cy="7.5" r="1.75" stroke="currentColor" stroke-width="1.4"/>
                            </svg>
                            {{ $report->location }}
                        </span>
                    </div>
                    <div class="report-card-footer">
                        <span class="report-date">
                            <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                                <circle cx="9" cy="9" r="6.25" stroke="currentColor" stroke-width="1.4"/>
                                <path d="M9 5.5v3.8l2.4 1.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            </svg>
                            {{ $report->created_at->translatedFormat('d M Y, H:i') }}
                        </span>
                        <span class="report-card-footer-end">
                            @if ($report->is_anonymous && auth()->id() !== $report->reporter_id && auth()->user()->role !== \App\Enums\UserRole::SuperAdmin)
                                <span class="reporter-name">Pelapor anonim</span>
                            @elseif ($report->is_anonymous || auth()->user()->role->canManageReports())
                                <span class="reporter-name">{{ $report->reporter->name }}</span>
                            @endif
                            <svg class="report-card-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4.5 10h11m-4.5-4.5L15.5 10 11 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="pagination">{{ $reports->links() }}</div>
    @endif
@endsection
