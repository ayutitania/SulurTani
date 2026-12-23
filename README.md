# Sulur Tani

**Sulur Tani** adalah aplikasi web edukatif dan perencana tanam sayur serta buah berbasis pola musim di Bali (Musim Kemarau dan Musim Hujan). Pengguna dapat menjelajahi komoditas, membandingkan varietas bibit lintas tanaman, memahami linimasa fase perkembangan, hingga menyusun jadwal tanam dan pemupukan harian secara interaktif.

## Fitur Utama

### Halaman Publik
- **Beranda (`/`)**: Ringkasan aplikasi dan banner musim aktif Bali beserta pesan rekomendasi dari pengaturan admin.
- **Katalog Tanaman (`/tanaman`)**: Daftar tanaman induk dengan pencarian dan filter kategori, zona lahan Bali, serta musim ideal.
- **Detail Tanaman & Linimasa (`/tanaman/{slug}`)**: Informasi syarat tumbuh, pemilih varietas bibit, dan linimasa fase perkembangan (persemaian hingga panen) beserta jadwal pupuk serta antisipasi hama.
- **Bandingkan Bibit (`/bandingkan`)**: Perbandingan berdampingan hingga 3 varietas (bisa lintas tanaman induk) lengkap dengan penyorotan badge **Tercepat** berdasarkan estimasi hari panen terendah dan filter *Tampilkan hanya yang berbeda*.
- **Kalender Tanam Interaktif (`/kalender`)**: Konversi fase pertumbuhan menjadi tanggal nyata sesuai tanggal mulai semai dan zona lahan, analisis musim Bali otomatis, checklist tugas harian, serta penyimpanan banyak rencana tanam di `localStorage`.

### Panel Admin (Dilindungi Middleware `auth`)
- **Login & Logout (`/login`)**: Autentikasi admin dengan validasi server-side dan proteksi CSRF.
- **Dashboard Ringkasan (`/admin/dashboard`)**: Kartu KPI nyata dari database (tanaman induk, varietas, fase & jadwal pupuk, varietas per musim), daftar pembaruan terbaru, status musim aktif, dan pintasan cepat.
- **CRUD Tanaman Induk (`/admin/tanaman-induk`)**: Kelola komoditas utama dengan pembuatan `slug` unik otomatis dan unggah gambar ke `public/images/plants/`.
- **CRUD Varietas & Fase Tumbuh (`/admin/varietas`)**: Kelola varietas bibit per tanaman induk serta tab khusus pengelolaan fase perkembangan (`growth_stages`) dan jadwal pupuk (`stage_fertilizers`).
- **Pengaturan Musim (`/admin/pengaturan-musim`)**: Konfigurasi mode deteksi otomatis (`auto_detect`), pilihan musim manual (`current_season`), rentang bulan hujan/kemarau, catatan referensi klimatologi, dan pesan rekomendasi yang langsung tampil di Beranda dan Kalender publik.

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13
- **Database**: MySQL / MariaDB (XAMPP)
- **Frontend**: Blade, Tailwind CSS v4, Alpine.js, Vite
- **Testing**: PHPUnit 12

## Instalasi Lokal di XAMPP

### 1. Prasyarat
- **XAMPP** dengan PHP 8.3+ dan MySQL aktif (aktifkan *Apache* dan *MySQL* dari XAMPP Control Panel).
- **Composer** dan **Node.js (npm)** terpasang di komputer.

### 2. Siapkan Proyek & Dependensi
Masuk ke folder proyek (misalnya `d:\PKL\SalurTani` atau di dalam `C:\xampp\htdocs\SalurTani`):

```bash
composer install
npm install
```

### 3. Konfigurasi Environment & Database
Salin `.env.example` menjadi `.env`, lalu buat application key:

```bash
copy .env.example .env
php artisan key:generate
```

Buat database baru di phpMyAdmin bernama `sulur_tani` (collation `utf8mb4_unicode_ci`), lalu sesuaikan konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sulur_tani
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi & Seed Data Awal
Jalankan migrasi sekaligus pengisian data awal tanaman Bali, pengaturan musim, dan akun admin:

```bash
php artisan migrate --seed
```

### 5. Build Aset Frontend
```bash
npm run build
```

*(Untuk pengembangan aktif dengan hot-reload, gunakan `npm run dev` di terminal terpisah.)*

### 6. Jalankan Aplikasi
```bash
php artisan serve
```

Buka browser:
- **Halaman Publik**: `http://127.0.0.1:8000`
- **Login Admin**: `http://127.0.0.1:8000/login`

### Akun Admin Bawaan (hasil `AdminUserSeeder`)
- **Email**: `admin@sulurtani.test`
- **Password**: `sulurtani123`

> Ubah kredensial admin sebelum dipakai di lingkungan produksi.

## Pengujian Otomatis

```bash
php artisan test
```
