# AGENTS.md — UAS IMK Project 1 (Portal Universitas Negeri)

Panduan ini menjadi acuan utama bagi agent dan pengembang dalam membangun **UAS IMK Project 1**: **Portal Universitas Negeri** dengan modul utama **Kalender Akademik** (filter semester berbasis tabel `academic_events`).

## 1. Tujuan & Ruang Lingkup

- Membangun portal informasi Universitas Negeri yang bersih, aksesibel, responsif, dan menerapkan prinsip **Interaksi Manusia dan Komputer (IMK)**.
- Modul inti: **Kalender Akademik** yang menampilkan agenda akademik berdasarkan tabel `academic_events`, lengkap dengan **filter semester**, filter kategori, pencarian kata kunci, dan detail kegiatan.
- Referensi kebutuhan produk ada di [`docs/PRD.md`](docs/PRD.md).
- Referensi prompt UI untuk MCP Stitch ada di [`docs/prompt-desain.md`](docs/prompt-desain.md).
- Hasil ekspor desain dari MCP Stitch disimpan di folder `design/`.

## 2. Tech Stack

- **Backend Framework:** Laravel 13 (wajib **PHP 8.3+**)
- **Templating:** Blade Components (`resources/views/`)
- **Styling:** Tailwind CSS (dikompilasi melalui Vite)
- **Interaktivitas Ringan:** Alpine.js (tanpa SPA framework berat)
- **Database Lokal:** MySQL (development)
- **Database Produksi:** PostgreSQL (Supabase)
- **Deployment:** Vercel (serverless PHP runtime yang mendukung PHP 8.3+)

## 3. Struktur Direktori Utama

```text
.
├── AGENTS.md                 # Konvensi proyek & instruksi agent
├── .gitignore                # Abaikan .env, vendor, node_modules, *.key, dll.
├── docs/
│   ├── PRD.md                # Product Requirements Document
│   └── prompt-desain.md      # Prompt desain UI untuk MCP Stitch
├── design/                   # Folder ekspor aset/HTML dari MCP Stitch
├── api/
│   └── index.php             # (Saat implementasi) Entrypoint Vercel serverless
├── app/
│   ├── Enums/                # Backed Enum PHP (kategori event, tipe semester)
│   ├── Http/Controllers/     # Controller Kalender Akademik & portal
│   └── Models/               # Model AcademicEvent
├── database/
│   ├── migrations/           # Skema portabel MySQL & PostgreSQL
│   └── seeders/              # Data contoh kalender akademik
└── resources/
    ├── css/app.css           # Tailwind CSS
    ├── js/app.js             # Entry Vite + Alpine.js
    └── views/                # Layout & komponen Blade
```

## 4. Aturan Database Lintas-DBMS (MySQL Lokal ↔ PostgreSQL Supabase)

Seluruh kode database **wajib berjalan mulus di MySQL maupun PostgreSQL**:

1. **Gunakan Eloquent / Query Builder**, hindari raw SQL spesifik vendor (`DATE_FORMAT`, `IFNULL`, `YEAR()`, `MONTH()`, `GROUP_CONCAT`, dll.).
2. **Jangan gunakan `enum` level database** untuk kolom yang mungkin bertambah nilainya. Gunakan `string` pada migrasi + **PHP Backed Enum** dan validasi di layer aplikasi agar perubahan lebih aman di PostgreSQL dan MySQL.
3. **Pencarian teks portabel (case-insensitive):** hindari `ILIKE` langsung di Query Builder karena gagal di MySQL. Gunakan pendekatan portabel seperti `whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($keyword) . '%'])` (atau indeks yang sesuai).
4. **Tanggal & waktu:** gunakan kolom `date` untuk tanggal mulai/selesai kegiatan akademik (`start_date`, `end_date`), dan `timestamps()` untuk audit. Format tampilan dilakukan di layer Blade/Carbon dengan locale `id`.
5. **Indeks & constraint eksplisit:** beri indeks pada `academic_year`, `semester`, `category`, `start_date`, serta `is_published` untuk menjaga performa filter.
6. **Koneksi Supabase (PostgreSQL):**
   - Gunakan `DB_CONNECTION=pgsql` dan `DB_SSLMODE=require` di produksi.
   - Jika menggunakan **Supabase Transaction Pooler (port 6543)** di lingkungan serverless Vercel, aktifkan `PDO::ATTR_EMULATE_PREPARES => true` pada konfigurasi koneksi `pgsql` (atau gunakan Session Pooler jika fitur prepared statement native diperlukan).
