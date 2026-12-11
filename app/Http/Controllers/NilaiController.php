<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $nilai = Nilai::with(['siswa.kelas', 'mapel'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->whereHas('siswa', fn ($s) => $s->where('nama', 'like', $kata)->orWhere('nis', 'like', $kata));
            })
            ->when($request->filled('kelas_id'), fn ($q) => $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $request->kelas_id)))
            ->when($request->filled('mapel_id'), fn ($q) => $q->where('mata_pelajaran_id', $request->mapel_id))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->semester))
            ->when($request->filled('tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $request->tahun_ajaran))
            ->latest('updated_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('nilai.index', [
            'nilai' => $nilai,
            'daftarKelas' => Kelas::orderBy('nama')->get(),
            'daftarMapel' => MataPelajaran::orderBy('nama')->get(),
            'daftarTahun' => $this->daftarTahun(),
        ]);
    }

    public function create(Request $request): View
    {
        $nilai = new Nilai([
            'siswa_id' => $request->query('siswa_id'),
            'semester' => config('sekolah.semester'),
            'tahun_ajaran' => config('sekolah.tahun_ajaran'),
        ]);

        return view('nilai.form', $this->dataForm($nilai));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled(['siswa_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran'])) {
            $sudahAda = Nilai::with(['siswa', 'mapel'])
                ->where('siswa_id', $request->input('siswa_id'))
                ->where('mata_pelajaran_id', $request->input('mata_pelajaran_id'))
                ->where('semester', $request->input('semester'))
                ->where('tahun_ajaran', $request->input('tahun_ajaran'))
                ->first();

            if ($sudahAda) {
                return redirect()
                    ->route('nilai.edit', $sudahAda)
                    ->with('warning', "Nilai {$sudahAda->mapel->nama} untuk {$sudahAda->siswa->nama} pada semester {$sudahAda->semester} {$sudahAda->tahun_ajaran} sudah tercatat. Anda diarahkan ke halaman ubah nilai.");
            }
        }

        $data = $this->validasi($request);

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran-nilai', 'public');
        }

        $nilai = Nilai::create($data);

        return redirect()
            ->route('nilai.index', ['q' => $nilai->siswa->nis])
            ->with('success', "Nilai berhasil disimpan. Nilai akhir: {$nilai->nilai_akhir} ({$nilai->predikat}).");
    }

    public function edit(Nilai $nilai): View
    {
        return view('nilai.form', $this->dataForm($nilai));
    }

    public function update(Request $request, Nilai $nilai): RedirectResponse
    {
        $data = $this->validasi($request, $nilai);

        if ($request->hasFile('lampiran')) {
            $this->hapusLampiran($nilai);
            $data['lampiran'] = $request->file('lampiran')->store('lampiran-nilai', 'public');
        } elseif ($request->boolean('hapus_lampiran')) {
            $this->hapusLampiran($nilai);
            $data['lampiran'] = null;
        }

        $nilai->update($data);

        return redirect()
            ->route('nilai.index', ['q' => $nilai->siswa->nis])
            ->with('success', "Nilai berhasil diperbarui. Nilai akhir: {$nilai->nilai_akhir} ({$nilai->predikat}).");
    }

    public function destroy(Nilai $nilai): RedirectResponse
    {
        $this->hapusLampiran($nilai);
        $nilai->delete();

        return back()->with('success', 'Nilai berhasil dihapus.');
    }

    public function massal(Request $request): View
    {
        $daftarKelas = Kelas::orderBy('nama')->get();
        $daftarMapel = MataPelajaran::orderBy('nama')->get();
        $daftarTahun = $this->daftarTahun()
            ->push(config('sekolah.tahun_ajaran'))
            ->unique()
            ->sortDesc()
            ->values();

        $kelasId = $request->query('kelas_id');
        $mapelId = $request->query('mata_pelajaran_id');
        $semester = $request->query('semester', config('sekolah.semester'));
        $tahunAjaran = $request->query('tahun_ajaran', config('sekolah.tahun_ajaran'));

        if (! in_array($semester, Nilai::SEMESTER, true)) {
            $semester = config('sekolah.semester');
        }

        $kelasDipilih = $kelasId ? $daftarKelas->firstWhere('id', (int) $kelasId) : null;
        $mapelDipilih = $mapelId ? $daftarMapel->firstWhere('id', (int) $mapelId) : null;

        $daftarSiswa = collect();
        $nilaiTercatat = collect();

        if ($kelasDipilih && $mapelDipilih && preg_match('/^\d{4}\/\d{4}$/', (string) $tahunAjaran)) {
            $daftarSiswa = Siswa::where('kelas_id', $kelasDipilih->id)
                ->orderBy('nama')
                ->get();

            $nilaiTercatat = Nilai::whereIn('siswa_id', $daftarSiswa->pluck('id'))
                ->where('mata_pelajaran_id', $mapelDipilih->id)
                ->periode($tahunAjaran, $semester)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('nilai.massal', compact(
            'daftarKelas',
            'daftarMapel',
            'daftarTahun',
            'kelasDipilih',
            'mapelDipilih',
            'semester',
            'tahunAjaran',
            'daftarSiswa',
            'nilaiTercatat'
        ));
    }

    public function simpanMassal(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'semester' => ['required', Rule::in(Nilai::SEMESTER)],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'nilai' => ['required', 'array'],
            'nilai.*.tugas' => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uts' => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uas' => ['nullable', 'numeric', 'between:0,100'],
        ], [
            'tahun_ajaran.regex' => 'Tahun ajaran harus berformat 2026/2027.',
        ]);

        $siswaIdsKelas = Siswa::where('kelas_id', $data['kelas_id'])
            ->pluck('id')
            ->all();

        $barisSimpan = [];
        $errors = [];

        foreach ($siswaIdsKelas as $siswaId) {
            $row = $data['nilai'][$siswaId] ?? [];
            $t = $row['tugas'] ?? null;
            $u1 = $row['uts'] ?? null;
            $u2 = $row['uas'] ?? null;

            $adaIsi = $t !== null && $t !== '' || $u1 !== null && $u1 !== '' || $u2 !== null && $u2 !== '';
            $lengkap = $t !== null && $t !== '' && $u1 !== null && $u1 !== '' && $u2 !== null && $u2 !== '';

            if (! $adaIsi) {
                continue;
            }

            if (! $lengkap) {
                if ($t === null || $t === '') {
                    $errors["nilai.{$siswaId}.tugas"] = 'Nilai tugas wajib diisi.';
                }
                if ($u1 === null || $u1 === '') {
                    $errors["nilai.{$siswaId}.uts"] = 'Nilai UTS wajib diisi.';
                }
                if ($u2 === null || $u2 === '') {
                    $errors["nilai.{$siswaId}.uas"] = 'Nilai UAS wajib diisi.';
                }

                continue;
            }

            $barisSimpan[$siswaId] = [
                'tugas' => $t,
                'uts' => $u1,
                'uas' => $u2,
            ];
        }

        if ($errors !== []) {
            return back()->withErrors($errors)->withInput();
        }

        if ($barisSimpan === []) {
            return back()
                ->with('warning', 'Belum ada nilai siswa yang diisi. Masukkan minimal satu baris nilai lengkap (Tugas, UTS, UAS).')
                ->withInput();
        }

        DB::transaction(function () use ($barisSimpan, $data) {
            foreach ($barisSimpan as $siswaId => $komponen) {
                Nilai::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'mata_pelajaran_id' => $data['mata_pelajaran_id'],
                        'semester' => $data['semester'],
                        'tahun_ajaran' => $data['tahun_ajaran'],
                    ],
                    $komponen
                );
            }
        });

        $jumlah = count($barisSimpan);

        return redirect()
            ->route('nilai.massal', [
                'kelas_id' => $data['kelas_id'],
                'mata_pelajaran_id' => $data['mata_pelajaran_id'],
                'semester' => $data['semester'],
                'tahun_ajaran' => $data['tahun_ajaran'],
            ])
            ->with('success', "Berhasil menyimpan nilai {$jumlah} siswa secara massal.");
    }

    private function dataForm(Nilai $nilai): array
    {
        return [
            'nilai' => $nilai,
            'daftarSiswa' => Siswa::with('kelas')->orderBy('nama')->get(),
            'daftarMapel' => MataPelajaran::orderBy('nama')->get(),
        ];
    }

    private function daftarTahun()
    {
        return Nilai::query()->select('tahun_ajaran')->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran');
    }

    private function hapusLampiran(Nilai $nilai): void
    {
        if ($nilai->lampiran) {
            Storage::disk('public')->delete($nilai->lampiran);
        }
    }

    private function validasi(Request $request, ?Nilai $nilai = null): array
    {
        $unik = Rule::unique('nilai', 'siswa_id')
            ->where(fn ($q) => $q
                ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                ->where('semester', $request->semester)
                ->where('tahun_ajaran', $request->tahun_ajaran))
            ->ignore($nilai?->id);

        return $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id', $unik],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'semester' => ['required', Rule::in(Nilai::SEMESTER)],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'tugas' => ['required', 'numeric', 'between:0,100'],
            'uts' => ['required', 'numeric', 'between:0,100'],
            'uas' => ['required', 'numeric', 'between:0,100'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ], [
            'siswa_id.unique' => 'Nilai untuk siswa, mata pelajaran, semester, dan tahun ajaran ini sudah ada. Ubah data yang sudah ada.',
            'tahun_ajaran.regex' => 'Tahun ajaran harus berformat 2026/2027.',
        ]);
    }
}
