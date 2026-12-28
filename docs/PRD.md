# PRD — Portal Universitas Negeri Nusantara (Modul Kalender Akademik)

| Informasi | Detail |
| :--- | :--- |
| **Proyek** | UAS IMK Project 1 |
| **Produk** | Portal Universitas Negeri Nusantara — Modul Kalender Akademik (`academic_events`) |
| **Nama Mahasiswa** | Afid Maulana Triando |
| **NIM** | C030325003 |
| **Institusi** | Politeknik Negeri Banjarmasin |
| **Versi Dokumen** | 1.1 (Selaras dengan README, Desain Stitch, dan Scaffold `portal-laravel/`) |
| **Status** | Desain Selesai • Scaffold Laravel 13 Tersedia |
| **Stack Utama** | Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel |

---

## 1. Latar Belakang & Tujuan

Mahasiswa, dosen, dan tenaga kependidikan membutuhkan satu portal resmi universitas yang mudah dipindai untuk mengetahui jadwal akademik penting—seperti KRS, perkuliahan, ujian (UTS/UAS), libur, dan wisuda—tanpa harus membuka banyak file PDF statis.

**Tujuan Proyek (berorientasi IMK):**
1. Menyediakan **Portal Universitas Negeri Nusantara** dengan 9 bagian informasi utama, navigasi jelas, hierarki visual kuat, dan identitas institusi yang tepercaya.
2. Menghadirkan modul **Kalender Akademik** interaktif berbasis tabel `academic_events` dengan **filter semester**, **filter kategori**, **pencarian agenda**, dan **empty state**.
3. Menerapkan prinsip usability & aksesibilitas (**WCAG 2.1 AA**) dengan responsivitas **Desktop (`1366px`)** dan **Mobile (`360px`)** tanpa *horizontal overflow*.
4. Menjamin kesiapan arsitektur untuk pengembangan lokal (**MySQL**) hingga produksi serverless (**PostgreSQL Supabase + Vercel**).

---

## 2. Identitas Visual & Sistem Desain

Referensi lengkap tersedia pada [`design/DESIGN.md`](../design/DESIGN.md) dan [`design/tailwind.config.js`](../design/tailwind.config.js).

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| **Biru Tua Akademik (Primary)** | `#0F2A4A` | Navbar, Hero, kartu Visi, Footer, tab/tombol utama |
| **Emas Hangat (Accent)** | `#D4A017` | Tombol CTA utama, tombol **Portal Admin**, sorotan agenda penting, aksen identitas |
| **Latar Terang (Surface)** | `#F8FAFC` / `#FFFFFF` | Latar halaman dan permukaan kartu |
| **Teks Utama** | `#1A1C1E` | Teks isi berkontras tinggi (WCAG AA/AAA) |
| **Tipografi** | `PT Serif`, `PT Sans`, `Source Code Pro` | Judul editorial, isi/UI fungsional, dan rentang tanggal tabular |
| **Target Viewport** | Desktop `1366px` & Mobile `360px` | Fluid 1 kolom di mobile dengan `overflow-x-hidden` |

---

## 3. Target Pengguna

| Persona | Kebutuhan Utama |
| :--- | :--- |
| **Mahasiswa** | Cepat mengecek jadwal KRS, perkuliahan, UTS/UAS, libur semester, dan wisuda melalui HP maupun laptop. |
| **Dosen & Staf Akademik** | Melihat rentang minggu perkuliahan, periode ujian, dan agenda wisuda serta membagikan tautan jadwal ke kelas. |
| **Calon Mahasiswa / Publik** | Mengakses profil pimpinan, berita, visi & misi, program studi (`D3`/`S1`/`S2`), fasilitas, dan kalender akademik tanpa harus login. |

---

## 4. Ruang Lingkup (Scope)

### 4.1 Termasuk dalam MVP (In-Scope)
- Halaman publik **Portal Universitas Negeri Nusantara** dengan 9 bagian berurutan:
  1. **Navbar responsif** (logo, tautan `Beranda`, `Profil`, `Program Studi`, `Berita`, `Kalender Akademik`, `Fasilitas`, tombol **Portal Admin**, dan menu hamburger mobile).
  2. **Hero Section** (judul `"Mencetak Generasi Unggul & Berdaya Saing"`, subjudul singkat, CTA `"Lihat Kalender Akademik"` & `"Jelajahi Program Studi"`).
  3. **Sambutan Pimpinan** (foto rektor, kutipan sambutan, nama & jabatan).
  4. **Berita & Pengumuman** (grid 3 kolom kartu berita + daftar pengumuman penting ber-badge tanggal).
  5. **Visi & Misi** (dua kartu sejajar di desktop, bertumpuk di mobile).
  6. **Program Studi** (kartu program studi unggulan jenjang `D3`/`S1`/`S2`).
  7. **Fasilitas** (`Perpustakaan`, `Laboratorium`, `Auditorium`, `Area Olahraga`).
  8. **Modul Khusus — Kalender Akademik (`academic_events`)**.
  9. **Footer** (alamat, kontak, tautan cepat, media sosial, hak cipta).
