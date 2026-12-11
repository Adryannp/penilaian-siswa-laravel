@extends('layouts.app')
@php($ubah = $nilai->exists)
@section('title', $ubah ? 'Ubah nilai' : 'Input nilai')

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $ubah ? 'Ubah nilai' : 'Input nilai' }}</h1>
        <p>Nilai akhir = tugas {{ config('sekolah.bobot.tugas') }}% + UTS {{ config('sekolah.bobot.uts') }}% + UAS {{ config('sekolah.bobot.uas') }}%.</p>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="panel panel-isi" id="formNilai"
      action="{{ $ubah ? route('nilai.update', $nilai) : route('nilai.store') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="form-grid">
        <div class="field penuh {{ $errors->has('siswa_id') ? 'salah' : '' }}">
            <label for="siswa_id">Siswa</label>
            <select id="siswa_id" name="siswa_id" required>
                <option value="">Pilih siswa</option>
                @foreach ($daftarSiswa->groupBy(fn ($s) => $s->kelas->nama) as $namaKelas => $kelompok)
                    <optgroup label="{{ $namaKelas }}">
                        @foreach ($kelompok as $s)
                            <option value="{{ $s->id }}" @selected(old('siswa_id', $nilai->siswa_id) == $s->id)>{{ $s->nama }} ({{ $s->nis }})</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('siswa_id') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('mata_pelajaran_id') ? 'salah' : '' }}">
            <label for="mata_pelajaran_id">Mata pelajaran</label>
            <select id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                <option value="">Pilih mata pelajaran</option>
                @foreach ($daftarMapel as $m)
                    <option value="{{ $m->id }}" data-kkm="{{ $m->kkm }}" @selected(old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $m->id)>{{ $m->nama }}</option>
                @endforeach
            </select>
            @error('mata_pelajaran_id') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('semester') ? 'salah' : '' }}">
            <label for="semester">Semester</label>
            <select id="semester" name="semester" required>
                @foreach (\App\Models\Nilai::SEMESTER as $sm)
                    <option value="{{ $sm }}" @selected(old('semester', $nilai->semester) === $sm)>{{ $sm }}</option>
                @endforeach
            </select>
            @error('semester') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('tahun_ajaran') ? 'salah' : '' }}">
            <label for="tahun_ajaran">Tahun ajaran</label>
            <input type="text" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran', $nilai->tahun_ajaran) }}" placeholder="2026/2027" pattern="\d{4}/\d{4}" required>
            @error('tahun_ajaran') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('tugas') ? 'salah' : '' }}">
            <label for="tugas">Nilai tugas</label>
            <input type="number" id="tugas" name="tugas" value="{{ old('tugas', $nilai->exists ? $nilai->tugas : '') }}" min="0" max="100" step="0.01" required>
            @error('tugas') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('uts') ? 'salah' : '' }}">
            <label for="uts">Nilai UTS</label>
            <input type="number" id="uts" name="uts" value="{{ old('uts', $nilai->exists ? $nilai->uts : '') }}" min="0" max="100" step="0.01" required>
            @error('uts') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('uas') ? 'salah' : '' }}">
            <label for="uas">Nilai UAS</label>
            <input type="number" id="uas" name="uas" value="{{ old('uas', $nilai->exists ? $nilai->uas : '') }}" min="0" max="100" step="0.01" required>
            @error('uas') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('lampiran') ? 'salah' : '' }}">
            <label for="lampiran">Lampiran (opsional)</label>
            @if ($nilai->lampiran)
                <p class="bantu" style="margin-bottom: .4rem;">
                    <a href="{{ asset('storage/'.$nilai->lampiran) }}" target="_blank" rel="noopener">Buka lampiran saat ini</a>
                    · <label class="cek" style="display: inline-flex;"><input type="checkbox" name="hapus_lampiran" value="1"> Hapus</label>
                </p>
            @endif
            <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
            <p class="bantu">PDF, JPG, atau PNG, maksimal 4 MB. Mis. scan lembar jawaban.</p>
            @error('lampiran') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field penuh {{ $errors->has('catatan') ? 'salah' : '' }}">
            <label for="catatan">Catatan (opsional)</label>
            <input type="text" id="catatan" name="catatan" value="{{ old('catatan', $nilai->catatan) }}">
            @error('catatan') <p class="galat">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="pratinjau" aria-live="polite">
        <span>Nilai akhir:</span> <b class="num" id="pvAkhir">–</b>
        <span>Predikat: <b id="pvPredikat" style="font-size: 1.2rem;">–</b></span>
        <span id="pvKet" class="muted"></span>
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Simpan nilai' }}</button>
        <a href="{{ route('nilai.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const bobot = @json(config('sekolah.bobot'));
        const predikat = @json(config('sekolah.predikat'));
        const el = (id) => document.getElementById(id);

        function hitung() {
            const t = parseFloat(el('tugas').value), u = parseFloat(el('uts').value), a = parseFloat(el('uas').value);
            if ([t, u, a].some(Number.isNaN)) {
                el('pvAkhir').textContent = '–'; el('pvPredikat').textContent = '–'; el('pvKet').textContent = '';
                return;
            }
            const akhir = (t * bobot.tugas + u * bobot.uts + a * bobot.uas) / 100;
            let huruf = 'E';
            for (const [h, batas] of Object.entries(predikat)) { if (akhir >= batas) { huruf = h; break; } }
            el('pvAkhir').textContent = akhir.toFixed(2).replace('.', ',');
            el('pvPredikat').textContent = huruf;

            const opsi = el('mata_pelajaran_id').selectedOptions[0];
            const kkm = opsi && opsi.dataset.kkm ? parseFloat(opsi.dataset.kkm) : null;
            el('pvKet').textContent = kkm === null ? '' : (akhir >= kkm ? 'Tuntas (KKM ' + kkm + ')' : 'Di bawah KKM ' + kkm + ', perlu remedial');
        }

        ['tugas', 'uts', 'uas', 'mata_pelajaran_id'].forEach((id) => el(id).addEventListener('input', hitung));
        el('mata_pelajaran_id').addEventListener('change', hitung);
        hitung();
    })();
</script>
@endpush
