<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AcademicEvent;
use Illuminate\Database\Seeder;

class AcademicEventSeeder extends Seeder
{
    /**
     * Seed data contoh Kalender Akademik secara idempotent menggunakan firstOrCreate.
     */
    public function run(): void
    {
        $events = [
            // Semester Ganjil 2026/2027
            [
                'slug' => '2026-2027-ganjil-pengisian-krs',
                'title' => 'Pengisian & Persetujuan Kartu Rencana Studi (KRS)',
                'description' => 'Mahasiswa aktif mengisi rencana mata kuliah semester ganjil dan melakukan konsultasi daring dengan Dosen Pembimbing Akademik (PA) melalui sistem SIAKAD.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_KRS,
                'start_date' => '2026-08-10',
                'end_date' => '2026-08-21',
                'location' => 'Portal SIAKAD Daring & Ruang Dosen PA',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-ganjil-perkuliahan-aktif',
                'title' => 'Masa Perkuliahan Aktif Semester Ganjil',
                'description' => 'Pelaksanaan perkuliahan tatap muka, praktikum laboratorium, dan pembelajaran terstruktur selama 16 minggu efektif di seluruh fakultas.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_KULIAH,
                'start_date' => '2026-08-31',
                'end_date' => '2026-12-18',
                'location' => 'Seluruh Gedung Kuliah Fakultas',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-ganjil-uts',
                'title' => 'Ujian Tengah Semester (UTS) Ganjil',
                'description' => 'Evaluasi capaian pembelajaran paruh semester secara tertulis maupun berbasis proyek sesuai jadwal masing-masing program studi.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_UJIAN,
                'start_date' => '2026-10-19',
                'end_date' => '2026-10-30',
                'location' => 'Ruang Ujian Fakultas & Laboratorium Komputer',
                'is_highlight' => false,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-ganjil-wisuda-periode-1',
                'title' => 'Upacara Wisuda Periode I Tahun Akademik 2026/2027',
                'description' => 'Sidang senat terbuka pengukuhan lulusan program Diploma (D3), Sarjana (S1), dan Pascasarjana (S2) Universitas Negeri Nusantara.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_WISUDA,
                'start_date' => '2026-11-28',
                'end_date' => '2026-11-28',
                'location' => 'Auditorium Utama Graha Nusantara',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-ganjil-uas',
                'title' => 'Ujian Akhir Semester (UAS) Ganjil',
                'description' => 'Penilaian akhir semester untuk seluruh mata kuliah teori dan praktik dengan syarat kehadiran perkuliahan minimal 75%.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_UJIAN,
                'start_date' => '2026-12-21',
                'end_date' => '2026-12-31',
                'location' => 'Gedung Ujian Terpadu',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-ganjil-libur-akhir-semester',
                'title' => 'Libur Akhir Semester Ganjil',
                'description' => 'Jeda perkuliahan antar-semester sembari menunggu proses yudisium nilai dan penerbitan Kartu Hasil Studi (KHS) resmi.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GANJIL,
                'category' => AcademicEvent::CATEGORY_LIBUR,
                'start_date' => '2027-01-02',
                'end_date' => '2027-01-16',
                'location' => 'Seluruh Lingkungan Kampus',
                'is_highlight' => false,
                'is_published' => true,
            ],

            // Semester Genap 2026/2027
            [
                'slug' => '2026-2027-genap-pengisian-krs',
                'title' => 'Registrasi Ulang & Pengisian KRS Semester Genap',
                'description' => 'Periode pembayaran UKT, daftar ulang mahasiswa lama, dan penyusunan Kartu Rencana Studi semester genap melalui portal SIAKAD.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_KRS,
                'start_date' => '2027-01-25',
                'end_date' => '2027-02-05',
                'location' => 'Portal SIAKAD Daring',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-genap-perkuliahan-aktif',
                'title' => 'Masa Perkuliahan Aktif Semester Genap',
                'description' => 'Kegiatan perkuliahan reguler, praktikum, seminar tugas akhir, serta pembekalan Kuliah Kerja Nyata (KKN) selama 16 minggu efektif.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_KULIAH,
                'start_date' => '2027-02-15',
                'end_date' => '2027-06-04',
                'location' => 'Seluruh Gedung Kuliah Fakultas',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-genap-libur-idulfitri',
                'title' => 'Cuti & Libur Bersama Hari Raya Idulfitri',
                'description' => 'Penyesuaian jadwal perkuliahan dan layanan administrasi kampus selama libur nasional serta cuti bersama Idulfitri.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_LIBUR,
                'start_date' => '2027-03-08',
                'end_date' => '2027-03-14',
                'location' => 'Seluruh Lingkungan Kampus',
                'is_highlight' => false,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-genap-uts',
                'title' => 'Ujian Tengah Semester (UTS) Genap',
                'description' => 'Pelaksanaan evaluasi tengah semester genap sesuai kalender dan tata tertib ujian masing-masing fakultas.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_UJIAN,
                'start_date' => '2027-04-05',
                'end_date' => '2027-04-16',
                'location' => 'Ruang Ujian Fakultas',
                'is_highlight' => false,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-genap-uas',
                'title' => 'Ujian Akhir Semester (UAS) Genap',
                'description' => 'Evaluasi akhir semester genap bagi seluruh mahasiswa program diploma, sarjana, dan pascasarjana.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_UJIAN,
                'start_date' => '2027-06-14',
                'end_date' => '2027-06-25',
                'location' => 'Gedung Ujian Terpadu',
                'is_highlight' => true,
                'is_published' => true,
            ],
            [
                'slug' => '2026-2027-genap-wisuda-periode-2',
                'title' => 'Upacara Wisuda Periode II Tahun Akademik 2026/2027',
                'description' => 'Pelantikan lulusan semester genap beserta pemberian penghargaan lulusan terbaik tingkat universitas dan fakultas.',
                'academic_year' => '2026/2027',
                'semester' => AcademicEvent::SEMESTER_GENAP,
                'category' => AcademicEvent::CATEGORY_WISUDA,
                'start_date' => '2027-07-24',
                'end_date' => '2027-07-24',
                'location' => 'Auditorium Utama Graha Nusantara',
                'is_highlight' => true,
                'is_published' => true,
            ],
        ];

        foreach ($events as $event) {
            AcademicEvent::firstOrCreate(
                ['slug' => $event['slug']],
                $event
            );
        }
    }
}