- Daftar agenda akademik dari tabel `academic_events`.
- **Filter semester** (dropdown `"Pilih Semester"`, contoh: `2026/2027 Ganjil`, `2026/2027 Genap`, `Semua Semester`).
- **Filter kategori** berbentuk tab/chip: `Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`.
- **Pencarian agenda** (judul, deskripsi, lokasi) yang case-insensitive dan portabel di MySQL & PostgreSQL, dengan rencana penyempurnaan *real-time* di sisi klien (Alpine.js).
- Penanda status waktu kegiatan relatif terhadap hari ini (**Akan Datang**, **Berlangsung**, **Selesai**).
- Modal detail agenda (Alpine.js, dukungan tombol `Escape`) dan halaman detail fallback (`/kalender-akademik/{academicEvent:slug}`).
- Tombol **Reset Filter**, URL query string yang dapat dibagikan, dan **Empty State** informatif.
- Mode ramah cetak (`print:` styling Tailwind).
- Seeder idempotent (`firstOrCreate`) untuk minimal 2 semester (`2026/2027 Ganjil` & `2026/2027 Genap`).

### 4.2 Di Luar MVP (Out-of-Scope / Pengembangan Lanjutan)
- Sistem autentikasi SSO kampus & panel admin CRUD penuh di balik tombol **Portal Admin** (saat ini membuka modal informasi bila rute `admin.login` belum terdaftar).
- Notifikasi email/WhatsApp/push reminder.
- Ekspor `.ics` dan sinkronisasi dua arah dengan Google Calendar.

---

## 5. User Stories

1. **Sebagai mahasiswa**, saya ingin memilih semester (`2026/2027 Ganjil` / `2026/2027 Genap`) agar hanya melihat agenda yang relevan.
2. **Sebagai mahasiswa**, saya ingin memfilter kategori (`Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`) agar menemukan tenggat penting dengan cepat.
3. **Sebagai pengguna**, saya ingin mencari agenda berdasarkan kata kunci (mis. `KRS`, `UTS`, `UAS`, `Wisuda`) tanpa harus menggulir seluruh daftar.
4. **Sebagai pengguna mobile (`360px`)**, saya ingin mengakses seluruh bagian portal dan jadwal akademik tanpa zoom atau *horizontal scroll*.
5. **Sebagai dosen**, saya ingin membagikan tautan URL hasil filter semester/kategori kepada mahasiswa.
6. **Sebagai pengguna**, saya ingin melihat pesan ramah (**Empty State**) dan tombol **Reset Filter** saat tidak ada agenda yang cocok.

---

## 6. Kebutuhan Fungsional

| ID | Fitur | Deskripsi | Prioritas |
| :--- | :--- | :--- | :--- |
| **FR-01** | Shell Portal 9 Bagian | Navbar (dengan tombol **Portal Admin**), Hero, Sambutan Pimpinan, Berita & Pengumuman, Visi & Misi, Program Studi, Fasilitas, Kalender Akademik, Footer. | Wajib |
| **FR-02** | Ringkasan Status Agenda | Menampilkan total agenda semester terpilih, agenda yang sedang berlangsung hari ini, dan agenda terdekat berikutnya. | Wajib |
| **FR-03** | Filter Semester | Dropdown `"Pilih Semester"` (`2026/2027 Ganjil`, `2026/2027 Genap`, `Semua Semester`) yang tersinkron dengan query string URL. | Wajib |
| **FR-04** | Filter Kategori | Tab filter kategori: `Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda` dengan badge warna + label teks (bukan warna saja). | Wajib |
| **FR-05** | Pencarian Agenda | Pencarian kata kunci case-insensitive pada `title`, `description`, dan `location` (portabel MySQL & PostgreSQL). | Wajib |
| **FR-06** | Kartu Agenda Akademik | Menampilkan rentang tanggal, durasi hari, judul, deskripsi ringkas, badge kategori, status waktu, lokasi, dan tombol **Detail**. | Wajib |
| **FR-07** | Detail Agenda | Modal detail (Alpine.js + `Escape`) serta fallback tautan langsung `/kalender-akademik/{slug}`. | Wajib |
| **FR-08** | Reset & Empty State | Tombol **Reset Filter** dan tampilan kosong informatif saat hasil filter/pencarian nihil. | Wajib |
| **FR-09** | Ramah Cetak | Gaya `print:` Tailwind untuk mencetak jadwal semester tanpa navbar/footer. | Direkomendasikan |
| **FR-10** | Ekspor `.ics` (Opsional) | Unduh agenda terpilih ke format `.ics`. | Opsional |

