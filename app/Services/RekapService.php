<?php

namespace App\Services;

use App\Models\Siswa;
use Illuminate\Support\Collection;

class RekapService
{
    /**
     * Peringkat siswa dalam satu kelas untuk satu periode.
     * Siswa dengan rata-rata sama mendapat peringkat sama.
     *
     * Setiap item Siswa mendapat atribut: rata, jumlah_nilai, rank.
     */
    public static function peringkat(int $kelasId, string $semester, string $tahunAjaran): Collection
    {
        $periode = fn ($q) => $q->periode($tahunAjaran, $semester);

        $daftar = Siswa::where('kelas_id', $kelasId)
            ->withAvg(['nilai as rata' => $periode], 'nilai_akhir')
            ->withCount(['nilai as jumlah_nilai' => $periode])
            ->get()
            ->filter(fn ($s) => $s->jumlah_nilai > 0)
            ->sortBy([['rata', 'desc'], ['nama', 'asc']])
            ->values();

        $rank = 0;
        $sebelumnya = null;

        foreach ($daftar as $i => $siswa) {
            $rata = round((float) $siswa->rata, 2);

            if ($sebelumnya === null || $rata < $sebelumnya) {
                $rank = $i + 1;
                $sebelumnya = $rata;
            }

            $siswa->rank = $rank;
        }

        return $daftar;
    }
}
