<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $tahun = config('sekolah.tahun_ajaran');
        $semester = config('sekolah.semester');

        $periode = fn ($q) => $q->periode($tahun, $semester);

        $total = [
            'siswa' => Siswa::count(),
            'kelas' => Kelas::count(),
            'mapel' => MataPelajaran::count(),
            'nilai' => Nilai::periode($tahun, $semester)->count(),
        ];

        $rataUmum = Nilai::periode($tahun, $semester)->avg('nilai_akhir');

        $perMapel = DB::table('nilai')
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'nilai.mata_pelajaran_id')
            ->where('nilai.tahun_ajaran', $tahun)
            ->where('nilai.semester', $semester)
            ->select('mata_pelajaran.nama', DB::raw('AVG(nilai.nilai_akhir) as rata'))
            ->groupBy('mata_pelajaran.id', 'mata_pelajaran.nama')
            ->orderBy('mata_pelajaran.nama')
            ->get();

        $perKelas = DB::table('nilai')
            ->join('siswa', 'siswa.id', '=', 'nilai.siswa_id')
            ->join('kelas', 'kelas.id', '=', 'siswa.kelas_id')
            ->where('nilai.tahun_ajaran', $tahun)
            ->where('nilai.semester', $semester)
            ->select('kelas.nama', DB::raw('AVG(nilai.nilai_akhir) as rata'))
            ->groupBy('kelas.id', 'kelas.nama')
            ->orderBy('kelas.nama')
            ->get();

        $predikat = Nilai::periode($tahun, $semester)
            ->select('predikat', DB::raw('COUNT(*) as total'))
            ->groupBy('predikat')
            ->orderBy('predikat')
            ->pluck('total', 'predikat');

        $jumlahRemedial = Nilai::periode($tahun, $semester)->diBawahKkm()->count();

        $remedial = Nilai::periode($tahun, $semester)
            ->diBawahKkm()
            ->with(['siswa.kelas', 'mapel'])
            ->orderBy('nilai_akhir')
            ->limit(6)
            ->get();

        $terbaik = Siswa::with('kelas')
            ->withAvg(['nilai as rata' => $periode], 'nilai_akhir')
            ->whereHas('nilai', $periode)
            ->orderByDesc('rata')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'tahun', 'semester', 'total', 'rataUmum', 'perMapel', 'perKelas',
            'predikat', 'jumlahRemedial', 'remedial', 'terbaik'
        ));
    }
}
