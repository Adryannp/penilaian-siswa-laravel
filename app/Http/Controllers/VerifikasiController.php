<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    /** Halaman publik tujuan QR Code pada rapor. Dijaga oleh middleware `signed`. */
    public function __invoke(Request $request): View
    {
        $siswa = Siswa::with('kelas')->findOrFail($request->query('siswa'));
        $semester = (string) $request->query('semester');
        $tahun = (string) $request->query('tahun');

        $nilai = $siswa->nilai()->periode($tahun, $semester)->with('mapel')->get();

        return view('verifikasi', [
            'siswa' => $siswa,
            'semester' => $semester,
            'tahun' => $tahun,
            'jumlahMapel' => $nilai->count(),
            'rata' => $nilai->avg('nilai_akhir'),
        ]);
    }
}