---

## 7. Kebutuhan Non-Fungsional

- **Performa:** Indeks eksplisit tunggal & komposit pada tabel `academic_events`; aset CSS/JS dikompilasi melalui Vite.
- **Responsivitas:** Teroptimasi untuk Desktop (`1366px`), Tablet, dan Mobile (`360px`) tanpa *horizontal overflow*.
- **Aksesibilitas (IMK):** WCAG 2.1 AA — kontras warna ≥4.5:1, *skip link*, navigasi keyboard lengkap (`Tab`, `Enter`, `Escape`), label form eksplisit, `aria-current`, dan `aria-live="polite"`.
- **Keamanan:** Validasi whitelist server-side pada parameter filter, query terparameterisasi Eloquent, Blade auto-escaping `{{ }}` / `Js::from()`, `APP_DEBUG=false` di produksi, tanpa kredensial di repositori.
- **Portabilitas Database:** Migrasi, query, dan seeder berjalan identik di **MySQL lokal** dan **PostgreSQL Supabase** (pengurutan opsi semester `SELECT DISTINCT` dilakukan di layer PHP).
- **Kesiapan Serverless:** Kompatibel dengan filesystem read-only **Vercel** (cache ke `/tmp`, log ke `stderr`, session/cache non-file).

---

## 8. Arsitektur & Spesifikasi Teknis

| Lapisan | Teknologi | Lokasi / Catatan |
| :--- | :--- | :--- |
| **Framework** | Laravel 13 | PHP 8.3+ (`portal-laravel/`) |
| **Template Engine** | Blade | `portal-laravel/resources/views/portal/index.blade.php` |
| **CSS & Interaktivitas** | Tailwind CSS + Alpine.js | Build melalui Vite; token warna `#0F2A4A`, `#D4A017`, `#F8FAFC` |
| **Database Lokal** | MySQL 8.x | `DB_CONNECTION=mysql` |
| **Database Produksi** | PostgreSQL (Supabase) | `DB_CONNECTION=pgsql`, `DB_SSLMODE=require` |
| **Hosting** | Vercel Serverless | Entrypoint `api/index.php` + `vercel.json`, runtime PHP 8.3+ |

---

## 9. Rancangan Skema Database: `academic_events`

Migrasi tersedia di [`portal-laravel/database/migrations/2026_12_29_000001_create_academic_events_table.php`](../portal-laravel/database/migrations/2026_12_29_000001_create_academic_events_table.php). Skema dirancang **portabel** antara MySQL dan PostgreSQL (kolom `string`, tanpa `ENUM` native DBMS).

| Kolom | Tipe Migrasi Laravel | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `id()` | Tidak | Auto | Primary key |
| `title` | `string('title', 180)` | Tidak | - | Judul kegiatan akademik |
| `slug` | `string('slug', 200)` | Tidak | - | Identifier unik ramah URL |
| `description` | `text('description')` | Ya | `null` | Deskripsi lengkap / catatan pelaksanaan |
| `academic_year` | `string('academic_year', 9)` | Tidak | - | Format `YYYY/YYYY`, contoh `2026/2027` |
| `semester` | `string('semester', 20)` | Tidak | - | Nilai valid: `ganjil`, `genap`, `antara` |
| `category` | `string('category', 30)` | Tidak | - | Nilai valid: `krs`, `kuliah`, `ujian`, `libur`, `wisuda` |
| `start_date` | `date('start_date')` | Tidak | - | Tanggal mulai kegiatan |
| `end_date` | `date('end_date')` | Ya | `null` | Tanggal selesai (opsional) |
| `location` | `string('location', 150)` | Ya | `null` | Lokasi atau unit pelaksana |
| `is_highlight` | `boolean('is_highlight')` | Tidak | `false` | Penanda agenda prioritas (border kiri emas `#D4A017`) |
| `is_published` | `boolean('is_published')` | Tidak | `true` | Kontrol visibilitas publik |
| `created_at` | `timestamps()` | Ya | `null` | Waktu dibuat |
| `updated_at` | `timestamps()` | Ya | `null` | Waktu diperbarui |

