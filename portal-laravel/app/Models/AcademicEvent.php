<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class AcademicEvent extends Model
{
    use HasFactory;

    public const SEMESTER_GANJIL = 'ganjil';
    public const SEMESTER_GENAP = 'genap';
    public const SEMESTER_ANTARA = 'antara';

    /**
     * Daftar nilai semester kanonis beserta label Bahasa Indonesia.
     *
     * @var array<string, string>
     */
    public const SEMESTERS = [
        self::SEMESTER_GANJIL => 'Ganjil',
        self::SEMESTER_GENAP => 'Genap',
        self::SEMESTER_ANTARA => 'Antara',
    ];

    public const CATEGORY_KRS = 'krs';
    public const CATEGORY_KULIAH = 'kuliah';
    public const CATEGORY_UJIAN = 'ujian';
    public const CATEGORY_LIBUR = 'libur';
    public const CATEGORY_WISUDA = 'wisuda';

    /**
     * Daftar kategori kegiatan akademik sesuai modul Kalender Akademik.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        self::CATEGORY_KRS => 'KRS',
        self::CATEGORY_KULIAH => 'Kuliah',
        self::CATEGORY_UJIAN => 'Ujian',
        self::CATEGORY_LIBUR => 'Libur',
        self::CATEGORY_WISUDA => 'Wisuda',
    ];

    /**
     * Mapping string class Tailwind utuh untuk badge kategori (tanpa string concatenation dinamis).
     *
     * @var array<string, string>
     */
    public const CATEGORY_BADGE_CLASSES = [
        self::CATEGORY_KRS => 'bg-[#E3EFFB] text-[#0A3256] border-[#B6D4F2]',
        self::CATEGORY_KULIAH => 'bg-[#E6F4EA] text-[#0D471D] border-[#B7DFC2]',
        self::CATEGORY_UJIAN => 'bg-[#FFF3DC] text-[#5C3600] border-[#F0D39A]',
        self::CATEGORY_LIBUR => 'bg-[#FFDAD6] text-[#93000A] border-[#F2B5AE]',
        self::CATEGORY_WISUDA => 'bg-[#F3EAFF] text-[#3B1B5E] border-[#D9C2F7]',
    ];

    /**
     * @var string
     */
    protected $table = 'academic_events';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'academic_year',
        'semester',
        'category',
        'start_date',
        'end_date',
        'location',
        'is_highlight',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_highlight' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Route model binding menggunakan slug ramah URL.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope hanya agenda yang dipublikasikan.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope filter tahun akademik dan semester (portabel MySQL & PostgreSQL).
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForSemester(Builder $query, ?string $academicYear, ?string $semester): Builder
    {
        return $query
            ->when($academicYear, fn (Builder $q, string $year) => $q->where('academic_year', $year))
            ->when($semester, fn (Builder $q, string $sem) => $q->where('semester', $sem));
    }

    /**
     * Scope filter kategori.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOfCategory(Builder $query, ?string $category): Builder
    {
        return $query->when(
            $category && array_key_exists($category, self::CATEGORIES),
            fn (Builder $q) => $q->where('category', $category)
        );
    }

    /**
     * Scope pencarian teks case-insensitive yang portabel di MySQL & PostgreSQL.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $trimmed = trim((string) $keyword);

        if ($trimmed === '') {
            return $query;
        }

        $pattern = '%' . mb_strtolower($trimmed, 'UTF-8') . '%';

        return $query->where(function (Builder $q) use ($pattern): void {
            $q->whereRaw('LOWER(title) LIKE ?', [$pattern])
                ->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', [$pattern])
                ->orWhereRaw('LOWER(COALESCE(location, \'\')) LIKE ?', [$pattern]);
        });
    }

    public function getSemesterLabelAttribute(): string
    {
        return self::SEMESTERS[$this->semester] ?? ucfirst($this->semester);
    }

    public function getSemesterFullLabelAttribute(): string
    {
        return sprintf('%s %s', $this->academic_year, $this->semester_label);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getCategoryBadgeClassesAttribute(): string
    {
        return self::CATEGORY_BADGE_CLASSES[$this->category]
            ?? 'bg-slate-100 text-slate-800 border-slate-300';
    }

    public function getDateRangeLabelAttribute(): string
    {
        $start = $this->start_date->copy()->locale('id');

        if (! $this->end_date || $this->end_date->isSameDay($this->start_date)) {
            return $start->translatedFormat('d F Y');
        }

        $end = $this->end_date->copy()->locale('id');

        if ($start->year === $end->year && $start->month === $end->month) {
            return sprintf(
                '%s – %s',
                $start->translatedFormat('d'),
                $end->translatedFormat('d F Y')
            );
        }

        if ($start->year === $end->year) {
            return sprintf(
                '%s – %s',
                $start->translatedFormat('d F'),
                $end->translatedFormat('d F Y')
            );
        }

        return sprintf(
            '%s – %s',
            $start->translatedFormat('d F Y'),
            $end->translatedFormat('d F Y')
        );
    }

    public function getDurationDaysAttribute(): int
    {
        if (! $this->end_date || $this->end_date->isSameDay($this->start_date)) {
            return 1;
        }

        return (int) $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Status waktu relatif terhadap hari ini untuk indikator UI (prinsip IMK).
     *
     * @return array{key: string, label: string, classes: string}
     */
    public function getTimeStatusAttribute(): array
    {
        $today = Carbon::today();
        $endDate = $this->end_date ?? $this->start_date;

        if ($today->lt($this->start_date)) {
            return [
                'key' => 'upcoming',
                'label' => 'Akan Datang',
                'classes' => 'bg-sky-50 text-[#0F2A4A] border-sky-200',
            ];
        }

        if ($today->gt($endDate)) {
            return [
                'key' => 'completed',
                'label' => 'Selesai',
                'classes' => 'bg-slate-100 text-slate-700 border-slate-300',
            ];
        }

        return [
            'key' => 'ongoing',
            'label' => 'Berlangsung',
            'classes' => 'bg-amber-100 text-[#4A3200] border-[#D4A017]',
        ];
    }

    /**
     * Representasi aman untuk modal detail Alpine.js.
     *
     * @return array<string, mixed>
     */
    public function toModalPayload(): array
    {
        $status = $this->time_status;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description ?? 'Belum ada keterangan tambahan untuk agenda ini.',
            'academic_year' => $this->academic_year,
            'semester_label' => $this->semester_full_label,
            'category' => $this->category,
            'category_label' => $this->category_label,
            'category_badge_classes' => $this->category_badge_classes,
            'date_range_label' => $this->date_range_label,
            'duration_days' => $this->duration_days,
            'location' => $this->location ?? 'Lingkungan Universitas Negeri Nusantara',
            'status_label' => $status['label'],
            'status_classes' => $status['classes'],
            'detail_url' => route('academic-calendar.show', $this),
        ];
    }
}
