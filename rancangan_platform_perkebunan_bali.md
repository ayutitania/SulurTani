# Rancangan Konsep & Struktur Website — Sulur Tani

Dokumen ini merangkum hasil *brainstorming* untuk pembuatan website platform informasi dan perencanaan tanam sayur serta buah yang disesuaikan dengan kondisi musim di Indonesia, khususnya di Bali. Dirancang sebagai acuan proyek tugas kuliah maupun portofolio.

## 1. Konsep Produk & Ruang Lingkup (MVP)

### Elevator Pitch

Platform informasi dan perencana tanam sayur serta buah berbasis musim di Bali yang membantu pengguna memilih varietas bibit terbaik, memahami siklus hidup tanaman dari semai hingga panen, serta menjadwalkan perawatan dan pemupukan sesuai musim kemarau/hujan dan ketinggian lahan.

### Target Pengguna

* Petani pemula atau pemilik lahan skala kecil/pekarangan di Bali.

* Masyarakat umum atau mahasiswa yang mencari panduan tanam terstruktur.

### Masalah yang Diselesaikan

Informasi pertanian di internet umumnya berupa artikel panjang yang tersebar dan jarang menyajikan kecocokan musim lokal, perbandingan varietas bibit berdampingan, maupun jadwal pemupukan berbasis hari secara terstruktur.

### Batasan Ruang Lingkup (MVP)

* **Tanpa API cuaca berbayar:** menggunakan aturan kalender musim Indonesia/Bali (**Kemarau: Apr–Okt**, **Hujan: Nov–Mar**).

* **Tanpa e-commerce/jual-beli bibit:** fokus murni pada edukasi, perbandingan, dan perencanaan tanam.

* **Penyimpanan rencana tanam:** cukup menggunakan `localStorage` untuk versi awal (login opsional jika diwajibkan untuk tugas kuliah).

### Identitas Brand

* **Nama Platform:** Sulur Tani

* **Tagline:** *"Pilih bibit, pahami fase, panen tepat waktu"*

* **Filosofi Logo:** Ikon dua daun tunas dengan pangkal spiral hijau hutan (`#1F5E3B`) yang melambangkan sulur pertumbuhan serta siklus musim tanam dari bibit hingga panen.

* **Design System Dasar:** Warna utama `#1F5E3B` (*Forest Green*), aksen `#D99B26` (*Harvest Amber*), latar `#F8FAF7` (*Warm Ivory*), dan tipografi **Plus Jakarta Sans**.

* **Arah Nada Bahasa:** Ramah, praktis, dan jelas untuk petani pemula maupun penggiat kebun skala kecil/pekarangan di Bali.

## 2. Alur Pengguna Utama & Integrasi 3 Fitur Unggulan

Tiga fitur interaktif utama saling terhubung dalam satu alur produk yang utuh:

```
Beranda (/)
  └─> Rekomendasi "Cocok ditanam bulan ini di Bali"
        └─> Katalog Tanaman (/tanaman)
              └─> Detail Tanaman & Linimasa (/tanaman/[slug])
                    ├─> Bandingkan Bibit (/bandingkan?tanaman=[slug])
                    └─> Jadikan Rencana Tanam
                          └─> Kalender Tanam Interaktif (/kalender?varietas=[slug])



```

1. **Perbandingan Bibit (Tahap Memilih):** Menyorot perbedaan varietas (hari panen, ketahanan musim, kebutuhan air, hasil).

2. **Linimasa Fase Perkembangan (Tahap Mempelajari):** Memvisualisasikan tahap *Persemaian → Vegetatif → Pembungaan → Pembuahan → Panen* lengkap dengan pupuk, perawatan, dan potensi hama.

3. **Kalender Tanam (Tahap Menjalankan):** Mengonversi linimasa menjadi tanggal nyata berdasarkan tanggal mulai tanam dan analisis kecocokan musim Bali.

## 3. Navigasi Global

* **Navbar (maksimal 4 menu + 1 tombol):** `Beranda` · `Katalog Tanaman` · `Bandingkan Bibit` · `Kalender Tanam` *(kanan: pencarian / tombol utama **Mulai Rencana**)*.

* **Footer:** Nama proyek, deskripsi singkat fokus iklim Bali, tautan cepat, dan catatan bahwa informasi bersifat panduan edukatif.

## 4. Struktur Hierarki & URL (Tanaman Induk → Varietas)

Katalog menggunakan pola **bertingkat** agar tidak dipenuhi kartu duplikat dari tanaman yang sama:

| Route / URL | Fungsi | 
| ----- | ----- | 
| `/` | Beranda, pencarian cepat, banner musim saat ini, rekomendasi tanaman | 
| `/tanaman` | Katalog **Tanaman Induk** (Cabai, Tomat, Semangka, Kubis, dll.) | 
| `/tanaman/[slug]` | Detail tanaman induk + daftar pilihan semua varietasnya | 
| `/tanaman/[slug]?varietas=[v-slug]` | Detail tanaman dengan linimasa & CTA aktif mengikuti varietas terpilih | 
| `/bandingkan` | Halaman perbandingan 2–3 varietas berdampingan | 
| `/bandingkan?tanaman=[slug]` | Otomatis memuat varietas dari satu tanaman induk | 
| `/kalender` | Kalender tanam interaktif & rencana tersimpan | 
| `/kalender?varietas=[v-slug]` | Form kalender otomatis terisi varietas yang dipilih sebelumnya | 
| `/admin` *(opsional)* | Panel CRUD admin untuk mengelola tanaman, varietas, fase, dan pupuk | 

## 5. Detail Struktur Halaman & Komponen

### A. Beranda (`/`)

* **Hero Section:** Headline singkat, kolom pencarian tanaman, dan 2 tombol utama (*Jelajahi Tanaman* & *Buat Kalender Tanam*).

* **Banner Musim Saat Ini:** Widget otomatis membaca bulan berjalan (misal: *"Desember masuk Musim Hujan di Bali — cek tanaman yang tahan lembap"*).

* **Grid "Rekomendasi Bulan Ini":** 4–6 kartu tanaman yang ideal ditanam saat ini.

* **Pengantar 3 Fitur Utama:** Ringkasan visual alur *Bandingkan → Pahami Linimasa → Jadwalkan*.

### B. Katalog Tanaman (`/tanaman`)

* **Panel Filter:** Kategori (*Sayur Buah*, *Sayur Daun*, *Buah Semusim*, *Buah Tropis*), Zona Ketinggian (*Dataran Rendah*, *Dataran Tinggi*, *Keduanya*), dan Kecocokan Musim (*Kemarau*, *Hujan*, *Sepanjang Tahun*).

* **Grid Kartu Tanaman (per Tanaman Induk):**

  * Foto & nama komoditas induk (misal: *Cabai*).

  * Badge jumlah varietas (misal: `3 varietas`).

  * Rentang estimasi hari panen tercepat–terlama (misal: `75–105 hari`).

  * Badge musim ideal & zona lahan.

### C. Detail Tanaman & Linimasa (`/tanaman/[slug]`)

1. **Header Komoditas:** Foto, nama, deskripsi singkat, serta 4 metrik cepat (*Estimasi Panen*, *pH Tanah Ideal*, *Kebutuhan Air*, *Musim Ideal*).

2. **Pemilih Varietas (*Variety Selector*):** Deretan kartu/pill interaktif (misal: `Rawit Lokal Bali · 90 hari`, `Rawit Hibrida · 75 hari`, `Cabai Besar · 85 hari`) + tautan *"Bandingkan semua varietas →"*.

3. **Ringkasan Varietas Terpilih:** Keunggulan singkat, kebutuhan air, dan toleransi musim.

4. **Linimasa Fase Perkembangan (Dinamis):**

   * Klik tiap fase (*Persemaian → Vegetatif → Pembungaan → Pembuahan → Panen*).

   * Menampilkan rentang hari (menyesuaikan varietas aktif), tugas perawatan utama, **pupuk & dosis**, serta **potensi hama/penyakit**.

5. **Syarat Tumbuh & Tips Bali:** Media tanam, jarak tanam, dan catatan khusus kondisi lokal (naungan/drainase).

6. **Tombol Utama (CTA):** `Jadwalkan Varietas Ini di Kalender`.

### D. Bandingkan Bibit (`/bandingkan`)

1. **Header & Kontrol Cepat:** Toggle *"Tampilkan hanya yang berbeda"* dan tombol *"Kosongkan Semua"*.

2. **Slot Pemilih (2–3 Kolom, *Sticky*):** Dropdown 2 langkah (*Pilih Tanaman Induk → Pilih Varietas*). Pada layar mobile ditampilkan 2 kolom sejajar dengan scroll horizontal untuk kolom ke-3.

3. **Tabel Perbandingan Berdampingan:**

   * **Ringkasan Utama:** Estimasi hari panen (sorot otomatis label `Tercepat`), kategori, musim ideal.

   * **Kecocokan Lingkungan (Bali):** Zona dataran, ketahanan hujan, kebutuhan sinar matahari & air.

   * **Produktivitas & Perawatan:** Estimasi hasil panen, tingkat kesulitan, jarak tanam.

   * **Catatan:** Kelebihan dan risiko/kekurangan.