**Indeks & Constraint:**
- `unique('slug')`
- `index('academic_year', 'idx_academic_events_year')`
- `index('semester', 'idx_academic_events_semester')`
- `index('category', 'idx_academic_events_category')`
- `index('start_date', 'idx_academic_events_start_date')`
- `index('is_published', 'idx_academic_events_is_published')`
- `index(['is_published', 'academic_year', 'semester'], 'idx_academic_events_pub_year_sem')`
- `index(['category', 'start_date'], 'idx_academic_events_cat_start')`

**Konstanta pada Model `App\Models\AcademicEvent`:**
- `SEMESTERS`: `ganjil` (`Ganjil`), `genap` (`Genap`), `antara` (`Antara`)
- `CATEGORIES`: `krs` (`KRS`), `kuliah` (`Kuliah`), `ujian` (`Ujian`), `libur` (`Libur`), `wisuda` (`Wisuda`)
- `CATEGORY_BADGE_CLASSES`: mapping string class Tailwind utuh (tanpa penggabungan string dinamis).

---

## 10. Rancangan Rute Utama (`portal-laravel/routes/web.php`)

| Method | URI | Nama Rute | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Halaman utama Portal Universitas Negeri Nusantara beserta modul Kalender Akademik |
| `GET` | `/kalender-akademik` | `academic-calendar.index` | Filter Kalender Akademik (`?semester=2026/2027-ganjil&category=krs&q=...`) |
| `GET` | `/kalender-akademik/{academicEvent:slug}` | `academic-calendar.show` | Fallback detail agenda ramah URL |

---

## 11. Strategi Environment & Deployment

### 11.1 Lokal (MySQL)
- Gabungkan file dari `portal-laravel/` ke proyek Laravel 13 lengkap.
- Daftarkan `AcademicEventSeeder` di `DatabaseSeeder.php`.
- Jalankan `php artisan migrate:fresh --seed`, `npm run dev`, dan `php artisan serve`.

### 11.2 Produksi (Supabase PostgreSQL + Vercel)
1. Siapkan project Supabase dan ambil kredensial PostgreSQL.
2. Atur environment variables di Vercel (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql`, `DB_SSLMODE=require`, `LOG_CHANNEL=stderr`, cache path `/tmp`, `SESSION_DRIVER=cookie`).
3. Jika memakai **Transaction Pooler (port 6543)**, aktifkan `PDO::ATTR_EMULATE_PREPARES => true` pada konfigurasi koneksi `pgsql`.
4. Jalankan migrasi & seeder ke Supabase via koneksi direct/session pooler.
5. Konfigurasi `api/index.php` dan `vercel.json` (runtime PHP 8.3+), lalu deploy via GitHub ke Vercel.

---

## 12. Kriteria Penerimaan (Acceptance Criteria)

- [ ] Seluruh 9 bagian portal tampil berurutan dan responsif di desktop (`1366px`) serta mobile (`360px`) tanpa *horizontal overflow*.
- [ ] Palet warna sesuai sistem desain: `#0F2A4A` (Biru Tua Akademik), `#D4A017` (Emas Hangat), `#F8FAFC`/`#FFFFFF` (Latar Terang).
- [ ] Filter **semester** (`2026/2027 Ganjil`, `2026/2027 Genap`, `Semua Semester`) menampilkan data `academic_events` yang akurat.
- [ ] Filter **kategori** (`Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`) dan **pencarian kata kunci** bekerja bersama serta tercermin pada query string URL.
- [ ] Pencarian kata kunci bersifat case-insensitive dan kompatibel di MySQL maupun PostgreSQL.
- [ ] **Empty state** tampil dengan tombol **Reset Filter** saat tidak ada hasil yang cocok.
- [ ] Modal detail agenda dan menu mobile mendukung tombol `Escape` serta aksesibilitas dasar WCAG 2.1 AA.
- [ ] Tidak ada API key, kredensial, `.env`, atau `*.key` yang ter-commit ke repositori Git.
