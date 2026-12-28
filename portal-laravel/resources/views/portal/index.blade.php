<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Resmi Universitas Negeri Nusantara — Informasi akademik, program studi, fasilitas kampus, dan Kalender Akademik interaktif.">
    <title>Portal Resmi Universitas Negeri Nusantara — Kalender Akademik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&family=PT+Serif:wght@700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $activeSemesterOption = $semesterOptions->firstWhere('value', $selectedPeriod);
    $activeSemesterLabel = $activeSemesterOption['label'] ?? 'Semua Semester';
    $adminUrl = \Illuminate\Support\Facades\Route::has('admin.login') ? route('admin.login') : null;
    $initialDetail = $initialDetailEvent ?? null;
@endphp
<body
    class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#1A1C1E] antialiased overflow-x-hidden"
    style="font-family: 'PT Sans', ui-sans-serif, system-ui, sans-serif;"
    x-data="{
        mobileMenuOpen: false,
        adminModalOpen: false,
        detailModalOpen: @js($initialDetail !== null),
        activeEvent: @js($initialDetail),
        openDetail(eventData) {
            this.activeEvent = eventData;
            this.detailModalOpen = true;
        },
        closeDetail() {
            this.detailModalOpen = false;
        },
        closeAllModals() {
            this.mobileMenuOpen = false;
            this.adminModalOpen = false;
            this.detailModalOpen = false;
        }
    }"
    @keydown.escape.window="closeAllModals()"