4. **Baris Aksi Bawah (Sticky CTA):** Tombol `Jadwalkan di Kalender` dan tautan `Lihat Linimasa Lengkap` pada tiap kolom.

5. **Empty State:** Sediakan tombol *preset* perbandingan cepat (misal: *Cabai Rawit Lokal vs Hibrida*).

### E. Kalender Tanam Interaktif (`/kalender`)

1. **Bar Pengaturan Rencana:** Dropdown Tanaman & Varietas, *Date Picker* Tanggal Mulai Tanam/Semai, pilihan Zona Lahan Bali (`Dataran Rendah` / `Dataran Tinggi`), dan tombol `Simpan Rencana`.

2. **Kartu Ringkasan & Analisis Musim Bali:** Rentang tanggal *Mulai Semai → Panen Pertama*, bar progres durasi tiap fase, dan **Banner Peringatan Musim Dinamis**.

3. **Grid Kalender Bulanan:** Navigasi bulan `<` `>`, tombol cepat `Ke Bulan Panen`, blok tanggal berwarna sesuai fase, ikon penanda tugas (*pupuk*, *perawatan*, *panen*), dan legenda warna.

4. **Panel Detail Tanggal & Agenda (Sidebar/Drawer):** Saat tanggal diklik, menampilkan *Hari ke-X*, fase aktif, daftar tugas (misal pemupukan susulan beserta dosis), serta **checkbox selesai** (tersimpan di `localStorage`).

5. **Daftar Rencana Tersimpan:** Berpindah antar beberapa rencana tanam atau menghapus rencana.

## 6. Daftar API Endpoint per Halaman

Berikut pemetaan *endpoint* REST API (misal dengan prefix `/api/v1`) yang dibutuhkan setiap halaman agar frontend dan backend terpisah rapi:

### A. Beranda (`/`)

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `GET` | `/api/v1/season/current` | Mengembalikan info musim aktif di Bali berdasarkan bulan saat ini (`kemarau` / `hujan`) beserta pesan ringkas | 
| `GET` | `/api/v1/plants/recommended?month=12&limit=6` | Mengambil 4–6 kartu tanaman yang cocok ditanam pada bulan berjalan | 
| `GET` | `/api/v1/plants/search?q=cabai` | Pencarian cepat (*autocomplete*) dari Hero Section | 

### B. Katalog Tanaman (`/tanaman`)

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `GET` | `/api/v1/plants` | Mengambil daftar **Tanaman Induk** beserta `variety_count` dan rentang `min_days`–`max_days` | 
| `GET` | `/api/v1/plants?category=sayur_buah&altitude=rendah&season=kemarau&q=` | Versi terfilter & pencarian katalog tanaman | 
| `GET` | `/api/v1/filters` *(opsional)* | Mengembalikan daftar opsi filter (kategori, zona dataran, musim) secara dinamis dari database | 

### C. Detail Tanaman & Linimasa (`/tanaman/[slug]`)

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `GET` | `/api/v1/plants/:slug` | Mengambil detail tanaman induk (syarat tumbuh, pH, tips Bali) sekaligus daftar varietasnya | 
| `GET` | `/api/v1/plants/:slug/stages` | Mengambil linimasa fase perkembangan beserta daftar pupuk & hama per fase | 
| `GET` | `/api/v1/plants/:slug/stages?variety=rawit-lokal-bali` | Mengambil linimasa dengan rentang hari yang sudah disesuaikan varietas terpilih | 

### D. Bandingkan Bibit (`/bandingkan`)

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `GET` | `/api/v1/varieties` | Mengisi opsi dropdown 2 langkah (*Tanaman Induk → Varietas*) | 
| `GET` | `/api/v1/varieties/compare?ids=rawit-lokal-bali,rawit-hibrida` | Mengambil data perbandingan 2–3 varietas berdampingan (mendukung `?slugs=...` atau `?plant=cabai`) | 
| `GET` | `/api/v1/plants/:slug/varieties` | Mengisi otomatis slot perbandingan saat user datang dari `/bandingkan?tanaman=cabai` | 

