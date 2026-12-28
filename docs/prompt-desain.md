# Prompt Desain Google Stitch

**Project 1:** Portal Institusi Universitas Negeri Nusantara  
**Modul Khusus:** Kalender Akademik dengan Filter Semester (`academic_events`)  
**Proyek Stitch:** https://stitch.google.com/projects/14712133591625532714

> Hasil ekspor desain tersimpan di folder `design/` (`DESIGN.md`, `tailwind.config.js`, `screens/portal-desktop/PortalUniversitasDesktop.html`, dan `screens/portal-mobile/PortalUniversitasMobile.html`).

---

## Identitas Visual & Palet Warna

| Peran | Warna | Keterangan |
| :--- | :--- | :--- |
| **Utama (Primary)** | `#0F2A4A` | Biru tua akademik — navbar, hero, kartu visi, footer |
| **Aksen (Gold Accent)** | `#D4A017` | Emas hangat — tombol CTA, tombol **Portal Admin**, highlight agenda |
| **Latar (Surface)** | `#F8FAFC` / `#FFFFFF` | Latar putih / abu-abu sangat muda untuk keterbacaan optimal |
| **Teks Utama** | `#1A1C1E` | Teks gelap berkontras tinggi (WCAG 2.1 AA) |
| **Viewport** | Desktop `1366px` & Mobile `360px` | Tanpa *horizontal overflow* di lebar mobile `360px` |

---

## Prompt Awal (Generasi Pertama)

```text
Buatkan desain antarmuka web modern, bersih, dan responsif untuk Portal Resmi Universitas Negeri (desktop 1366px dan mobile 360px). Gunakan gaya profesional akademik dengan palet warna utama biru tua (#0F2A4A), aksen emas hangat (#D4A017), latar putih/abu-abu sangat muda (#F8FAFC), dan teks gelap berkontras tinggi.

Halaman publik harus memuat bagian berikut secara berurutan:
1. Navbar responsif dengan logo universitas, tautan navigasi (Beranda, Profil, Program Studi, Berita, Kalender Akademik, Fasilitas), dan tombol "Portal Admin".
2. Hero Section: Banner kampus dengan judul utama "Mencetak Generasi Unggul & Berdaya Saing", subjudul singkat, dan dua tombol CTA ("Lihat Kalender Akademik" dan "Jelajahi Program Studi").
3. Sambutan Pimpinan: Foto rektor di kiri, kutipan sambutan singkat dan nama/jabatan di kanan.
4. Berita & Pengumuman: Grid 3 kolom kartu berita (gambar, tanggal, judul, ringkasan) di samping atau di bawah daftar pengumuman penting dengan badge tanggal.
5. Visi & Misi: Dua kartu sejajar yang bersih untuk Visi dan Misi universitas.
6. Program Studi: Grid kartu fakultas/program studi unggulan (jenjang D3/S1/S2, nama prodi, ringkasan singkat).
7. Fasilitas: Grid foto dengan keterangan fasilitas kampus (Perpustakaan, Laboratorium, Auditorium, Area Olahraga).
8. Modul Khusus — Kalender Akademik (academic_events):
   - Dilengkapi bar filter dropdown "Pilih Semester" (contoh: 2026/2027 Ganjil, 2026/2027 Genap) dan tab filter kategori (Semua, KRS, Kuliah, Ujian, Libur, Wisuda).
   - Daftar agenda akademik dalam tampilan kartu/timeline yang rapi, menampilkan rentang tanggal, judul kegiatan, badge kategori berwarna, lokasi, dan deskripsi singkat.
9. Footer: Alamat kampus, kontak, tautan cepat, ikon media sosial, dan hak cipta.

Pastikan tata letak tidak memiliki horizontal overflow pada lebar mobile 360px dan semua teks mudah dibaca.
```

---

## Checklist Evaluasi Desain (IMK)

- [x] Palet warna sesuai spesifikasi (`#0F2A4A`, `#D4A017`, `#F8FAFC`, `#FFFFFF`).
- [x] 9 bagian portal hadir berurutan pada desktop (`1366px`) dan mobile (`360px`-safe).
- [x] Filter semester (`Pilih Semester`) dan tab kategori (`Semua`, `KRS`, `Kuliah`, `Ujian`, `Libur`, `Wisuda`) jelas dan disertai label teks.
- [x] Tersedia *empty state* ketika kombinasi filter tidak menghasilkan agenda.
- [x] Kontras teks, navigasi keyboard, dan komponen realistis untuk Blade + Tailwind CSS + Alpine.js.
