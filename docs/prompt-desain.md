# Prompt Desain UI — MCP Stitch

Gunakan prompt di bawah ini pada **MCP Stitch** untuk menghasilkan rancangan antarmuka **Portal Universitas Negeri — Modul Kalender Akademik**. Simpan hasil ekspor desain ke folder `design/`.

> **Catatan:** Sesuaikan placeholder `[Nama Universitas Negeri]` dan logo/lambang apabila sudah memiliki identitas kampus resmi.

---

## Prompt Utama (Desktop 1440px)

```text
Desain antarmuka web modern, formal, tepercaya, dan ramah pengguna (berorientasi prinsip Interaksi Manusia dan Komputer / IMK) untuk "Portal Universitas Negeri" dengan fokus utama pada halaman "Kalender Akademik" dalam Bahasa Indonesia.

Identitas Visual:
- Gaya: Clean academic portal, editorial, lapang (generous whitespace), rapi, tidak terlalu ramai.
- Warna utama: Biru Tua Akademik (#0F2A4A) untuk header/elemen otoritatif, Aksen Emas/Amber Hangat (#D99B26) secukupnya untuk highlight semester aktif & penanda penting, Latar Netral Terang (#F8FAFC), Kartu Putih (#FFFFFF) dengan border halus (#E2E8F0), Teks utama (#0F172A), Teks sekunder (#475569).
- Pastikan seluruh teks memenuhi kontras minimal WCAG 2.1 AA (4.5:1).
- Tipografi: Sans-serif modern yang sangat mudah dibaca (mis. Plus Jakarta Sans atau Inter) dengan angka tabular untuk tanggal.
- Radius sudut konsisten (8px–12px), bayangan sangat halus (subtle elevation).

Struktur Halaman Kalender Akademik (Desktop):
1. Top Navbar Institusi:
   - Kiri: Placeholder lambang + teks "Portal Universitas Negeri" dan subjudul kecil "Layanan Informasi Akademik".
   - Kanan: Navigasi ringkas (Beranda, Kalender Akademik [aktif dengan garis bawah aksen], Pengumuman, Kontak).
2. Hero / Header Modul:
   - Breadcrumb: Beranda / Kalender Akademik.
   - Judul utama: "Kalender Akademik".
   - Deskripsi singkat 1 kalimat.
   - Badge penanda semester aktif (contoh: "Semester Ganjil 2026/2027 • Berjalan").
   - Tombol sekunder "Cetak Jadwal" di sisi kanan.
3. Ringkasan Cepat (3 Kartu Statistik/Info Horizontal):
   - Kartu 1: Total Agenda Semester Terpilih (angka besar + konteks).
   - Kartu 2: Sedang Berlangsung (nama kegiatan aktif + rentang tanggal).
   - Kartu 3: Agenda Terdekat Berikutnya (judul + hitung mundur hari).
4. Panel Filter & Pencarian (Sticky atau menonjol di atas daftar):
   - Input pencarian kata kunci dengan ikon kaca pembesar ("Cari kegiatan, mis. KRS, UTS, Wisuda...").
   - Dropdown Tahun Akademik (contoh: 2026/2027, 2025/2026).
   - Kontrol Filter Semester berbentuk segmented button / tabs yang sangat jelas: "Semua", "Ganjil", "Genap", "Antara".
   - Filter Kategori berbentuk chips dengan ikon/label teks (bukan warna saja): Semua, Registrasi, Perkuliahan, Ujian, Libur, Wisuda, Lainnya.
   - Indikator jumlah hasil ("Menampilkan 12 kegiatan") dan tombol teks "Reset Filter".
5. Konten Utama — Timeline / Daftar Kalender Akademik:
   - Dikelompokkan per bulan (contoh: "Agustus 2026", "September 2026").
   - Setiap item/baris kegiatan (academic_events) menampilkan:
     - Blok tanggal ringkas di kiri (tanggal mulai–selesai + durasi hari, mis. "10–14 Agu • 5 hari").
     - Judul kegiatan yang tegas, cuplikan deskripsi 1 baris, dan metadata lokasi/unit (opsional).
     - Badge Kategori (warna lembut + ikon + teks jelas).
     - Badge Semester ("Ganjil").
     - Indikator Status Waktu ("Berlangsung", "Akan Datang", atau "Selesai").
     - Tombol/ikon "Detail" yang membuka modal/drawer detail kegiatan.
6. Footer Institusi:
   - Identitas Universitas Negeri, alamat placeholder, tautan akademik penting, dan catatan hak cipta.
```

---

## Prompt Variasi: Modal Detail Kegiatan & Empty State

```text
Buatkan 2 variasi state tambahan untuk halaman "Kalender Akademik" Portal Universitas Negeri dengan gaya visual yang identik:
1. Modal Detail Agenda (overlay halus): menampilkan judul kegiatan, badge kategori + semester + status waktu, rentang tanggal lengkap, durasi, lokasi/unit pelaksana, deskripsi lengkap, tombol "Tutup" yang jelas, dan penekanan fokus keyboard yang rapi.
2. Empty State: ditampilkan saat kombinasi filter dan pencarian tidak menemukan kegiatan; berisi ilustrasi kalender minimalis, pesan "Tidak ada agenda akademik yang cocok", saran mencoba kata kunci atau semester lain, dan tombol utama "Reset Filter".
```

---

## Prompt Variasi: Tampilan Mobile (390px)

```text
Adaptasikan halaman "Kalender Akademik" Portal Universitas Negeri ke ukuran layar mobile (390px) dengan gaya visual yang identik:
- Header ringkas dengan tombol menu hamburger.
- Header judul dan badge semester aktif tersusun vertikal.
- Kartu ringkasan dapat digulir horizontal (horizontal snap) atau tersusun rapi 1 kolom.
- Input pencarian penuh selebar layar, ditambah tombol "Filter" yang membuka bottom sheet / drawer untuk memilih Tahun Akademik, Semester (Ganjil/Genap/Antara), dan Kategori.
- Tampilkan chip filter aktif di bawah search bar agar status filter selalu terlihat.
- Daftar agenda dalam kartu vertikal yang mudah disentuh (touch target minimal 44x44px), tanpa tabel yang memaksa scroll horizontal.
```

---

## Checklist Evaluasi Desain (IMK)

Setelah hasil ekspor masuk ke `design/`, periksa hal berikut sebelum implementasi ke Blade + Tailwind:
- [ ] Kontras warna teks dan badge memenuhi WCAG 2.1 AA (≥4.5:1).
- [ ] Filter semester menonjol, mudah ditemukan dalam 2 detik pertama.
- [ ] Kategori dan status tidak hanya dibedakan oleh warna (ada teks/ikon).
- [ ] Touch target di mobile minimal 44×44px.
- [ ] Semua komponen realistis untuk diimplementasikan menggunakan Blade + Tailwind CSS + Alpine.js.
