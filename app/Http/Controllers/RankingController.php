<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use App\Services\RekapService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $daftarKelas = Kelas::orderBy('nama')->get();
        $daftarTahun = Nilai::query()->select('tahun_ajaran')->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran');

        $kelasId = (int) $request->query('kelas_id', $daftarKelas->first()->id ?? 0);
        $semester = $request->query('semester', config('sekolah.semester'));
        $tahun = $request->query('tahun_ajaran', config('sekolah.tahun_ajaran'));

        $peringkat = $kelasId ? RekapService::peringkat($kelasId, $semester, $tahun) : collect();

        return view('ranking', compact('daftarKelas', 'daftarTahun', 'kelasId', 'semester', 'tahun', 'peringkat'));
    }
}