### E. Kalender Tanam Interaktif (`/kalender`)

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `GET` | `/api/v1/varieties` | Mengisi dropdown pilihan tanaman & varietas | 
| `GET` | `/api/v1/calendar/generate?variety=rawit-lokal-bali&start_date=2026-12-21&altitude=rendah` | Menghitung otomatis jadwal fase, tanggal pemupukan, dan analisis peringatan musim Bali | 
| `GET` | `/api/v1/plans` *(opsional — jika pakai login/DB)* | Mengambil semua rencana tanam tersimpan milik user | 
| `POST` | `/api/v1/plans` *(opsional — jika pakai login/DB)* | Menyimpan rencana tanam baru | 
| `PATCH` | `/api/v1/plans/:id/tasks/:taskId` *(opsional)* | Memperbarui status centang selesai pada tugas pemupukan/perawatan | 
| `DELETE` | `/api/v1/plans/:id` *(opsional)* | Menghapus rencana tanam | 

*(Catatan: Untuk versi MVP tanpa login, endpoint `/api/v1/plans*` tidak wajib dibuat karena data rencana & centang tugas disimpan di `localStorage` browser.)*

### F. Panel Admin Sederhana (`/admin`) *(Opsional)*

| Method | Endpoint | Fungsi | 
| ----- | ----- | ----- | 
| `POST` | `/api/v1/auth/login` | Autentikasi admin | 
| `POST` / `PUT` / `DELETE` | `/api/v1/admin/plants` & `/:id` | Tambah, ubah, dan hapus data tanaman induk | 
| `POST` / `PUT` / `DELETE` | `/api/v1/admin/varieties` & `/:id` | Tambah, ubah, dan hapus data varietas bibit | 
| `POST` / `PUT` / `DELETE` | `/api/v1/admin/stages` & `/:id` | Kelola fase perkembangan tanaman | 
| `POST` / `PUT` / `DELETE` | `/api/v1/admin/fertilizers` & `/:id` | Kelola jadwal, jenis, dan dosis pupuk per fase | 

## 7. Strategi Data & Rekomendasi Seed Data Bali

### Pemisahan Data (Agar Tidak Duplikasi)

* **Disimpan di `Tanaman Induk`:** Tahap dasar pertumbuhan, jenis pupuk utama, hama umum, dan panduan perawatan dasar.

* **Disimpan di `Varietas`:** Nama varietas, estimasi hari panen, toleransi musim hujan/kemarau, kebutuhan air, potensi hasil, serta catatan khusus.

### Contoh 6–8 Komoditas Awal untuk Demo

| Kategori | Contoh Komoditas | Konteks Musim / Zona Bali | 
| ----- | ----- | ----- | 
| **Sayur Buah** | Cabai rawit, tomat, terong | Umum di dataran rendah–menengah; sensitif drainase saat musim hujan | 
| **Sayur Daun** | Kubis, selada, brokoli | Ideal di dataran tinggi (kawasan Bedugul/Kintamani) | 
| **Buah Semusim** | Semangka, melon | Paling optimal saat musim kemarau dengan sinar matahari penuh | 
| **Buah Tropis** | Stroberi (dataran tinggi), pepaya California | Menunjukkan variasi rentang waktu panen yang kontras di linimasa | 

## 8. Logika Musim Bali & Perhitungan Kalender

Perhitungan seluruh jadwal cukup diturunkan dari satu input **`start_date`**:

* **Tanggal mulai fase:** `start_date + stage.start_day`

* **Tanggal akhir fase:** `start_date + stage.end_day`

* **Tanggal pemupukan:** `start_date + fertilizer.trigger_day`

* **Deteksi musim Bali (berdasarkan nomor bulan 1–12):**

  * Bulan `11, 12, 1, 2, 3` → **Musim Hujan** *(tampilkan pengingat drainase & risiko jamur untuk tanaman sensitif lembap)*.

  * Bulan `4, 5, 6, 7, 8, 9, 10` → **Musim Kemarau** *(tampilkan pengingat frekuensi siram & mulsa)*.

* **Penyesuaian Zona Lahan:**

  * `Dataran Tinggi`: suhu lebih sejuk, ideal untuk sayur daun/stroberi, beri catatan laju pertumbuhan sedikit lebih lambat pada komoditas tertentu.

## 9. Gambaran Skema Database Awal

* `plants`: `id`, `name`, `slug`, `category`, `altitude_zone`, `ideal_season`, `soil_ph`, `summary`

* `seed_varieties`: `id`, `plant_id`, `variety_name`, `slug`, `days_to_harvest`, `water_need`, `rain_tolerance`, `yield_estimate`, `pros`, `cons`

* `growth_stages`: `id`, `plant_id`, `stage_order`, `stage_name`, `start_day`, `end_day`, `care_guide`, `common_issues`

