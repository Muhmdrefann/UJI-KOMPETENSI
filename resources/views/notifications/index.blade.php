@extends('layouts.app')

@section('title', 'Notifikasi | SaranaSekolah')

@section('content')
    <section class="notification-hero">
        <div class="notification-hero-copy">
            <span class="notification-hero-kicker">
                <span aria-hidden="true"></span>
                PUSAT INFORMASI
            </span>
            <h1>Notifikasi</h1>
            <p>Ikuti kabar terbaru dan perkembangan laporan fasilitas sekolahmu.</p>
        </div>
        <div class="notification-hero-aside">
            <div class="notification-hero-count">
                <span class="notification-hero-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="notification-hero-count-copy">
                    <small>Total pembaruan</small>
                    <strong>{{ number_format($notifications->total(), 0, ',', '.') }}</strong>
                </span>
            </div>
            <a class="notification-hero-link" href="{{ route('reports.index') }}">
                Lihat semua laporan
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>

    @if ($notifications->isEmpty())
        <section class="empty-state notification-empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="m9 9 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h2>Semua kabar sudah diperiksa</h2>
            <p class="muted">Pembaruan tindak lanjut laporan akan muncul di sini. Terima kasih sudah peduli dengan fasilitas sekolah.</p>
            <a class="button button-secondary" href="{{ route('reports.index') }}">Lihat laporan</a>
        </section>
    @else
        <section class="notification-inbox" aria-label="Daftar notifikasi">
            <div class="notification-inbox-heading">
                <div>
                    <span class="eyebrow">AKTIVITAS TERBARU</span>
                    <h2>Pembaruan laporan</h2>
                    <p class="muted">Informasi perubahan status dari laporan yang kamu ikuti.</p>
                </div>
                <span class="notification-total">{{ number_format($notifications->total(), 0, ',', '.') }} notifikasi</span>
            </div>
            <div class="notification-list">
            @foreach ($notifications as $notification)
                <article class="notification-card {{ $notification->read_at ? '' : 'notification-unread' }}">
                    <span class="notification-card-icon" aria-hidden="true">
                        @if ($notification->read_at)
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19 4.5v4M17 6.5h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </span>
                    <div class="notification-content">
                        <div class="notification-heading">
                            <strong>{{ $notification->data['title'] ?? 'Pembaruan laporan' }}</strong>
                            @unless ($notification->read_at)
                                <span class="notification-new" aria-label="Belum dibaca">Baru</span>
                            @endunless
                        </div>
                        <p class="notification-message">
                            Status laporan <span class="ticket">{{ $notification->data['ticket_number'] ?? '' }}</span>
                            berubah menjadi <strong>{{ $notification->data['status_label'] ?? 'diperbarui' }}</strong>.
                        </p>
                        <div class="notification-meta">
                            <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                                <circle cx="9" cy="9" r="6.25" stroke="currentColor" stroke-width="1.4"/>
                                <path d="M9 5.5v3.8l2.4 1.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            </svg>
                            <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->translatedFormat('d M Y, H:i') }}</time>
                        </div>
                    </div>
                    <div class="notification-action">
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button notification-open-button" type="submit">
                                {{ $notification->read_at ? 'Buka laporan' : 'Lihat pembaruan' }}
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m-4.5-4.5L15 10l-4.5 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
            </div>
        </section>
        <div class="pagination">{{ $notifications->links() }}</div>
    @endif
@endsection
