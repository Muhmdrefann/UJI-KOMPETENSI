@extends('layouts.app')

@section('title', 'Buat Laporan | SaranaSekolah')

@section('content')
    <div class="report-create-page">
        <section class="report-create-hero">
            <div class="report-create-hero-copy">
                <span class="report-create-kicker">
                    <span aria-hidden="true"></span>
                    FORMULIR PENGADUAN
                </span>
                <h1>Buat laporan fasilitas</h1>
                <p>Jelaskan masalah dan lokasinya agar petugas dapat menindaklanjuti dengan tepat.</p>
            </div>
            <a class="report-create-back" href="{{ route('reports.index') }}">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M15.5 10h-11m4.5-4.5L4.5 10 9 14.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Kembali ke laporan
            </a>
        </section>

        <form class="report-form-card" method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="report-form-heading">
                <span class="report-form-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 3.8h7l4 4v12.4H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M14 4v4h4M8.5 13h7M8.5 16.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>Informasi laporan</strong>
                    <small>Lengkapi detail berikut agar laporan dapat ditangani dengan baik.</small>
                </span>
            </div>

            <div class="report-form-fields">
                <div class="report-form-field">
                    <label for="title">Judul laporan <span class="required">*</span></label>
                    <input id="title" name="title" type="text" maxlength="150" value="{{ old('title') }}" placeholder="Contoh: Lampu kelas tidak menyala" required>
                    @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-grid report-form-grid">
                    <div class="report-form-field">
                        <label for="category_id">Kategori <span class="required">*</span></label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="report-form-field">
                        <label for="location">Lokasi <span class="required">*</span></label>
                        <input id="location" name="location" type="text" maxlength="150" value="{{ old('location') }}" placeholder="Gedung, lantai, dan ruang" required>
                        @error('location') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="report-form-field">
                    <label for="description">Deskripsi masalah <span class="required">*</span></label>
                    <textarea id="description" name="description" rows="5" maxlength="5000" placeholder="Ceritakan kondisi fasilitas dan kapan masalah terlihat." required>{{ old('description') }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-grid report-form-grid">
                    <div class="report-form-field">
                        <label for="reporter_urgency">Tingkat urgensi <span class="required">*</span></label>
                        <select id="reporter_urgency" name="reporter_urgency" required>
                            @foreach ($urgencies as $urgency)
                                <option value="{{ $urgency->value }}" @selected(old('reporter_urgency', 'medium') === $urgency->value)>{{ $urgency->label() }}</option>
                            @endforeach
                        </select>
                        @error('reporter_urgency') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="report-form-field">
                        <label for="photos">Foto bukti <span class="required">*</span></label>
                        <input class="report-file-input" id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required>
                        <span class="field-hint">1–3 foto, maksimal 5 MB per foto. Foto dikompres otomatis.</span>
                        @error('photos') <span class="field-error">{{ $message }}</span> @enderror
                        @error('photos.*') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <label class="report-anonymous-option">
                    <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous'))>
                    <span class="report-anonymous-copy">
                        <strong>Kirim sebagai anonim</strong>
                        <small>Nama Anda disembunyikan dari pengguna lain dan teknisi. Super admin tetap dapat melihatnya bila diperlukan.</small>
                    </span>
                    <span class="report-anonymous-badge">Privasi</span>
                </label>

                <div class="report-form-actions">
                    <span class="report-required-note"><span class="required">*</span> Wajib diisi</span>
                    <div>
                        <a class="button button-secondary" href="{{ route('reports.index') }}">Batal</a>
                        <button class="button report-submit-button" type="submit">
                            Kirim laporan
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h11m-4.5-4.5L15 10l-4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
