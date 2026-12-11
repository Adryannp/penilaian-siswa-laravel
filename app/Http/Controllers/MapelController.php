<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MapelController extends Controller
{
    public function index(Request $request): View
    {
        $mapel = MataPelajaran::withCount('nilai')
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('nama', 'like', $kata)->orWhere('kode', 'like', $kata));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('mapel.index', compact('mapel'));
    }

    public function create(): View
    {
        return view('mapel.form', ['mapel' => new MataPelajaran(['kkm' => config('sekolah.kkm')])]);
    }

    public function store(Request $request): RedirectResponse
    {
        MataPelajaran::create($this->validasi($request));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel): View
    {
        return view('mapel.form', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $mapel->update($this->validasi($request, $mapel));

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel): RedirectResponse
    {
        if ($mapel->nilai()->exists()) {
            return back()->with('error', "Mata pelajaran {$mapel->nama} sudah dipakai di data nilai, jadi tidak bisa dihapus.");
        }

        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function validasi(Request $request, ?MataPelajaran $mapel = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:15', Rule::unique('mata_pelajaran', 'kode')->ignore($mapel?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kkm' => ['required', 'integer', 'between:0,100'],
        ]);
    }
}
