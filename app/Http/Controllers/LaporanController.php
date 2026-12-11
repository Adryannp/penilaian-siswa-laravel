<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Services\RekapService;
use App\Support\Qr;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        return view('laporan.index', [
            'daftarKelas' => Kelas::orderBy('nama')->get(),
            'daftarSiswa' => Siswa::with('kelas')->orderBy('nama')->get(),
            'daftarTahun' => Nilai::query()->select('tahun_ajaran')->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran'),
        ]);
    }

    /** Laporan hasil belajar (rapor) satu siswa. */
    public function siswa(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'semester' => ['required', Rule::in(Nilai::SEMESTER)],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ]);

        $nilai = $siswa->nilai()
            ->periode($data['tahun_ajaran'], $data['semester'])
            ->with('mapel')
            ->get()
            ->sortBy(fn ($n) => $n->mapel->nama)
            ->values();

        if ($nilai->isEmpty()) {
            return back()->with('error', 'Siswa ini belum memiliki nilai pada periode tersebut.');
        }

        $siswa->load('kelas');

        $peringkat = RekapService::peringkat($siswa->kelas_id, $data['semester'], $data['tahun_ajaran']);
        $posisi = $peringkat->firstWhere('id', $siswa->id);

        $urlVerifikasi = URL::signedRoute('verifikasi', [
            'siswa' => $siswa->id,
            'semester' => $data['semester'],
            'tahun' => $data['tahun_ajaran'],
        ]);

        $pdf = Pdf::loadView('pdf.rapor', [
            'siswa' => $siswa,
            'nilai' => $nilai,
            'semester' => $data['semester'],
            'tahun' => $data['tahun_ajaran'],
            'rata' => $nilai->avg('nilai_akhir'),
            'rank' => $posisi?->rank,
            'jumlahSiswa' => $peringkat->count(),
            'jumlahRemedial' => $nilai->filter(fn ($n) => ! $n->tuntas)->count(),
            'foto' => $this->fotoDataUri($siswa),
            'qr' => Qr::dataUri($urlVerifikasi),
            'tanggal' => Carbon::now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download($this->namaFile('Rapor', $siswa->nis, $data['tahun_ajaran'], $data['semester']));
    }

    /** Rekap nilai akhir seluruh siswa dalam satu kelas. */
    public function kelas(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'semester' => ['required', Rule::in(Nilai::SEMESTER)],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ]);

        $kelas = Kelas::findOrFail($data['kelas_id']);
        $peringkat = RekapService::peringkat($kelas->id, $data['semester'], $data['tahun_ajaran']);

        if ($peringkat->isEmpty()) {
            return back()->with('error', 'Belum ada nilai untuk kelas dan periode tersebut.');
        }

        $nilai = Nilai::whereIn('siswa_id', $peringkat->pluck('id'))
            ->periode($data['tahun_ajaran'], $data['semester'])
            ->get();

        $daftarMapel = MataPelajaran::whereIn('id', $nilai->pluck('mata_pelajaran_id')->unique())
            ->orderBy('nama')
            ->get();

        $matriks = $nilai->groupBy('siswa_id')->map(fn ($g) => $g->keyBy('mata_pelajaran_id'));

        $pdf = Pdf::loadView('pdf.rekap', [
            'kelas' => $kelas,
            'semester' => $data['semester'],
            'tahun' => $data['tahun_ajaran'],
            'peringkat' => $peringkat,
            'daftarMapel' => $daftarMapel,
            'matriks' => $matriks,
            'tanggal' => Carbon::now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($this->namaFile('Rekap', str_replace(' ', '-', $kelas->nama), $data['tahun_ajaran'], $data['semester']));
    }

    private function namaFile(string $jenis, string $kode, string $tahun, string $semester): string
    {
        return "{$jenis}-{$kode}-".str_replace('/', '-', $tahun)."-{$semester}.pdf";
    }

    /** Foto dibaca dari disk lalu disisipkan sebagai data URI agar pasti tampil di PDF. */
    private function fotoDataUri(Siswa $siswa): ?string
    {
        if (! $siswa->foto || ! Storage::disk('public')->exists($siswa->foto)) {
            return null;
        }

        $path = Storage::disk('public')->path($siswa->foto);
        $mime = mime_content_type($path) ?: 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
    }
}
