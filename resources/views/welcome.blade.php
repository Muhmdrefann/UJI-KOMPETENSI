<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaranaSekolah</title>
    <style>
        :root {
            --bg: #f3f7ff;
            --panel: #ffffff;
            --primary: #1d4ed8;
            --primary-dark: #1237a8;
            --accent: #e0ecff;
            --text: #172033;
            --muted: #5f6f8d;
            --line: #dfe9ff;
            --success: #157f5c;
            --warning: #f59e0b;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(180deg, #edf4ff 0%, #f8fbff 100%);
            color: var(--text);
        }

        a { color: inherit; text-decoration: none; }

        .container {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 78px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary), #5ca5ff);
            color: #fff;
            box-shadow: 0 12px 24px rgba(29, 78, 216, 0.2);
        }

        .brand span:last-child {
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            color: var(--muted);
            font-weight: 600;
        }

        .cta {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 999px;
            font-size: 0.96rem;
            font-weight: 700;
            cursor: pointer;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            align-items: center;
            gap: 36px;
            padding: 84px 0 52px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eaf1ff;
            color: var(--primary);
            border: 1px solid #d8e6ff;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 9px;
            height: 9px;
            background: var(--primary);
            border-radius: 50%;
            display: inline-block;
        }

        h1 {
            font-size: clamp(2.5rem, 5vw, 4.6rem);
            line-height: 1.04;
            margin: 18px 0 16px;
            letter-spacing: -0.06em;
        }

        h1 .highlight {
            color: var(--primary);
        }

        .lead {
            font-size: 1.08rem;
            line-height: 1.8;
            max-width: 560px;
            color: var(--muted);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 28px;
        }

        .secondary {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--line);
            padding: 12px 20px;
            border-radius: 999px;
            font-weight: 700;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 38px;
        }

        .mini-stat {
            min-width: 140px;
            background: rgba(255,255,255,0.7);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 16px 18px;
        }

        .mini-stat strong {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 4px;
            color: var(--text);
        }

        .mini-stat span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .card {
            background: linear-gradient(180deg, #ffffff 0%, #eef5ff 100%);
            border: 1px solid var(--line);
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(18, 55, 168, 0.09);
            padding: 28px;
        }

        .report-box {
            padding: 24px;
            border-radius: 24px;
            background: #fff;
            border: 1px solid var(--line);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .badge {
            background: #ebf9f4;
            color: var(--success);
            border: 1px solid #cfeee0;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .report-list {
            display: grid;
            gap: 14px;
        }

        .report-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: #f9fbff;
        }

        .report-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .report-meta {
            color: var(--muted);
            font-size: 0.82rem;
        }

        .pill {
            background: #fff1d6;
            color: #9f6200;
            border-radius: 999px;
            padding: 8px 10px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .section {
            padding: 28px 0 52px;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .section-head h2 {
            margin: 0;
            font-size: clamp(1.8rem, 2.5vw, 2.7rem);
            letter-spacing: -0.04em;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .feature {
            background: rgba(255,255,255,0.75);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 26px;
        }

        .icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--accent);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .feature h3 {
            margin: 0 0 10px;
            font-size: 1.2rem;
        }

        .feature p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .step {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 22px 20px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .step h3 {
            margin: 0 0 8px;
            font-size: 1.1rem;
        }

        .step p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .cta-panel {
            margin: 40px 0 80px;
            padding: 32px;
            border-radius: 28px;
            background: linear-gradient(135deg, var(--primary) 0%, #3886ff 100%);
            color: #fff;
            display: flex;
            justify-content: space-between;
            gap: 24px;
            align-items: center;
        }

        .cta-panel h3 {
            margin: 0 0 6px;
            font-size: clamp(1.6rem, 2vw, 2.4rem);
            letter-spacing: -0.04em;
        }

        .cta-panel p {
            margin: 0;
            color: rgba(255,255,255,0.8);
        }

        .cta-panel .secondary {
            background: rgba(255,255,255,0.14);
            border-color: rgba(255,255,255,0.3);
            color: #fff;
            box-shadow: none;
        }

        footer {
            padding: 0 0 48px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 860px) {
            .hero,
            .features,
            .steps,
            .cta-panel {
                grid-template-columns: 1fr;
                display: grid;
            }

            .nav {
                flex-direction: column;
                justify-content: center;
                gap: 12px;
                padding: 18px 0;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding-top: 48px;
            }

            .cta-panel {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <div class="brand">
                <span class="brand-mark">S</span>
                <span>Sarana<span>Sekolah</span></span>
            </div>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara kerja</a>
                <a href="#kontak">Kontak</a>
                <button class="cta" type="button">Login</button>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div>
                <span class="eyebrow">Portal Warga Sekolah</span>
                <h1>Laporkan kerusakan, <span class="highlight">sekolah jadi lebih nyaman.</span></h1>
                <p class="lead">SaranaSekolah membantu siswa, guru, dan staf melaporkan fasilitas rusak dengan cepat, memantau perkembangan penanganan, dan menjaga lingkungan belajar tetap aman serta kondusif.</p>
                <div class="hero-actions">
                    <button class="cta" type="button">Laporkan sekarang</button>
                    <button class="secondary" type="button">Lihat demo</button>
                </div>
                <div class="stats">
                    <div class="mini-stat">
                        <strong>1.280</strong>
                        <span>Laporan masuk</span>
                    </div>
                    <div class="mini-stat">
                        <strong>94%</strong>
                        <span>Teratasi tepat waktu</span>
                    </div>
                    <div class="mini-stat">
                        <strong>24/7</strong>
                        <span>Monitoring</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="report-box">
                    <div class="report-header">
                        <strong>Daftar laporan</strong>
                        <span class="badge">Hari ini</span>
                    </div>
                    <div class="report-list">
                        <div class="report-item">
                            <div>
                                <div class="report-title">Kipas ruang kelas 7A</div>
                                <div class="report-meta">Ruang 7A · 14 menit lalu</div>
                            </div>
                            <span class="pill">Diproses</span>
                        </div>
                        <div class="report-item">
                            <div>
                                <div class="report-title">Pintu toilet guru rusak</div>
                                <div class="report-meta">Toilet utama · 1 jam lalu</div>
                            </div>
                            <span class="pill">Diperiksa</span>
                        </div>
                        <div class="report-item">
                            <div>
                                <div class="report-title">Lampu lab komputer mati</div>
                                <div class="report-meta">Lab komputer · 2 jam lalu</div>
                            </div>
                            <span class="pill">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="fitur">
            <div class="section-head">
                <h2>Fitur utama</h2>
            </div>
            <div class="features">
                <article class="feature">
                    <div class="icon">✓</div>
                    <h3>Pelaporan cepat</h3>
                    <p>Ajukan laporan hanya dalam beberapa langkah dengan kategori, lokasi, dan foto yang jelas.</p>
                </article>
                <article class="feature">
                    <div class="icon">⏱</div>
                    <h3>Monitoring real-time</h3>
                    <p>Ikuti perkembangan laporan mulai dari diterima, ditugaskan, hingga selesai ditangani.</p>
                </article>
                <article class="feature">
                    <div class="icon">🔒</div>
                    <h3>Keamanan &amp; privasi</h3>
                    <p>Setiap laporan dikelola sesuai peran, agar data tetap aman dan hanya dapat diakses pihak berwenang.</p>
                </article>
            </div>
        </section>

        <section class="section" id="cara-kerja">
            <div class="section-head">
                <h2>Cara kerja</h2>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Laporkan</h3>
                    <p>Pilih lokasi, jelaskan masalah, dan unggah bukti dokumentasi atau foto.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Verifikasi</h3>
                    <p>Tim sarana sekolah memeriksa kelengkapan dan menentukan prioritas penanganan.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Tindak lanjut</h3>
                    <p>Petugas ditugaskan, progres diperbarui, dan laporan ditutup setelah perbaikan selesai.</p>
                </div>
            </div>
        </section>

        <section class="cta-panel">
            <div>
                <h3>Siap menjaga fasilitas sekolah tetap aman?</h3>
                <p>Mulai laporkan masalah hari ini dan bantu lingkungan belajar menjadi lebih baik.</p>
            </div>
            <button class="secondary" type="button">Buat laporan</button>
        </section>
    </main>

    <footer id="kontak">
        © 2026 SaranaSekolah — Sistem pengaduan fasilitas sekolah
    </footer>
</body>
</html>
