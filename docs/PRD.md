# PRD — Portal Universitas Negeri (Modul Kalender Akademik)

| Informasi | Detail |
| :--- | :--- |
| **Proyek** | UAS IMK Project 1 |
| **Produk** | Portal Universitas Negeri — Modul Kalender Akademik |
| **Versi Dokumen** | 1.0 (Draft Awal) |
| **Status** | Perencanaan & Persiapan Desain |
| **Stack Utama** | Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel |

---

## 1. Latar Belakang & Tujuan

Mahasiswa, dosen, dan tenaga kependidikan membutuhkan satu portal resmi universitas yang mudah dipindai untuk mengetahui jadwal akademik penting—seperti KRS, perkuliahan, UTS, UAS, libur nasional, dan wisuda—tanpa harus membuka banyak file PDF statis.

**Tujuan Proyek (berorientasi IMK):**
1. Menyediakan **Portal Universitas Negeri** dengan navigasi jelas, hierarki visual kuat, dan identitas institusi yang tepercaya.
2. Menghadirkan modul **Kalender Akademik** interaktif berbasis tabel `academic_events` dengan **filter semester** sebagai alur utama.
3. Menerapkan prinsip usability & aksesibilitas (**WCAG 2.1 AA**) sehingga nyaman dipakai di perangkat mobile maupun desktop.
4. Menjamin kesiapan arsitektur untuk pengembangan lokal (**MySQL**) hingga produksi serverless (**PostgreSQL Supabase + Vercel**).

---

## 2. Target Pengguna

| Persona | Kebutuhan Utama |
| :--- | :--- |
| **Mahasiswa** | Cepat mengecek jadwal KRS, UTS/UAS, batas pembayaran UKT, dan libur semester melalui HP. |
| **Dosen & Staf Akademik** | Melihat rentang minggu perkuliahan, periode input nilai, dan tenggat yudisium/wisuda. |
| **Calon Mahasiswa / Publik** | Mengakses gambaran umum jadwal akademik tahun ajaran berjalan tanpa harus login. |

---

## 3. Ruang Lingkup (Scope)

### 3.1 Termasuk dalam MVP (In-Scope)
- Halaman beranda/ringkasan Portal Universitas Negeri yang mengarahkan langsung ke Kalender Akademik (atau menjadikan Kalender Akademik sebagai halaman utama portal).
- Daftar agenda akademik dari tabel `academic_events`.
- **Filter semester** (`ganjil`, `genap`, `antara` / semua) dan **tahun akademik** (mis. `2025/2026`, `2026/2027`).
- Filter tambahan berdasarkan **kategori** kegiatan (`registrasi`, `perkuliahan`, `ujian`, `libur`, `wisuda`, `akademik_lainnya`).
- Pencarian kata kunci pada judul/deskripsi agenda (case-insensitive, portabel MySQL & PostgreSQL).
- Penanda status waktu kegiatan relatif terhadap hari ini (**Akan Datang**, **Sedang Berlangsung**, **Selesai**).
- Tampilan detail agenda (modal/drawer Alpine.js atau halaman detail).
- Tombol **Reset Filter**, URL query string yang dapat dibagikan, dan **Empty State** informatif.
- Mode ramah cetak (`print:` styling Tailwind) agar jadwal semester dapat dicetak atau disimpan sebagai PDF dari browser.
- Seeder data realistis untuk minimal 2 semester agar filter langsung dapat didemonstrasikan.

### 3.2 Di Luar MVP (Out-of-Scope / Pengembangan Lanjutan)
- Sistem autentikasi SSO kampus & manajemen role penuh.
- Panel admin CRUD `academic_events` dengan autentikasi (dapat ditambahkan pada iterasi berikutnya jika dibutuhkan).
- Notifikasi email/WhatsApp/push reminder.
- Sinkronisasi dua arah dengan Google Calendar (opsional: ekspor `.ics` bisa ditambahkan di tahap lanjutan).

---

## 4. User Stories

1. **Sebagai mahasiswa**, saya ingin memilih semester (Ganjil/Genap/Antara) dan tahun akademik agar saya hanya melihat agenda yang relevan dengan semester berjalan.
2. **Sebagai mahasiswa**, saya ingin memfilter berdasarkan kategori (mis. "Ujian" atau "Registrasi") agar dapat menemukan tenggat penting dengan cepat.
3. **Sebagai pengguna**, saya ingin mencari agenda dengan kata kunci (mis. "KRS" atau "UAS") agar tidak perlu menggulir seluruh daftar.
4. **Sebagai pengguna mobile**, saya ingin melihat jadwal akademik dalam tampilan ringkas yang mudah dibaca tanpa harus zoom atau geser horizontal.
5. **Sebagai dosen**, saya ingin membagikan tautan URL hasil filter semester tertentu kepada mahasiswa di grup kelas.
6. **Sebagai pengguna**, saya ingin melihat pesan yang jelas dan tombol reset ketika kombinasi filter tidak menghasilkan data.

