# Sistem Pengaduan Fasilitas Sekolah

Aplikasi Laravel untuk melaporkan kerusakan fasilitas sekolah, menugaskan tindak lanjut, dan memantau status laporan. Antarmuka menggunakan Bahasa Indonesia dan dirancang responsif untuk ponsel.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm

## Menyiapkan aplikasi

Jalankan dari folder proyek di PowerShell:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate --seed
php artisan app:create-super-admin
npm.cmd install
npm.cmd run build
php artisan serve
```

Perintah pembuatan super admin meminta nama, email sekolah, dan kata sandi secara interaktif; tidak ada akun atau kata sandi bawaan. Akun siswa, guru/staf, dan teknisi harus disediakan sekolah sebelum mereka dapat masuk.

Secara default, email dikirim melalui mail log Laravel ke `storage/logs/laravel.log`. Atur `MAIL_MAILER` dan konfigurasi SMTP pada `.env` untuk mengirim email sungguhan. Foto laporan disimpan pada disk privat lokal di `storage/app/private`; lindungi dan cadangkan direktori tersebut saat deployment.

## Menjalankan pengembangan

Untuk perubahan frontend, jalankan Vite dalam terminal terpisah:

```powershell
npm.cmd run dev
```

## Fitur yang tersedia

- Login dengan email atau NIS/NIP, pembatasan percobaan masuk, dan peran berbasis akses.
- Pengiriman laporan dengan kategori, lokasi, urgensi, foto, opsi anonim, serta nomor tiket otomatis.
- Foto divalidasi (maksimal 5 MB per file), dikompres ke WebP, dan hanya disajikan setelah pemeriksaan akses.
- Daftar dan detail laporan privat; pelapor, petugas yang ditugaskan, dan admin sarpras memiliki akses sesuai perannya.
- Admin sarpras dapat memverifikasi, menentukan prioritas, menugaskan teknisi beserta tenggat, menolak, atau menunda laporan.
- Teknisi yang ditugaskan dapat memperbarui progres dan menutup pekerjaan dengan foto bukti perbaikan.
- Pelapor dapat membuka kembali laporan selesai; perubahan status dicatat dalam timeline dan mengirim notifikasi aplikasi serta email.
- Dasbor khusus admin sarpras, super admin, dan kepala sekolah merangkum laporan per status, kategori, prioritas, dan lokasi; termasuk rata-rata waktu respons/penyelesaian dan jumlah laporan yang melewati tenggat.
- Pelapor dapat mengonfirmasi perbaikan dengan penilaian 1–5 dan komentar; identitas anonim hanya ditampilkan kepada super admin, termasuk pada daftar laporan.
- Pengguna memiliki kotak masuk notifikasi privat; membuka notifikasi menandainya telah dibaca dan mengarahkan ke laporan setelah memeriksa hak akses.

Belum termasuk dalam tahap ini: impor massal dan pengelolaan pengguna/lokasi, ekspor PDF/Excel, deteksi duplikasi, pengingat SLA otomatis, dan notifikasi WhatsApp.

## Pemeriksaan

```powershell
php artisan test
vendor\bin\pint --test
npm.cmd run build
```
