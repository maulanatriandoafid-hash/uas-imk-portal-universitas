<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Menampilkan Portal Resmi Universitas Negeri beserta modul Kalender Akademik.
     * Mendukung query string URL:
     * - ?semester=2026/2027-ganjil (format dropdown gabungan) atau ?academic_year=2026/2027&semester=ganjil
     * - ?category=semua|krs|kuliah|ujian|libur|wisuda (case-insensitive)
     * - ?q=kata-kunci
     */
    public function index(Request $request): View
    {
        $rawCategory = $request->query('category');
        $normalizedCategory = is_string($rawCategory) && trim($rawCategory) !== ''
            ? mb_strtolower(trim($rawCategory), 'UTF-8')
            : 'semua';

        $rawSemester = $request->query('semester');
        $rawAcademicYear = $request->query('academic_year');

        $selectedAcademicYear = null;
        $selectedSemester = null;
        $selectedPeriod = '';

        if (is_string($rawSemester) && preg_match('/^(\d{4}\/\d{4})-(ganjil|genap|antara)$/i', trim($rawSemester), $matches) === 1) {
            $selectedAcademicYear = $matches[1];
            $selectedSemester = mb_strtolower($matches[2], 'UTF-8');
            $selectedPeriod = $selectedAcademicYear . '-' . $selectedSemester;
        } else {
            $validatedSemester = $request->validate([
                'academic_year' => ['nullable', 'string', 'regex:/^\d{4}\/\d{4}$/'],
                'semester' => ['nullable', 'string', Rule::in(array_keys(AcademicEvent::SEMESTERS))],
            ], [
                'academic_year.regex' => 'Format tahun akademik tidak valid (contoh: 2026/2027).',
                'semester.in' => 'Pilihan semester tidak dikenali.',
            ]);

            $selectedAcademicYear = $validatedSemester['academic_year'] ?? null;
            $selectedSemester = isset($validatedSemester['semester'])
                ? mb_strtolower($validatedSemester['semester'], 'UTF-8')
                : null;

            if ($selectedAcademicYear !== null && $selectedSemester !== null) {
                $selectedPeriod = $selectedAcademicYear . '-' . $selectedSemester;
            }
        }

        $validated = validator(
            [
                'category' => $normalizedCategory,
                'q' => $request->query('q'),
            ],
            [
                'category' => ['required', 'string', Rule::in(array_merge(['semua'], array_keys(AcademicEvent::CATEGORIES)))],
                'q' => ['nullable', 'string', 'max:100'],
            ],
            [
                'category.in' => 'Kategori kegiatan akademik tidak valid.',
                'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            ]
        )->validate();

        $activeCategory = $validated['category'];
        $searchQuery = trim((string) ($validated['q'] ?? ''));

        // Daftar periode semester yang tersedia di database (diurutkan di PHP agar portabel di PostgreSQL SELECT DISTINCT).
        $semesterOptions = $this->getSemesterOptions();

        // Default ke semester pertama (terbaru) hanya jika pengguna belum menyetel filter semester maupun kata kunci.
        $hasExplicitFilter = $request->has('semester')
            || $request->has('academic_year')
            || $request->has('category')
            || $request->has('q');

        $defaultPeriod = $semesterOptions->first()['value'] ?? null;

        if (! $hasExplicitFilter && $semesterOptions->isNotEmpty()) {
            $default = $semesterOptions->first();
            $selectedPeriod = $default['value'];
            $selectedAcademicYear = $default['academic_year'];
            $selectedSemester = $default['semester'];
        }

        $categoryFilter = $activeCategory === 'semua' ? null : $activeCategory;

        $events = AcademicEvent::query()
            ->published()
            ->forSemester($selectedAcademicYear, $selectedSemester)
            ->ofCategory($categoryFilter)
            ->search($searchQuery)
            ->orderBy('start_date')
            ->orderBy('title')
            ->get();

        // Ringkasan cepat untuk indikator status sistem (prinsip IMK).
        $today = Carbon::today();
        $semesterEvents = AcademicEvent::query()
            ->published()
            ->forSemester($selectedAcademicYear, $selectedSemester)
            ->orderBy('start_date')
            ->get();

        $ongoingEvent = $semesterEvents->first(
            static fn (AcademicEvent $event): bool => $today->gte($event->start_date)
                && $today->lte($event->end_date ?? $event->start_date)
        );

        $upcomingEvent = $semesterEvents->first(
            static fn (AcademicEvent $event): bool => $today->lt($event->start_date)
        );

        $categories = ['semua' => 'Semua'] + AcademicEvent::CATEGORIES;

        return view('portal.index', [
            'events' => $events,
            'semesterOptions' => $semesterOptions,
            'categories' => $categories,
            'selectedPeriod' => $selectedPeriod,
            'selectedAcademicYear' => $selectedAcademicYear,
            'selectedSemester' => $selectedSemester,
            'activeCategory' => $activeCategory,
            'searchQuery' => $searchQuery,
            'semesterTotalCount' => $semesterEvents->count(),
            'ongoingEvent' => $ongoingEvent,
            'upcomingEvent' => $upcomingEvent,
            'hasActiveFilters' => $activeCategory !== 'semua'
                || $searchQuery !== ''
                || ($defaultPeriod !== null && $selectedPeriod !== $defaultPeriod),
        ]);
    }

    /**
     * Fallback detail agenda ramah URL untuk tautan langsung dan akses non-JS.
     */
    public function show(AcademicEvent $academicEvent): View
    {
        abort_unless($academicEvent->is_published, 404);

        return view('portal.index', [
            'events' => collect([$academicEvent]),
            'semesterOptions' => $this->getSemesterOptions(),
            'categories' => ['semua' => 'Semua'] + AcademicEvent::CATEGORIES,
            'selectedPeriod' => $academicEvent->academic_year . '-' . $academicEvent->semester,
            'selectedAcademicYear' => $academicEvent->academic_year,
            'selectedSemester' => $academicEvent->semester,
            'activeCategory' => 'semua',
            'searchQuery' => '',
            'semesterTotalCount' => 1,
            'ongoingEvent' => null,
            'upcomingEvent' => null,
            'hasActiveFilters' => false,
            'initialDetailEvent' => $academicEvent->toModalPayload(),
        ]);
    }

    /**
     * Mengambil opsi semester unik dan mengurutkannya di layer PHP agar 100% portabel
     * pada MySQL maupun PostgreSQL (menghindari ORDER BY ekspresi CASE dengan SELECT DISTINCT).
     *
     * @return \Illuminate\Support\Collection<int, array{value: string, academic_year: string, semester: string, label: string}>
     */
    private function getSemesterOptions(): \Illuminate\Support\Collection
    {
        $semesterOrder = [
            AcademicEvent::SEMESTER_GANJIL => 1,
            AcademicEvent::SEMESTER_GENAP => 2,
            AcademicEvent::SEMESTER_ANTARA => 3,
        ];

        return AcademicEvent::query()
            ->published()
            ->select(['academic_year', 'semester'])
            ->distinct()
            ->get()
            ->sortBy([
                ['academic_year', 'desc'],
                static fn (AcademicEvent $event): int => $semesterOrder[$event->semester] ?? 99,
            ])
            ->map(static function (AcademicEvent $event): array {
                return [
                    'value' => $event->academic_year . '-' . $event->semester,
                    'academic_year' => $event->academic_year,
                    'semester' => $event->semester,
                    'label' => $event->semester_full_label,
                ];
            })
            ->values();
    }
}