---

## 5. Kebutuhan Fungsional

| ID | Fitur | Deskripsi | Prioritas |
| :--- | :--- | :--- | :--- |
| **FR-01** | Shell Portal Universitas | Header institusi, navigasi utama, identitas semester aktif, breadcrumb, dan footer informasi kampus. | Wajib |
| **FR-02** | Ringkasan Agenda | Kartu ringkasan jumlah agenda pada semester terpilih, agenda aktif/berlangsung saat ini, dan agenda terdekat berikutnya. | Wajib |
| **FR-03** | Filter Semester & Tahun Akademik | Kontrol filter semester (`semua`, `ganjil`, `genap`, `antara`) dan tahun akademik (mis. `2026/2027`) yang sinkron dengan query string URL. | Wajib |
| **FR-04** | Filter Kategori | Pilihan kategori kegiatan akademik berbasis badge/chip atau dropdown dengan penanda warna & label teks (bukan warna saja). | Wajib |
| **FR-05** | Pencarian Kata Kunci | Input pencarian judul/deskripsi agenda dengan validasi panjang karakter & pencarian case-insensitive lintas DBMS. | Wajib |
| **FR-06** | Tampilan Daftar / Timeline | Pengelompokan agenda per bulan secara kronologis (`start_date ASC`) menampilkan rentang tanggal, durasi hari, judul, kategori, semester, dan status waktu. | Wajib |
| **FR-07** | Detail Agenda | Panel/modal detail (Alpine.js) yang menampilkan deskripsi lengkap, tanggal mulai–selesai, lokasi/unit terkait (jika ada), dan keterangan tambahan. | Wajib |
| **FR-08** | Reset & Empty State | Tombol reset filter satu klik dan tampilan kosong yang menjelaskan tidak ada agenda sesuai filter aktif. | Wajib |
| **FR-09** | Ramah Cetak | Gaya cetak (`@media print` / Tailwind `print:`) yang menyembunyikan navigasi dan menampilkan tabel jadwal semester dengan rapi. | Direkomendasikan |
| **FR-10** | Ekspor `.ics` (Opsional) | Unduh satu agenda atau agenda semester terpilih ke format kalender `.ics`. | Opsional |

---

## 6. Kebutuhan Non-Fungsional

- **Performa:** Query daftar agenda wajib menggunakan indeks yang tepat; tidak ada masalah N+1; aset CSS/JS dikompilasi dan di-minify melalui Vite.
- **Responsivitas:** Tampilan optimal pada breakpoint mobile (`360px–639px`), tablet (`640px–1023px`), dan desktop (`≥1024px`).
- **Aksesibilitas (IMK):** Memenuhi prinsip WCAG 2.1 AA — kontras warna ≥4.5:1, navigasi keyboard lengkap (`Tab`, `Enter`, `Escape`), label form eksplisit, `aria-live="polite"` untuk perubahan hasil filter, dan tidak hanya mengandalkan warna untuk menyampaikan kategori/status.
- **Keamanan:** Validasi whitelist untuk parameter filter semester/kategori, query terparameterisasi Eloquent, Blade auto-escaping `{{ }}`, `APP_DEBUG=false` di produksi, rahasia hanya melalui environment variable.
- **Portabilitas Database:** Migrasi, query, dan seeder berjalan identik di **MySQL lokal** dan **PostgreSQL Supabase**.
- **Kesiapan Serverless:** Kompatibel dengan filesystem read-only **Vercel** (cache ke `/tmp`, log ke `stderr`, session/cache non-file).

---

## 7. Arsitektur & Spesifikasi Teknis

| Lapisan | Teknologi | Catatan |
| :--- | :--- | :--- |
| **Framework** | Laravel 13 | Membutuhkan PHP 8.3+ |
| **Template Engine** | Blade | Komponen modular di `resources/views/components/` |
| **CSS Framework** | Tailwind CSS | Build melalui Vite ke `public/build` |
| **Interaktivitas** | Alpine.js | Modal detail, drawer filter mobile, reset/UX filter |
| **Database Lokal** | MySQL 8.x | `DB_CONNECTION=mysql` |
| **Database Produksi** | PostgreSQL (Supabase) | `DB_CONNECTION=pgsql`, `DB_SSLMODE=require` |
| **Hosting** | Vercel Serverless | Entrypoint `api/index.php` + `vercel.json`, runtime PHP 8.3+ |

---

## 8. Rancangan Skema Database: `academic_events`

Skema dirancang **portabel** antara MySQL dan PostgreSQL (menggunakan tipe `string` + validasi PHP Backed Enum, bukan `ENUM` native DBMS).

