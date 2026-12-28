<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Skema dirancang portabel untuk MySQL (lokal) dan PostgreSQL (Supabase).
     * Tidak menggunakan DB-level ENUM agar perubahan nilai di layer aplikasi lebih aman.
     */
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->string('academic_year', 9);
            $table->string('semester', 20);
            $table->string('category', 30);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('location', 150)->nullable();
            $table->boolean('is_highlight')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            // Indeks eksplisit untuk performa filter semester, kategori, pencarian, dan urutan tanggal.
            $table->index('academic_year', 'idx_academic_events_year');
            $table->index('semester', 'idx_academic_events_semester');
            $table->index('category', 'idx_academic_events_category');
            $table->index('start_date', 'idx_academic_events_start_date');
            $table->index('is_published', 'idx_academic_events_is_published');
            $table->index(
                ['is_published', 'academic_year', 'semester'],
                'idx_academic_events_pub_year_sem'
            );
            $table->index(
                ['category', 'start_date'],
                'idx_academic_events_cat_start'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
