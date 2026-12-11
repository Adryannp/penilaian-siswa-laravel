<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $kelas = Kelas::withCount('siswa')
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('nama', 'like', $kata)->orWhere('wali_kelas', 'like', $kata));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kelas.index', compact('kelas'));
    }

    public function create(): View
    {
        return view('kelas.form', ['kelas' => new Kelas]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kelas::create($this->validasi($request));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas): View
    {
        return view('kelas.form', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $kelas->update($this->validasi($request, $kelas));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->siswa()->exists()) {
            return back()->with('error', "Kelas {$kelas->nama} masih memiliki siswa. Pindahkan atau hapus siswanya dulu.");
        }

        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kelas $kelas = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama')->ignore($kelas?->id)],
            'tingkat' => ['required', 'string', 'max:10'],
            'wali_kelas' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