>
    {{-- Skip link aksesibilitas keyboard (WCAG 2.1 AA) --}}
    <a
        href="#kalender-akademik"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-[#D4A017] focus:px-4 focus:py-2 focus:font-bold focus:text-[#1A1C1E] focus:shadow-lg"
    >
        Langsung ke Kalender Akademik
    </a>

    {{-- 1. Navbar Responsif --}}
    <header class="sticky top-0 z-40 border-b border-[#485F82] bg-[#0F2A4A] text-white print:hidden">
        <div class="mx-auto flex h-16 lg:h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a
                href="{{ route('home') }}"
                class="flex items-center gap-3 rounded-md min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#D4A017] text-[#1A1C1E]" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="truncate text-sm sm:text-base font-bold leading-tight" style="font-family: 'PT Serif', Georgia, serif;">
                        Universitas Negeri Nusantara
                    </span>
                    <span class="text-xs text-[#B0C8F0]">Portal Resmi Akademik</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm font-bold">
                <a href="#beranda" class="text-[#D4A017] transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Beranda</a>
                <a href="#sambutan" class="text-white transition hover:text-[#D4A017] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Profil</a>
                <a href="#program-studi" class="text-white transition hover:text-[#D4A017] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Program Studi</a>
                <a href="#berita" class="text-white transition hover:text-[#D4A017] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Berita</a>
                <a href="#kalender-akademik" aria-current="page" class="border-b-2 border-[#D4A017] pb-0.5 text-white transition hover:text-[#D4A017] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Kalender Akademik</a>
                <a href="#fasilitas" class="text-white transition hover:text-[#D4A017] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] rounded">Fasilitas</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @if ($adminUrl)
                    <a
                        href="{{ $adminUrl }}"
                        class="hidden sm:inline-flex items-center gap-2 rounded-lg bg-[#D4A017] px-4 py-2.5 text-sm font-bold text-[#1A1C1E] transition hover:bg-[#E8B838] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Portal Admin</span>
                    </a>
                @else
                    <button
                        type="button"
                        @click="adminModalOpen = true"
                        class="hidden sm:inline-flex items-center gap-2 rounded-lg bg-[#D4A017] px-4 py-2.5 text-sm font-bold text-[#1A1C1E] transition hover:bg-[#E8B838] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Portal Admin</span>
                    </button>
                @endif

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-navigation"
                    aria-label="Toggle menu navigasi"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-[#1E3F66] text-white transition hover:bg-[#D4A017] hover:text-[#1A1C1E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] lg:hidden"
                >
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-cloak x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu Drawer Mobile --}}
        <nav
            id="mobile-navigation"
            aria-label="Navigasi mobile"
            x-cloak
            x-show="mobileMenuOpen"
            x-transition
            class="border-t border-[#485F82] bg-[#0F2A4A] px-4 py-4 lg:hidden"
        >
            <div class="flex flex-col gap-1 text-sm font-bold">
                <a href="#beranda" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-[#D4A017] hover:bg-[#173961]">Beranda</a>
                <a href="#sambutan" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-white hover:bg-[#173961]">Profil</a>
                <a href="#program-studi" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-white hover:bg-[#173961]">Program Studi</a>
                <a href="#berita" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-white hover:bg-[#173961]">Berita</a>
                <a href="#kalender-akademik" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-white hover:bg-[#173961]">Kalender Akademik</a>
                <a href="#fasilitas" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 text-white hover:bg-[#173961]">Fasilitas</a>
                <div class="mt-2 border-t border-[#485F82] pt-3">
                    @if ($adminUrl)
                        <a
                            href="{{ $adminUrl }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#D4A017] px-4 py-3 text-sm font-bold text-[#1A1C1E]"
                        >
                            <span>Portal Admin</span>
                        </a>
                    @else
                        <button
                            type="button"
                            @click="mobileMenuOpen = false; adminModalOpen = true"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#D4A017] px-4 py-3 text-sm font-bold text-[#1A1C1E]"
                        >
                            <span>Portal Admin</span>
                        </button>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        {{-- 2. Hero Section --}}
        <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-[#0F2A4A] via-[#13345B] to-[#1D4878] text-white print:hidden">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
                <div class="max-w-2xl space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#D4E3FF] px-3.5 py-1.5 text-xs font-bold text-[#001C3A]">
                        <span>Terakreditasi Unggul • {{ $activeSemesterLabel }}</span>
                    </div>

                    <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[44px] lg:leading-[52px]" style="font-family: 'PT Serif', Georgia, serif;">
                        Mencetak Generasi Unggul &amp; Berdaya Saing
                    </h1>

                    <p class="max-w-prose text-base leading-relaxed text-[#D4E3FF]">
                        Pusat keunggulan pendidikan tinggi negeri yang memadukan riset inovatif, pengabdian masyarakat, dan tata kelola akademik transparan bagi seluruh civitas akademika.
                    </p>

                    <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap sm:items-center">
                        <a
                            href="#kalender-akademik"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-[#D4A017] px-6 py-3 text-sm font-bold text-[#1A1C1E] transition hover:bg-[#E8B838] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Lihat Kalender Akademik</span>
                        </a>
                        <a
                            href="#program-studi"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-[#B0C8F0] bg-[#0F2A4A]/60 px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0F2A4A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
                        >
                            <span>Jelajahi Program Studi</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Sambutan Pimpinan --}}
        <section id="sambutan" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16 print:hidden">
            <div class="grid grid-cols-1 items-center gap-8 rounded-2xl border border-[#CBD5E1] bg-white p-6 shadow-sm sm:p-8 md:grid-cols-12">
                <div class="md:col-span-4">
                    <div class="flex aspect-[3/4] max-h-80 w-full flex-col items-center justify-center rounded-xl border border-[#CBD5E1] bg-gradient-to-b from-[#EBF1FF] to-[#D4E3FF] text-[#0F2A4A]">
                        <svg class="h-20 w-20 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span class="mt-3 text-xs font-bold uppercase tracking-wider text-[#43474E]">Foto Resmi Rektor</span>
                    </div>
                </div>

                <div class="space-y-4 md:col-span-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#795900]">Sambutan Pimpinan Universitas</p>
                    <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">
                        Membangun Ekosistem Keilmuan yang Adaptif dan Berintegritas
                    </h2>
                    <blockquote class="max-w-prose text-base leading-relaxed text-[#1A1C1E]">
                        “Selamat datang di portal resmi Universitas Negeri Nusantara. Melalui transformasi digital layanan akademik, kami memastikan mahasiswa, dosen, dan masyarakat memperoleh akses informasi kurikulum, riset, serta kalender akademik secara akurat dan tepat waktu.”
                    </blockquote>
                    <div class="flex flex-col gap-3 border-t border-[#E2E8F0] pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-lg font-bold text-[#0F2A4A]">Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.</p>
                            <p class="text-sm text-[#43474E]">Rektor Universitas Negeri Nusantara</p>
                        </div>
                        <span class="h-1 w-16 rounded-full bg-[#D4A017]" aria-hidden="true"></span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Berita & Pengumuman --}}
        <section id="berita" class="border-y border-[#CBD5E1] bg-[#F1F5F9] py-12 lg:py-16 print:hidden">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">Berita &amp; Pengumuman</h2>
                        <p class="mt-1 text-sm text-[#43474E] sm:text-base">Informasi terkini seputar kegiatan kampus dan pengumuman resmi akademik.</p>
                    </div>
                </div>

                @php
                    $newsItems = [
                        [
                            'date' => '18 Desember 2026',
                            'title' => 'UNN Raih Hibah Riset Nasional Bidang Energi Terbarukan',
                            'summary' => 'Tim peneliti lintas fakultas memperoleh pendanaan riset strategis untuk pengembangan panel surya efisiensi tinggi.',
                        ],
                        [
                            'date' => '12 Desember 2026',
                            'title' => 'Simposium Internasional Pendidikan Tinggi Asia Tenggara',
                            'summary' => 'Sebanyak 24 universitas mitra menghadiri forum kolaborasi kurikulum Merdeka Belajar di kampus terpadu.',
                        ],
                        [
                            'date' => '05 Desember 2026',
                            'title' => 'Tim Robotika Mahasiswa Juara Umum Kontes Nasional',
                            'summary' => 'Inovasi robot penyelamat otonom karya mahasiswa Fakultas Teknik berhasil menyisihkan 40 perguruan tinggi.',
                        ],
                    ];

                    $announcements = [
                        ['date' => '22 Des 2026', 'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027', 'badge' => 'bg-[#FFEFD5] text-[#402D00]'],
                        ['date' => '15 Des 2026', 'title' => 'Pendaftaran Beasiswa Unggulan Semester Genap', 'badge' => 'bg-[#D4E3FF] text-[#001C3A]'],
                        ['date' => '08 Des 2026', 'title' => 'Tata Tertib Ujian Akhir Semester Ganjil', 'badge' => 'bg-[#E3EFFB] text-[#0A3256]'],
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3 lg:col-span-8">
                        @foreach ($newsItems as $news)
                            <article class="flex h-full flex-col overflow-hidden rounded-xl border border-[#CBD5E1] bg-white shadow-sm">
                                <div class="flex h-36 items-center justify-center bg-gradient-to-br from-[#0F2A4A] to-[#234C7C] text-[#D4A017]" aria-hidden="true">
                                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5" />
                                    </svg>
                                </div>
                                <div class="flex flex-1 flex-col gap-2 p-4">
                                    <span class="text-xs font-bold text-[#795900] tabular-nums">{{ $news['date'] }}</span>
                                    <h3 class="text-base font-bold text-[#0F2A4A]">{{ $news['title'] }}</h3>
                                    <p class="text-sm text-[#43474E]">{{ $news['summary'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <aside class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-sm lg:col-span-4">
                        <h3 class="border-b border-[#E2E8F0] pb-3 text-lg font-bold text-[#0F2A4A]">Pengumuman Penting</h3>
                        <ul class="mt-4 space-y-4">
                            @foreach ($announcements as $item)
                                <li class="space-y-1.5 border-b border-[#E2E8F0] pb-4 last:border-b-0 last:pb-0">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold tabular-nums {{ $item['badge'] }}">
                                        {{ $item['date'] }}
                                    </span>
                                    <a href="#kalender-akademik" class="block text-sm font-bold text-[#0F2A4A] transition hover:text-[#795900]">
                                        {{ $item['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                </div>
            </div>
        </section>

        {{-- 5. Visi & Misi --}}
        <section id="visi-misi" class="mx-auto max-w-7xl space-y-6 px-4 py-12 sm:px-6 lg:px-8 lg:py-16 print:hidden">
            <div>
                <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">Visi &amp; Misi Universitas</h2>
                <p class="mt-1 text-sm text-[#43474E] sm:text-base">Komitmen institusi dalam penyelenggaraan tridarma perguruan tinggi yang bermutu.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <article class="space-y-4 rounded-xl bg-[#0F2A4A] p-6 text-white shadow-sm sm:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#D4A017] text-[#1A1C1E]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <h3 class="text-xl font-bold" style="font-family: 'PT Serif', Georgia, serif;">Visi</h3>
                    </div>
                    <p class="text-base leading-relaxed text-[#D4E3FF]">
                        “Menjadi universitas negeri rujukan nasional dan bereputasi internasional dalam pengembangan ilmu pengetahuan, teknologi, dan humaniora yang berlandaskan nilai kebangsaan pada tahun 2035.”
                    </p>
                </article>

                <article class="space-y-4 rounded-xl border border-[#CBD5E1] bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#D4E3FF] text-[#001C3A]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                            </svg>
                        </span>
                        <h3 class="text-xl font-bold text-[#0F2A4A]" style="font-family: 'PT Serif', Georgia, serif;">Misi</h3>
                    </div>
                    <ul class="space-y-2.5 text-sm leading-relaxed text-[#1A1C1E] sm:text-base">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#D4A017]" aria-hidden="true"></span>
                            <span>Menyelenggarakan pendidikan tinggi berkualitas yang adaptif terhadap perkembangan global.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#D4A017]" aria-hidden="true"></span>
                            <span>Menghasilkan riset inovatif dan publikasi bereputasi yang berdampak langsung bagi masyarakat.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#D4A017]" aria-hidden="true"></span>
                            <span>Mewujudkan tata kelola universitas yang transparan, akuntabel, dan inklusif.</span>
                        </li>
                    </ul>
                </article>
            </div>
        </section>

        {{-- 6. Program Studi --}}
        <section id="program-studi" class="border-y border-[#CBD5E1] bg-[#F1F5F9] py-12 lg:py-16 print:hidden">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                <div>
                    <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">Program Studi Unggulan</h2>
                    <p class="mt-1 text-sm text-[#43474E] sm:text-base">Pilihan jenjang diploma, sarjana, dan pascasarjana terakreditasi unggul.</p>
                </div>

                @php
                    $programs = [
                        ['level' => 'S1', 'faculty' => 'Fakultas Teknik', 'name' => 'Teknik Informatika', 'desc' => 'Fokus pada rekayasa perangkat lunak, kecerdasan buatan, dan keamanan siber.', 'badge' => 'bg-[#D4E3FF] text-[#001C3A]'],
                        ['level' => 'S1', 'faculty' => 'Fakultas Ekonomi & Bisnis', 'name' => 'Akuntansi Sektor Publik', 'desc' => 'Kompetensi audit, tata kelola keuangan negara, dan analisis fiskal modern.', 'badge' => 'bg-[#D4E3FF] text-[#001C3A]'],
                        ['level' => 'D3', 'faculty' => 'Sekolah Vokasi', 'name' => 'Manajemen Informatika', 'desc' => 'Pendidikan vokasi terapan pengembangan sistem informasi dan basis data industri.', 'badge' => 'bg-[#FFEFD5] text-[#402D00]'],
                        ['level' => 'S1', 'faculty' => 'Fakultas Kedokteran', 'name' => 'Pendidikan Dokter', 'desc' => 'Kurikulum klinis terintegrasi rumah sakit pendidikan berstandar nasional.', 'badge' => 'bg-[#D4E3FF] text-[#001C3A]'],
                        ['level' => 'S2', 'faculty' => 'Sekolah Pascasarjana', 'name' => 'Administrasi Publik', 'desc' => 'Kajian kebijakan publik, inovasi birokrasi, dan tata kelola pemerintahan daerah.', 'badge' => 'bg-[#F3EAFF] text-[#3B1B5E]'],
                        ['level' => 'S2', 'faculty' => 'Sekolah Pascasarjana', 'name' => 'Ilmu Lingkungan', 'desc' => 'Riset multidisiplin pengelolaan sumber daya alam dan pembangunan berkelanjutan.', 'badge' => 'bg-[#F3EAFF] text-[#3B1B5E]'],
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-[#CBD5E1] bg-white p-6 shadow-sm">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $program['badge'] }}">{{ $program['level'] }}</span>
                                    <span class="text-xs font-bold text-[#43474E]">{{ $program['faculty'] }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-[#0F2A4A]">{{ $program['name'] }}</h3>
                                <p class="text-sm text-[#43474E]">{{ $program['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. Fasilitas --}}
        <section id="fasilitas" class="mx-auto max-w-7xl space-y-8 px-4 py-12 sm:px-6 lg:px-8 lg:py-16 print:hidden">
            <div>
                <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">Fasilitas Kampus</h2>
                <p class="mt-1 text-sm text-[#43474E] sm:text-base">Sarana penunjang pembelajaran, riset, dan kegiatan kemahasiswaan berstandar modern.</p>
            </div>

            @php
                $facilities = [
                    ['name' => 'Perpustakaan', 'desc' => 'Akses 120.000+ koleksi cetak, jurnal internasional, dan ruang diskusi tenang.'],
                    ['name' => 'Laboratorium', 'desc' => 'Fasilitas praktikum komputasi, biomedis, dan rekayasa material terakreditasi.'],
                    ['name' => 'Auditorium', 'desc' => 'Gedung pertunjukan dan upacara wisuda berkapasitas 2.500 tamu undangan.'],
                    ['name' => 'Area Olahraga', 'desc' => 'Stadion atletik, lapangan tenis, dan gelanggang olahraga tertutup mahasiswa.'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($facilities as $facility)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-[#CBD5E1] bg-white shadow-sm">
                        <div class="flex h-36 items-center justify-center bg-gradient-to-br from-[#EBF1FF] to-[#D4E3FF] text-[#0F2A4A]" aria-hidden="true">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                            </svg>
                        </div>
                        <div class="space-y-1 p-4">
                            <h3 class="text-base font-bold text-[#0F2A4A]">{{ $facility['name'] }}</h3>
                            <p class="text-sm text-[#43474E]">{{ $facility['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 8. Modul Khusus — Kalender Akademik (academic_events) --}}
        <section id="kalender-akademik" class="border-t border-[#CBD5E1] bg-[#F1F5F9] py-12 lg:py-16">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 rounded-full border border-[#D4A017] bg-[#FFEFD5] px-3 py-1 text-xs font-bold text-[#402D00]">
                            <span class="h-2 w-2 rounded-full bg-[#D4A017]" aria-hidden="true"></span>
                            <span>{{ $activeSemesterLabel }}</span>
                        </div>
                        <h2 class="text-2xl font-bold text-[#0F2A4A] sm:text-3xl" style="font-family: 'PT Serif', Georgia, serif;">
                            Kalender Akademik
                        </h2>
                        <p class="text-sm text-[#43474E] sm:text-base">
                            Jadwal resmi kegiatan akademik berbasis data <code class="rounded bg-[#E2E8F0] px-1.5 py-0.5 text-xs">academic_events</code>.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 print:hidden">
                        <button
                            type="button"
                            @click="window.print()"
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-sm font-bold text-[#0F2A4A] transition hover:border-[#0F2A4A] hover:bg-[#EBF1FF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0F2A4A]"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak Jadwal</span>
                        </button>
                    </div>
                </div>

                {{-- Ringkasan Cepat (Status Sistem — IMK) --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:hidden">
                    <div class="rounded-xl border border-[#CBD5E1] bg-white p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#43474E]">Agenda Semester Terpilih</p>
                        <p class="mt-1 text-2xl font-bold text-[#0F2A4A] tabular-nums">{{ $semesterTotalCount }}</p>
                        <p class="text-xs text-[#43474E]">{{ $activeSemesterLabel }}</p>
                    </div>

                    <div class="rounded-xl border border-[#CBD5E1] bg-white p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#43474E]">Sedang Berlangsung</p>
                        <p class="mt-1 truncate text-sm font-bold text-[#0F2A4A]">
                            {{ $ongoingEvent ? $ongoingEvent->title : 'Tidak ada agenda aktif hari ini' }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#795900] tabular-nums">
                            {{ $ongoingEvent ? $ongoingEvent->date_range_label : 'Lihat jadwal mendatang di bawah' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#CBD5E1] bg-white p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#43474E]">Agenda Terdekat</p>
                        <p class="mt-1 truncate text-sm font-bold text-[#0F2A4A]">
                            {{ $upcomingEvent ? $upcomingEvent->title : 'Semua agenda semester selesai' }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#43474E] tabular-nums">
                            {{ $upcomingEvent ? $upcomingEvent->date_range_label : 'Pilih semester lain untuk arsip' }}
                        </p>
                    </div>
                </div>

                {{-- Pesan Error Validasi Server-Side --}}
                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-[#F2B5AE] bg-[#FFDAD6] p-4 text-sm text-[#93000A]">
                        <p class="font-bold">Filter tidak dapat diproses:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Bar Filter Semester, Pencarian, & Tab Kategori (Server-first + shareable URL) --}}
                <form
                    action="{{ route('academic-calendar.index') }}#kalender-akademik"
                    method="GET"
                    class="space-y-5 rounded-xl border border-[#CBD5E1] bg-white p-4 shadow-sm sm:p-6 print:hidden"
                >
                    <input type="hidden" name="category" value="{{ $activeCategory }}">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                        <div class="md:col-span-4">
                            <label for="semester-filter" class="mb-1.5 block text-xs font-bold text-[#0F2A4A]">
                                Pilih Semester
                            </label>
                            <select
                                id="semester-filter"
                                name="semester"
                                @change="$el.form.submit()"
                                class="min-h-[44px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm text-[#1A1C1E] focus:border-[#0F2A4A] focus:outline-none focus:ring-2 focus:ring-[#D4A017]"
                            >
                                <option value="" @selected($selectedPeriod === '')>Semua Semester</option>
                                @foreach ($semesterOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($selectedPeriod === $option['value'])>
                                        {{ $option['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-6">
                            <label for="search-agenda" class="mb-1.5 block text-xs font-bold text-[#0F2A4A]">
                                Cari Agenda Akademik
                            </label>
                            <div class="relative">
                                <input
                                    id="search-agenda"
                                    type="search"
                                    name="q"
                                    value="{{ $searchQuery }}"
                                    maxlength="100"
                                    placeholder="Cari kegiatan, mis. KRS, UTS, UAS, Wisuda..."
                                    class="min-h-[44px] w-full rounded-lg border border-[#CBD5E1] bg-white py-2.5 pl-10 pr-4 text-sm text-[#1A1C1E] placeholder:text-[#64748B] focus:border-[#0F2A4A] focus:outline-none focus:ring-2 focus:ring-[#D4A017]"
                                >
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#43474E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 md:col-span-2">
                            <button
                                type="submit"
                                class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-[#0F2A4A] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#1A3F6E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
                            >
                                Terapkan
                            </button>
                        </div>
                    </div>

                    {{-- Tab Filter Kategori --}}
                    <div class="space-y-2 border-t border-[#E2E8F0] pt-4">
                        <span class="block text-xs font-bold text-[#43474E]">Filter Kategori</span>
                        <nav aria-label="Filter kategori kalender akademik" class="flex flex-wrap items-center gap-2">
                            @foreach ($categories as $catKey => $catLabel)
                                @php
                                    $isActiveCat = $activeCategory === $catKey;
                                    $catUrl = route('academic-calendar.index', array_filter([
                                        'semester' => $selectedPeriod !== '' ? $selectedPeriod : null,
                                        'category' => $catKey,
                                        'q' => $searchQuery !== '' ? $searchQuery : null,
                                    ], static fn ($value) => $value !== null)) . '#kalender-akademik';
                                @endphp
                                <a
                                    href="{{ $catUrl }}"
                                    aria-current="{{ $isActiveCat ? 'true' : 'false' }}"
                                    class="inline-flex min-h-[40px] items-center rounded-full border px-4 py-1.5 text-sm font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] {{ $isActiveCat ? 'border-[#0F2A4A] bg-[#0F2A4A] text-white' : 'border-[#CBD5E1] bg-white text-[#43474E] hover:border-[#0F2A4A] hover:bg-[#EBF1FF] hover:text-[#0F2A4A]' }}"
                                >
                                    {{ $catLabel }}
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    {{-- Baris Status Hasil & Reset Filter --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E2E8F0] pt-3 text-sm">
                        <p aria-live="polite" class="font-bold text-[#0F2A4A] tabular-nums">
                            Menampilkan {{ $events->count() }} agenda
                            @if ($searchQuery !== '')
                                untuk kata kunci “{{ $searchQuery }}”
                            @endif
                        </p>

                        @if ($hasActiveFilters)
                            <a
                                href="{{ route('academic-calendar.index') }}#kalender-akademik"
                                class="inline-flex items-center gap-1.5 rounded-md font-bold text-[#795900] underline-offset-4 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
                            >
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Daftar Agenda Akademik / Empty State --}}
                @if ($events->isEmpty())
                    <div class="flex flex-col items-center justify-center rounded-xl border border-[#CBD5E1] bg-white px-6 py-12 text-center shadow-sm">
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FFEFD5] text-[#795900]" aria-hidden="true">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#0F2A4A]">Tidak ada agenda akademik yang cocok</h3>
                        <p class="mt-1 max-w-md text-sm text-[#43474E]">
                            Coba ubah kata kunci pencarian, pilih kategori <strong>Semua</strong>, atau ganti periode semester di atas.
                        </p>
                        <a
                            href="{{ route('academic-calendar.index') }}#kalender-akademik"
                            class="mt-5 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#D4A017] px-5 py-2.5 text-sm font-bold text-[#1A1C1E] transition hover:bg-[#E8B838] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0F2A4A]"
                        >
                            Reset Filter
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        @foreach ($events as $event)
                            @php
                                $timeStatus = $event->time_status;
                                $modalPayload = $event->toModalPayload();
                            @endphp
                            <article class="flex h-full flex-col justify-between gap-4 rounded-xl border bg-white p-5 shadow-sm transition hover:border-[#0F2A4A] {{ $event->is_highlight ? 'border-l-4 border-[#CBD5E1] border-l-[#D4A017]' : 'border-[#CBD5E1]' }}">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#0F2A4A] tabular-nums" style="font-family: 'Source Code Pro', ui-monospace, monospace;">
                                            <svg class="h-4 w-4 shrink-0 text-[#795900]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ $event->date_range_label }}</span>
                                            <span class="text-[#64748B]">• {{ $event->duration_days }} hari</span>
                                        </span>

                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $event->category_badge_classes }}">
                                                {{ $event->category_label }}
                                            </span>
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $timeStatus['classes'] }}">
                                                {{ $timeStatus['label'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-bold text-[#0F2A4A]">{{ $event->title }}</h3>
                                        <p class="mt-1 line-clamp-2 text-sm text-[#43474E]">
                                            {{ $event->description }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E2E8F0] pt-3">
                                    <div class="flex min-w-0 items-center gap-1.5 text-xs text-[#43474E]">
                                        <svg class="h-4 w-4 shrink-0 text-[#485F82]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="truncate">{{ $event->location ?? 'Lingkungan Universitas Negeri Nusantara' }}</span>
                                    </div>

                                    <button
                                        type="button"
                                        @click="openDetail({{ \Illuminate\Support\Js::from($modalPayload) }})"
                                        class="inline-flex min-h-[36px] shrink-0 items-center gap-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAFC] px-3 py-1.5 text-xs font-bold text-[#0F2A4A] transition hover:border-[#0F2A4A] hover:bg-[#EBF1FF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017] print:hidden"
                                    >
                                        <span>Detail</span>
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>

    {{-- 9. Footer --}}
    <footer class="bg-[#0F2A4A] py-12 text-white print:hidden">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 border-b border-[#485F82] pb-8 md:grid-cols-12">
                <div class="space-y-3 md:col-span-5">
                    <p class="text-lg font-bold" style="font-family: 'PT Serif', Georgia, serif;">Universitas Negeri Nusantara</p>
                    <p class="text-sm text-[#D4E3FF]">
                        Jl. Pendidikan Raya No. 1, Kompleks Kampus Terpadu, Sleman, Daerah Istimewa Yogyakarta 55281
                    </p>
                    <p class="text-sm text-[#D4E3FF] tabular-nums">Telepon: (0274) 551-2000 • Email: humas@unn.ac.id</p>
                </div>

                <div class="space-y-2 md:col-span-3">
                    <h3 class="text-sm font-bold text-[#D4A017]">Tautan Cepat</h3>
                    <ul class="space-y-1.5 text-sm text-[#D4E3FF]">
                        <li><a href="#beranda" class="hover:text-[#D4A017]">Beranda</a></li>
                        <li><a href="#sambutan" class="hover:text-[#D4A017]">Profil Pimpinan</a></li>
                        <li><a href="#program-studi" class="hover:text-[#D4A017]">Program Studi</a></li>
                        <li><a href="#kalender-akademik" class="hover:text-[#D4A017]">Kalender Akademik</a></li>
                        <li><a href="#fasilitas" class="hover:text-[#D4A017]">Fasilitas Kampus</a></li>
                    </ul>
                </div>

                <div class="space-y-2 md:col-span-4">
                    <h3 class="text-sm font-bold text-[#D4A017]">Media Sosial Resmi</h3>
                    <p class="text-sm text-[#D4E3FF]">Ikuti pembaruan resmi penerimaan mahasiswa dan agenda akademik UNN.</p>
                </div>
            </div>

            <div class="flex flex-col gap-2 text-xs text-[#D4E3FF] sm:flex-row sm:items-center sm:justify-between">
                <span>&copy; {{ date('Y') }} Universitas Negeri Nusantara. Seluruh hak cipta dilindungi.</span>
                <span>Aksesibilitas WCAG 2.1 AA • Prinsip IMK</span>
            </div>
        </div>
    </footer>

    {{-- Modal Detail Agenda Akademik (Alpine.js, dukungan tombol Escape) --}}
    <div
        x-cloak
        x-show="detailModalOpen"
        x-transition.opacity
        role="dialog"
        aria-modal="true"
        aria-labelledby="event-detail-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2A4A]/70 p-4 backdrop-blur-sm"
        @click.self="closeDetail()"
    >
        <div
            x-show="detailModalOpen"
            x-transition
            class="w-full max-w-lg rounded-2xl border border-[#CBD5E1] bg-white p-6 shadow-2xl"
        >
            <template x-if="activeEvent">
                <div class="space-y-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold"
                                :class="activeEvent.category_badge_classes"
                                x-text="activeEvent.category_label"
                            ></span>
                            <span
                                class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-bold"
                                :class="activeEvent.status_classes"
                                x-text="activeEvent.status_label"
                            ></span>
                            <span class="rounded-full bg-[#F1F5F9] px-2.5 py-0.5 text-xs font-bold text-[#0F2A4A]" x-text="activeEvent.semester_label"></span>
                        </div>
                        <button
                            type="button"
                            @click="closeDetail()"
                            aria-label="Tutup modal detail agenda"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#CBD5E1] text-[#43474E] hover:bg-[#F1F5F9] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <h3 id="event-detail-title" class="text-xl font-bold text-[#0F2A4A]" style="font-family: 'PT Serif', Georgia, serif;" x-text="activeEvent.title"></h3>

                    <dl class="space-y-2 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 text-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between">
                            <dt class="font-bold text-[#43474E]">Rentang Tanggal</dt>
                            <dd class="text-[#0F2A4A] tabular-nums" x-text="activeEvent.date_range_label + ' (' + activeEvent.duration_days + ' hari)'"></dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between">
                            <dt class="font-bold text-[#43474E]">Lokasi / Unit</dt>
                            <dd class="text-[#0F2A4A]" x-text="activeEvent.location"></dd>
                        </div>
                    </dl>

                    <p class="text-sm leading-relaxed text-[#1A1C1E]" x-text="activeEvent.description"></p>

                    <div class="flex flex-wrap items-center justify-end gap-2 border-t border-[#E2E8F0] pt-4">
                        <a
                            :href="activeEvent.detail_url"
                            class="inline-flex min-h-[40px] items-center rounded-lg border border-[#CBD5E1] px-4 py-2 text-sm font-bold text-[#0F2A4A] hover:bg-[#EBF1FF]"
                        >
                            Tautan Langsung
                        </a>
                        <button
                            type="button"
                            @click="closeDetail()"
                            class="inline-flex min-h-[40px] items-center rounded-lg bg-[#0F2A4A] px-4 py-2 text-sm font-bold text-white hover:bg-[#1A3F6E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D4A017]"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Modal Info Portal Admin (jika rute admin.login belum dipasang) --}}
    @if (! $adminUrl)
        <div
            x-cloak
            x-show="adminModalOpen"
            x-transition.opacity
            role="dialog"
            aria-modal="true"
            aria-labelledby="portal-admin-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2A4A]/70 p-4 backdrop-blur-sm"
            @click.self="adminModalOpen = false"
        >
            <div class="w-full max-w-md space-y-4 rounded-2xl border border-[#CBD5E1] bg-white p-6 shadow-2xl">
                <h3 id="portal-admin-title" class="text-lg font-bold text-[#0F2A4A]" style="font-family: 'PT Serif', Georgia, serif;">
                    Portal Admin Akademik
                </h3>
                <p class="text-sm leading-relaxed text-[#43474E]">
                    Modul autentikasi &amp; CRUD admin untuk mengelola tabel <code class="rounded bg-[#E2E8F0] px-1 py-0.5 text-xs">academic_events</code> dijadwalkan pada iterasi berikutnya (tidak termasuk pada rilis publik MVP).
                </p>
                <div class="flex justify-end">
                    <button
                        type="button"
                        @click="adminModalOpen = false"
                        class="inline-flex min-h-[40px] items-center rounded-lg bg-[#D4A017] px-4 py-2 text-sm font-bold text-[#1A1C1E] hover:bg-[#E8B838] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0F2A4A]"
                    >
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif
</body>
</html>
