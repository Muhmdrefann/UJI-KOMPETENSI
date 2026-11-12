@extends('layouts.app')

@section('title', $report->ticket_number.' | SaranaSekolah')

@section('content')
    <div class="report-detail-page">
        <a class="report-detail-back" href="{{ route('reports.index') }}">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M15.5 10h-11m4.5-4.5L4.5 10 9 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Kembali ke laporan
        </a>
        <section class="report-detail-hero">
            <div class="report-detail-hero-copy">
                <span class="report-detail-ticket">{{ $report->ticket_number }}</span>
                <h1>{{ $report->title }}</h1>
                <div class="report-detail-hero-meta">
                    <span>
                        <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M3.5 4.5h11v10h-11zM6 2.8v3.4M12 2.8v3.4M3.5 7.5h11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{ $report->category->name }}
                    </span>
                    <span>
                        <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M14.25 7.5c0 3.75-5.25 8.25-5.25 8.25S3.75 11.25 3.75 7.5a5.25 5.25 0 1 1 10.5 0Z" stroke="currentColor" stroke-width="1.4"/>
                            <circle cx="9" cy="7.5" r="1.75" stroke="currentColor" stroke-width="1.4"/>
                        </svg>
                        {{ $report->location }}
                    </span>
                    <span>
                        <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <circle cx="9" cy="9" r="6.25" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M9 5.5v3.8l2.4 1.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                        {{ $report->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>
            </div>
            <div class="report-detail-status">
                <span class="report-detail-status-label">Status laporan</span>
                <span class="status status-{{ $report->status->value }}">{{ $report->status->label() }}</span>
            </div>
        </section>

        <div class="detail-grid report-detail-grid">
            <section class="panel report-detail-panel">
                <div class="report-panel-heading">
                    <span class="report-panel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M7 3.8h7l4 4v12.4H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M14 4v4h4M8.5 13h7M8.5 16.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>
                        <h2>Detail laporan</h2>
                        <small>Informasi fasilitas dan pelapor</small>
                    </span>
        </div>

                <p class="description report-description">{{ $report->description }}</p>
                <dl class="detail-meta report-detail-meta">
                    <div><dt>Urgensi pelapor</dt><dd>{{ $report->reporter_urgency->label() }}</dd></div>
                    <div><dt>Prioritas</dt><dd>{{ $report->priority?->label() ?? 'Belum ditentukan' }}</dd></div>
                    <div><dt>Dibuat</dt><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div><dt>Pelapor</dt><dd>
                        @if ($report->is_anonymous && auth()->user()->role !== \App\Enums\UserRole::SuperAdmin && auth()->id() !== $report->reporter_id)
                            Anonim
                        @else
                            {{ $report->reporter->name }}
                        @endif
                    </dd></div>
                    @if ($report->assignee)
                        <div><dt>Petugas</dt><dd>{{ $report->assignee->name }}</dd></div>
                    @endif
                </dl>
                @if ($report->attachments->isNotEmpty())
                    <div class="report-photos-heading">
                        <h3>Foto bukti</h3>
                        <span>{{ $report->attachments->count() }} foto</span>
                    </div>
                    <div class="photo-grid">
                        @foreach ($report->attachments as $attachment)
                            <a href="{{ route('attachments.show', $attachment) }}" target="_blank" rel="noopener">
                                <img src="{{ route('attachments.show', $attachment) }}" alt="Foto bukti laporan {{ $report->ticket_number }}">
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <aside class="panel report-timeline-panel">
                <div class="report-panel-heading">
                    <span class="report-panel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>
                        <h2>Riwayat laporan</h2>
                        <small>Perjalanan tindak lanjut laporan</small>
                    </span>
                </div>
                <ol class="timeline">
                    @foreach ($report->events as $event)
                        <li>
                            <span class="timeline-dot"></span>
                            <div>
                                <strong>{{ $event->status->label() }}</strong>
                                <p>{{ $event->message }}</p>
                                <small>{{ $event->created_at->translatedFormat('d M Y, H:i') }}</small>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </aside>
        </div>

    @if (auth()->user()->role->canManageReports())
        <section class="panel workflow-panel report-workflow-panel">
            <div class="report-panel-heading">
                <span class="report-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m14.5 5.5 4 4M4 20l4.3-1 10.8-10.8a2.1 2.1 0 0 0-3-3L5.3 16 4 20Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <h2>Tindak lanjuti laporan</h2>
                    <small>Perbarui status, prioritas, atau penugasan petugas</small>
                </span>
            </div>
            <form class="stack" method="POST" action="{{ route('reports.update', $report) }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="verified">Diverifikasi</option>
                            <option value="assigned">Ditugaskan</option>
                            <option value="rejected">Ditolak</option>
                            <option value="deferred">Ditunda</option>
                        </select>
                    </div>
                    <div>
                        <label for="priority">Prioritas</label>
                        <select id="priority" name="priority" required>
                            <option value="low">Rendah</option>
                            <option value="medium">Sedang</option>
                            <option value="high">Tinggi</option>
                            <option value="critical">Kritis</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid">
                    <div>
                        <label for="assigned_to">Teknisi (wajib saat ditugaskan)</label>
                        <select id="assigned_to" name="assigned_to">
                            <option value="">Pilih teknisi</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="due_at">Tenggat (wajib saat ditugaskan)</label>
                        <input id="due_at" name="due_at" type="datetime-local">
                    </div>
                </div>
                <div>
                    <label for="note">Catatan / alasan penolakan atau penundaan</label>
                    <textarea id="note" name="note" rows="3" maxlength="1000"></textarea>
                </div>
                <button class="button" type="submit">Simpan tindak lanjut</button>
            </form>
        </section>
    @elseif (auth()->user()->role === \App\Enums\UserRole::Technician && $report->assigned_to === auth()->id())
        <section class="panel workflow-panel report-workflow-panel">
            <div class="report-panel-heading">
                <span class="report-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <h2>Perbarui progres</h2>
                    <small>Catat status terbaru pekerjaan perbaikan</small>
                </span>
            </div>
            <form class="stack" method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="in_progress">Dalam Proses</option>
                    <option value="completed">Selesai</option>
                </select>
                <label for="completion_photo">Foto bukti perbaikan (wajib saat selesai)</label>
                <input id="completion_photo" name="completion_photo" type="file" accept="image/jpeg,image/png,image/webp">
                <label for="note">Catatan progres</label>
                <textarea id="note" name="note" rows="3" maxlength="1000"></textarea>
                <button class="button" type="submit">Perbarui status</button>
            </form>
        </section>
    @endif

    @if (auth()->id() === $report->reporter_id && $report->status === \App\Enums\ReportStatus::Completed)
        @if ($report->rating)
            <section class="panel workflow-panel report-workflow-panel">
                <div class="report-panel-heading">
                    <span class="report-panel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m12 3.8 2.5 5.1 5.7.8-4.1 4 .9 5.7-5-2.7-5 2.7.9-5.7-4.1-4 5.7-.8L12 3.8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>
                        <h2>Penilaian Anda</h2>
                        <small>Umpan balik untuk tindak lanjut laporan</small>
                    </span>
                </div>
                <p><strong>{{ $report->rating->score }}/5</strong>
                    @if ($report->rating->comment)
                        <span class="muted"> · {{ $report->rating->comment }}</span>
                    @endif
                </p>
                <p class="muted">Terima kasih telah mengonfirmasi perbaikan.</p>
            </section>
        @else
        <section class="panel workflow-panel report-workflow-panel">
            <div class="report-panel-heading">
                <span class="report-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m12 3.8 2.5 5.1 5.7.8-4.1 4 .9 5.7-5-2.7-5 2.7.9-5.7-4.1-4 5.7-.8L12 3.8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <h2>Apakah fasilitas sudah berfungsi?</h2>
                    <small>Konfirmasi hasil perbaikan dan bagikan penilaian Anda</small>
                </span>
            </div>
            <form class="stack" method="POST" action="{{ route('reports.update', $report) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="completed">
                <label for="score">Nilai penanganan (1–5) <span class="required">*</span></label>
                <select id="score" name="score" required>
                    <option value="">Pilih nilai</option>
                    @foreach (range(1, 5) as $score)
                        <option value="{{ $score }}">{{ $score }}{{ $score === 1 ? ' — Tidak puas' : ($score === 5 ? ' — Sangat puas' : '') }}</option>
                    @endforeach
                </select>
                <label for="comment">Komentar (opsional)</label>
                <textarea id="comment" name="comment" rows="3" maxlength="1000"></textarea>
                <button class="button" type="submit">Konfirmasi selesai & kirim penilaian</button>
            </form>
        </section>
        @endif
        <section class="panel workflow-panel report-workflow-panel report-reopen-panel">
            <div class="report-panel-heading">
                <span class="report-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4.5 10a7.5 7.5 0 1 1 2.1 5.2M4.5 4.8V10h5.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 8v4l2.5 1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <h2>Masalah belum selesai?</h2>
                    <small>Buka kembali laporan jika fasilitas masih bermasalah</small>
                </span>
            </div>
            <form class="stack" method="POST" action="{{ route('reports.update', $report) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="reopened">
                <label for="reopen-note">Jelaskan masalah yang masih ada</label>
                <textarea id="reopen-note" name="note" rows="3" maxlength="1000" required></textarea>
                <button class="button button-secondary" type="submit">Buka kembali laporan</button>
            </form>
        </section>
    @endif
    </div>
@endsection
