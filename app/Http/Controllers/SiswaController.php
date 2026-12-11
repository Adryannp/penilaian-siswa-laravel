<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = Siswa::with('kelas')
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('nama', 'like', $kata)->orWhere('nis', 'like', $kata));
            })
            ->when($request->filled('kelas_id'), fn ($q) => $q->where('kelas_id', $request->kelas_id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('nama')->get();

        return view('siswa.index', compact('siswa', 'daftarKelas'));
    }

    public function create(): View
    {
        $this->pastikanAdmin();

        return view('siswa.form', [
            'siswa' => new Siswa,
            'daftarKelas' => Kelas::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->pastikanAdmin();

        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        $siswa = Siswa::create($data);

        return redirect()->route('siswa.show', $siswa)->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Request $request, Siswa $siswa): View
    {
        $siswa->load('kelas');

        // Daftar periode yang punya nilai, format "2026/2027|Ganjil".
        $periodeTersedia = $siswa->nilai()
            ->select('tahun_ajaran', 'semester')
            ->distinct()
            ->orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get()
            ->map(fn ($n) => ['nilai' => $n->tahun_ajaran.'|'.$n->semester, 'label' => "{$n->semester} {$n->tahun_ajaran}"]);

        $dipilih = $request->query('periode', $periodeTersedia->first()['nilai'] ?? null);
        [$tahun, $semester] = $dipilih ? array_pad(explode('|', $dipilih, 2), 2, null) : [null, null];

        $nilai = collect();
        if ($tahun && $semester) {
            $nilai = $siswa->nilai()
                ->periode($tahun, $semester)
                ->with('mapel')
                ->get()
                ->sortBy(fn ($n) => $n->mapel->nama)
                ->values();
        }

        // Rata-rata nilai akhir per periode, untuk grafik perkembangan.
        $tren = $siswa->nilai()
            ->select('tahun_ajaran', 'semester', DB::raw('AVG(nilai_akhir) as rata'))
            ->groupBy('tahun_ajaran', 'semester')
            ->orderBy('tahun_ajaran')
            ->orderBy('semester')
            ->get();

        return view('siswa.show', compact('siswa', 'periodeTersedia', 'dipilih', 'tahun', 'semester', 'nilai', 'tren'));
    }

    public function edit(Siswa $siswa): View
    {
        $this->pastikanAdmin();

        return view('siswa.form', [
            'siswa' => $siswa,
            'daftarKelas' => Kelas::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $this->pastikanAdmin();

        $data = $this->validasi($request, $siswa);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($siswa);
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFoto($siswa);
            $data['foto'] = null;
        }

        $siswa->update($data);

        return redirect()->route('siswa.show', $siswa)->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $this->pastikanAdmin();

        $this->hapusFoto($siswa);

        $siswa->nilai()->whereNotNull('lampiran')->pluck('lampiran')
            ->each(fn ($path) => Storage::disk('public')->delete($path));

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa dan seluruh nilainya berhasil dihapus.');
    }

    private function pastikanAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya Administrator yang dapat mengelola data siswa.');
    }

    private function hapusFoto(Siswa $siswa): void
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
