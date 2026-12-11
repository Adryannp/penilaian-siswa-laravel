<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->restrictOnDelete();
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->string('tahun_ajaran', 9); // contoh: 2026/2027
            $table->decimal('tugas', 5, 2);
            $table->decimal('uts', 5, 2);
            $table->decimal('uas', 5, 2);
            $table->decimal('nilai_akhir', 5, 2);
            $table->char('predikat', 1);
            $table->string('lampiran')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->unique(
                ['siswa_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran'],
                'nilai_unik_per_periode'
            );
            $table->index(['tahun_ajaran', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