| Kolom | Tipe Migrasi Laravel | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `id()` | Tidak | Auto | Primary key |
| `title` | `string('title', 180)` | Tidak | - | Judul kegiatan akademik |
| `slug` | `string('slug', 200)` | Tidak | - | Identifier unik ramah URL |
| `description` | `text('description')` | Ya | `null` | Deskripsi lengkap / catatan pelaksanaan |
| `academic_year` | `string('academic_year', 9)` | Tidak | - | Format `YYYY/YYYY`, contoh `2026/2027` |
| `semester` | `string('semester', 20)` | Tidak | - | Nilai valid: `ganjil`, `genap`, `antara` |
| `category` | `string('category', 30)` | Tidak | - | Nilai valid: `registrasi`, `perkuliahan`, `ujian`, `libur`, `wisuda`, `lainnya` |
| `start_date` | `date('start_date')` | Tidak | - | Tanggal mulai kegiatan |
| `end_date` | `date('end_date')` | Ya | `null` | Tanggal selesai (jika lebih dari 1 hari; null berarti 1 hari) |
| `location` | `string('location', 150)` | Ya | `null` | Lokasi atau unit pelaksana (opsional, mis. "Daring / SIAKAD", "Auditorium") |
| `is_highlight` | `boolean('is_highlight')` | Tidak | `false` | Penanda agenda penting/prioritas |
| `is_published` | `boolean('is_published')` | Tidak | `true` | Kontrol visibilitas ke publik |
| `created_at` | `timestamps()` | Ya | `null` | Waktu dibuat |
| `updated_at` | `timestamps()` | Ya | `null` | Waktu diperbarui |

**Indeks & Constraint:**
- `unique('slug')`
- `index(['is_published', 'academic_year', 'semester'], 'idx_events_pub_year_sem')`
- `index(['category', 'start_date'], 'idx_events_cat_start')`
- `index('start_date')`

**PHP Backed Enum (rencana):**
- `App\Enums\Semester`: `Ganjil = 'ganjil'`, `Genap = 'genap'`, `Antara = 'antara'`
- `App\Enums\EventCategory`: `Registrasi`, `Perkuliahan`, `Ujian`, `Libur`, `Wisuda`, `Lainnya` (masing-masing menyediakan method `label()` dan `badgeClasses()` dengan string class Tailwind utuh).

---

## 9. Rancangan Rute Utama

| Method | URI | Nama Rute | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Beranda ringkas Portal Universitas Negeri (atau redirect/tampilan langsung ringkasan Kalender Akademik) |
| `GET` | `/kalender-akademik` | `academic-calendar.index` | Halaman utama Kalender Akademik dengan filter query string (`academic_year`, `semester`, `category`, `q`) |
| `GET` | `/kalender-akademik/{academicEvent:slug}` | `academic-calendar.show` | Halaman detail agenda (fallback non-JS / tautan langsung yang dapat dibagikan) |

---

## 10. Strategi Environment & Deployment

### 10.1 Lokal (MySQL)
- Jalankan MySQL lokal, atur `.env` (`DB_CONNECTION=mysql`).
- `php artisan migrate:fresh --seed`
- `npm run dev` dan `php artisan serve`

### 10.2 Produksi (Supabase PostgreSQL + Vercel)
1. Siapkan project Supabase dan ambil kredensial PostgreSQL (host, port, database, user, password).
2. Atur environment variables di dashboard Vercel (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`, `LOG_CHANNEL=stderr`, cache path `/tmp`, `SESSION_DRIVER=cookie`).
3. Jika memakai **Transaction Pooler (port 6543)**, aktifkan `PDO::ATTR_EMULATE_PREPARES => true` pada konfigurasi `pgsql`.
4. Jalankan migrasi & seeder ke Supabase (menggunakan koneksi direct/session pooler).
5. Konfigurasi `api/index.php` dan `vercel.json` dengan runtime PHP 8.3+, lalu deploy via GitHub ke Vercel.

---

## 11. Kriteria Penerimaan (Acceptance Criteria)

- [ ] Halaman Portal Universitas Negeri & Kalender Akademik dapat diakses dengan baik di desktop dan mobile tanpa overflow horizontal.
- [ ] Filter **semester** (`Semua`, `Ganjil`, `Genap`, `Antara`) dan **tahun akademik** menampilkan data `academic_events` yang akurat.
- [ ] Kombinasi filter semester + kategori + pencarian kata kunci bekerja bersamaan dan tercermin pada query string URL.
- [ ] Pencarian kata kunci bersifat case-insensitive dan aman dari error di MySQL maupun PostgreSQL.
- [ ] Agenda memiliki status waktu yang tepat (Akan Datang, Sedang Berlangsung, Selesai) dan dapat dibuka detailnya.
- [ ] Empty state tampil dengan tombol **Reset Filter** saat tidak ada hasil yang cocok.
- [ ] Kontras warna, fokus keyboard, label form, dan HTML semantik memenuhi standar aksesibilitas dasar WCAG 2.1 AA.
- [ ] Tidak ada file rahasia (`.env`, `*.key`) yang ter-commit ke repositori Git.