7. **Migrasi:** selalu uji migrasi dan seeder dengan `php artisan migrate:fresh --seed` di lokal sebelum deploy, dan jalankan migrasi ke Supabase melalui koneksi langsung/session pooler (`--force` di produksi bila diperlukan).

## 5. Aturan Deployment Vercel (Serverless)

- Filesystem Vercel bersifat **read-only**, kecuali `/tmp`.
- Arahkan cache Laravel pada environment Vercel ke `/tmp`:
  - `APP_CONFIG_CACHE=/tmp/config.php`
  - `APP_EVENTS_CACHE=/tmp/events.php`
  - `APP_ROUTES_CACHE=/tmp/routes.php`
  - `APP_VIEWS_CACHE=/tmp/views.php`
  - `VIEW_COMPILED_PATH=/tmp/views` (bila perlu)
- Gunakan `LOG_CHANNEL=stderr` agar log muncul di Vercel Logs.
- Hindari `SESSION_DRIVER=file` dan `CACHE_STORE=file` yang bergantung pada disk permanen; gunakan `cookie` atau `database` (sesuai kebutuhan autentikasi/sesi).
- Pastikan runtime `vercel-php` yang dipilih mendukung **PHP 8.3+** sesuai syarat Laravel 13.
- Aset Tailwind CSS & Alpine.js wajib terkompilasi dengan `npm run build` ke `public/build` dan dirutekan dengan benar di `vercel.json`.
- Jangan menyimpan upload file permanen di filesystem lokal; gunakan Supabase Storage atau layanan eksternal jika fitur unggah ditambahkan.

## 6. Konvensi Kode & Desain UI (Fokus IMK)

- **Server-first, progressive enhancement:** filter semester tetap bekerja lewat query string URL (`?semester=ganjil&academic_year=2026/2027&category=...&q=...`) sehingga link dapat dibagikan (shareable), di-bookmark, dan ramah tombol Back browser. Alpine.js digunakan untuk memperhalus UX (drawer filter mobile, modal detail event, transisi ringan, reset filter, pencarian debounce).
- **Aksesibilitas (WCAG 2.1 AA):**
  - Gunakan elemen HTML semantik (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`).
  - Kontras warna teks minimal 4.5:1 (3:1 untuk teks besar).
  - Semua input filter memiliki `<label>` eksplisit, fokus keyboard (`focus-visible`) jelas, dan modal/drawer memiliki dukungan tombol `Escape`.
  - Gunakan `aria-current`, `aria-live="polite"` untuk pembaruan jumlah hasil filter, dan teks alternatif yang bermakna.
- **Prinsip IMK / Usability:**
  - Status sistem terlihat jelas (badge semester aktif, jumlah agenda ditemukan, indikator tanggal hari ini/berlangsung/selesai).
  - Sediakan **Empty State** yang ramah dengan tombol "Reset Filter" saat hasil pencarian kosong.
  - Sediakan **Error Handling** dan pesan validasi dalam Bahasa Indonesia yang jelas.
  - Desain **mobile-first** dan responsif dari lebar 360px hingga desktop lebar.
- **Kualitas Blade & Tailwind:**
  - Pecah UI menjadi komponen Blade yang dapat digunakan ulang (`resources/views/components/`).
  - Gunakan escaping default Blade `{{ }}`; hindari `{!! !!}` kecuali konten sudah disanitasi ketat.
  - Jangan gunakan class Tailwind dinamis hasil penggabungan string tidak utuh (mis. `bg-{{ $color }}-500`); selalu gunakan mapping string class utuh di PHP/Enum.

## 7. Keamanan & Git

- **Dilarang keras** melakukan commit `.env`, `.env.*` (kecuali `.env.example`), kredensial Supabase, `APP_KEY`, atau file `*.key`.
- Selalu sediakan `.env.example` yang lengkap tanpa rahasia asli.
- Gunakan validasi server-side (Form Request atau `$request->validate()`) pada seluruh parameter filter dan input form.
- Aktifkan CSRF protection pada seluruh request mutasi (`POST`, `PUT`, `PATCH`, `DELETE`).
- Gunakan `APP_DEBUG=false` di produksi.

## 8. Verifikasi Wajib Sebelum Menyelesaikan Perubahan

1. Jalankan pengujian otomatis (saat aplikasi Laravel sudah terpasang): `php artisan test`
2. Pastikan build frontend berhasil tanpa error: `npm run build`
3. Periksa migrasi & seeder berjalan bersih di database lokal (MySQL) dan tetap kompatibel dengan PostgreSQL.
4. Uji skenario filter semester, kombinasi kategori + pencarian, URL shareable, empty state, dan tampilan mobile vs desktop.