* `stage_fertilizers`: `id`, `stage_id`, `fertilizer_name`, `type` (`organik`/`anorganik`), `trigger_day`, `dosage`, `application_method`

* `planting_plans` *(opsional jika memakai login/database)*: `id`, `user_id`, `variety_id`, `start_date`, `altitude_zone`, `notes`

## 10. Rekomendasi Tech Stack

* **Opsi Modern (Kuat untuk Portofolio Web Dev):** Next.js (App Router) + Tailwind CSS + PostgreSQL (Supabase/Neon) + Prisma ORM.

* **Opsi Klasik Tugas Kuliah (Jika Wajib MVC):** Laravel + Blade/Inertia + MySQL (mudah untuk panel `/admin` CRUD).

* **Pendukung UI:** Recharts (opsional untuk visual perbandingan numerik bibit) & komponen grid kalender kustom.

## 11. Design System & Palet Warna (Figma & Tailwind CSS)

### Palet Warna Utama & Netral

| Peran Token | Nama | Hex | Penggunaan Utama |
| :--- | :--- | :--- | :--- |
| `primary` | Forest Green | `#1F5E3B` | Header/navbar aktif, tombol utama, ikon kunci, logo |
| `primary-hover` | Deep Canopy | `#17472C` | State hover tombol utama |
| `primary-soft` | Sage Mist | `#E8F3EC` | Latar highlight kartu terpilih, hover baris, badge hijau |
| `accent` | Harvest Amber | `#D99B26` | Tombol CTA penting, sorotan label `Tercepat` |
| `accent-soft` | Warm Sunlight | `#FCF4E1` | Latar banner rekomendasi / tips Bali |
| `surface-bg` | Warm Ivory | `#F8FAF7` | Latar belakang utama halaman (*canvas*) |
| `surface-card` | Pure White | `#FFFFFF` | Latar kartu tanaman, tabel perbandingan, panel kalender |
| `border-default` | Soft Stone | `#E2E8E4` | Garis tepi kartu, divider tabel, border input |
| `text-primary` | Charcoal Leaf | `#18261E` | Judul & teks isi utama |
| `text-secondary` | Moss Gray | `#55665C` | Subjudul, metadata kartu, deskripsi singkat |

### Kode Warna Fase Kalender & Status Musim

| Fase / Status | Latar (`bg`) | Aksen / Teks (`text` / `border`) | Arti |
| :--- | :--- | :--- | :--- |
| **Persemaian** | `#FEF3C7` | `#92400E` | Tahap semai benih & adaptasi awal |
| **Vegetatif** | `#DCFCE7` | `#166534` | Pertumbuhan daun, batang, & sulur |
| **Pembungaan** | `#FCE7F3` | `#9D174D` | Muncul bunga & penyerbukan |
| **Pembuahan** | `#FFEDD5` | `#9A3412` | Pembentukan & pembesaran buah |
| **Panen** | `#FEF08A` | `#854D0E` | Estimasi panen pertama / berulang |
| **Status: Aman / Kemarau** | `#E0F2FE` | `#075985` | Info musim kemarau / pengingat siram |
| **Status: Waspada / Hujan** | `#FEE2E2` | `#991B1B` | Peringatan curah hujan tinggi / risiko jamur |

* **Indikator Titik Tugas di Kalender:** Pupuk (`#1F5E3B`) · Perawatan (`#0284C7`) · Panen (`#D99B26`).
* **Tipografi:** **Plus Jakarta Sans** (`400` Body, `500` Meta, `600` Card Title/Badge, `700` Heading).
* **Gaya Kartu & Komponen:** Radius kartu `16px` (`rounded-2xl`), border `1px #E2E8E4`, tombol `12px` (`rounded-xl`), badge `999px` (`rounded-full`).

## 12. Checklist Langkah Selanjutnya

* \[x\] Finalisasi nama proyek (**Sulur Tani**), tagline, logo, & palet warna (`#1F5E3B` + `#D99B26`)

* \[ \] Buat *wireframe* low-fidelity di Figma berdasarkan susunan komponen di atas

* \[ \] Susun skema database SQL lengkap & relasi (`plants`, `seed_varieties`, `growth_stages`, `stage_fertilizers`)

* \[x\] Kumpulkan *seed data* awal 6 komoditas (12 varietas) relevan di Bali (`seed-tanaman-bali.json`)

* \[ \] Setup repositori proyek & bangun MVP berurutan: Katalog → Detail Linimasa → Bandingkan Bibit → Kalender Tanam