# Portal Universitas Negeri Nusantara (UAS IMK)

Proyek Ujian Akhir Semester (UAS) mata kuliah **Interaksi Manusia dan Komputer (IMK)** berupa perancangan dan implementasi antarmuka **Portal Universitas Negeri Nusantara** dengan modul utama **Kalender Akademik (`academic_events`)**.

## Identitas Mahasiswa
* **Nama:** Afid Maulana Triando
* **NIM:** C030325003
* **Institusi:** Politeknik Negeri Banjarmasin

## Teknologi & Sistem Desain
* **Backend / Scaffold:** Laravel 13 (Model, Controller, Migration, Seeder, Blade, Route)
* **Styling & Interaktivitas:** Tailwind CSS & Alpine.js
* **Palet Warna:** Biru Tua Akademik (`#0F2A4A`), Emas Hangat (`#D4A017`), Latar Terang (`#F8FAFC` / `#FFFFFF`)
* **Responsivitas:** Desktop (`1366px`) & Mobile (`360px`)

## Fitur Utama
* **Kalender Akademik (`academic_events`):**
  * Filter berdasarkan **semester**
  * Filter berdasarkan **kategori** (`Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`)
  * Pencarian agenda secara *real-time* (Alpine.js)
  * *Empty state* ketika tidak ada agenda yang cocok dengan filter
* **Dokumentasi Desain & Sistem:** Spesifikasi di `design/DESIGN.md`, `design/tailwind.config.js`, `docs/PRD.md`, dan `docs/prompt-desain.md`.

## Struktur Repositori
```text
UAS_IMK/
├── design/
│   ├── DESIGN.md
│   ├── tailwind.config.js
│   └── screens/
│       ├── portal-desktop/PortalUniversitasDesktop.html
│       └── portal-mobile/PortalUniversitasMobile.html
├── docs/
│   ├── PRD.md
│   └── prompt-desain.md
├── portal-laravel/
│   ├── app/
│   │   ├── Http/Controllers/PortalController.php
│   │   └── Models/AcademicEvent.php
│   ├── database/
│   │   ├── migrations/2026_12_29_000001_create_academic_events_table.php
│   │   └── seeders/AcademicEventSeeder.php
│   ├── resources/views/portal/index.blade.php
│   └── routes/web.php
├── AGENTS.md
└── .gitignore
```
