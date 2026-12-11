<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    public const SEMESTER = ['Ganjil', 'Genap'];

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran',
        'tugas', 'uts', 'uas', 'lampiran', 'catatan',
    ];

    protected $casts = [
        'tugas' => 'float',
        'uts' => 'float',
        'uas' => 'float',
        'nilai_akhir' => 'float',
    ];

    /**
     * Nilai akhir dan predikat dihitung otomatis setiap kali data disimpan,
     * jadi kolomnya selalu sinkron dengan komponen nilainya.
     */
    protected static function booted(): void
    {
        static::saving(function (Nilai $nilai) {
            $nilai->nilai_akhir = self::hitung($nilai->tugas, $nilai->uts, $nilai->uas);
            $nilai->predikat = self::predikatDari($nilai->nilai_akhir);
        });
    }

    public static function hitung(float|int|string|null $tugas, float|int|string|null $uts, float|int|string|null $uas): float
    {
        $bobot = config('sekolah.bobot');

        return round(
            ((float) $tugas * $bobot['tugas'] + (float) $uts * $bobot['uts'] + (float) $uas * $bobot['uas']) / 100,
            2
        );
    }

    public static function predikatDari(float $nilai): string
    {
        foreach (config('sekolah.predikat') as $huruf => $batas) {
            if ($nilai >= $batas) {
                return $huruf;
            }
        }

        return 'E';
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function scopePeriode(Builder $query, string $tahunAjaran, string $semester): Builder
    {
        return $query->where('tahun_ajaran', $tahunAjaran)->where('semester', $semester);
    }

    /** Nilai di bawah KKM mata pelajarannya (perlu remedial). */
    public function scopeDiBawahKkm(Builder $query): Builder
    {
        return $query->whereRaw(
            'nilai.nilai_akhir < (select m.kkm from mata_pelajaran m where m.id = nilai.mata_pelajaran_id)'
        );
    }

    public function getTuntasAttribute(): bool
    {
        return $this->nilai_akhir >= ($this->mapel->kkm ?? config('sekolah.kkm'));
    }
}
