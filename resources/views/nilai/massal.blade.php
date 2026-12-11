@extends('layouts.app')
@section('title', 'Input Nilai per Kelas')

@section('content')
<div class="page-head">
    <div>
        <h1>Input Nilai per Kelas</h1>
        <p>Pilih kelas, mata pelajaran, dan periode untuk mengisi nilai seluruh siswa sekaligus.</p>
    </div>
    <div class="actions">
        <a href="{{ route('nilai.index') }}" class="btn">Kembali ke daftar nilai</a>
    </div>
</div>

<div class="panel" style="margin-bottom: 1.25rem;">
    <form method="GET" action="{{ route('nilai.massal') }}" class="filter">
        <select name="kelas_id" aria-label="Pilih kelas" required>
            <option value="">Pilih kelas</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(($kelasDipilih?->id) === $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>

        <select name="mata_pelajaran_id" aria-label="Pilih mata pelajaran" required>
            <option value="">Pilih mata pelajaran</option>
            @foreach ($daftarMapel as $m)
                <option value="{{ $m->id }}" @selected(($mapelDipilih?->id) === $m->id)>{{ $m->nama }} (KKM {{ $m->kkm }})</option>
            @endforeach
        </select>

        <select name="semester" aria-label="Pilih semester" required>
            @foreach (\App\Models\Nilai::SEMESTER as $sm)
                <option value="{{ $sm }}" @selected($semester === $sm)>Semester {{ $sm }}</option>
            @endforeach
        </select>

        <input type="text"
               name="tahun_ajaran"
               value="{{ $tahunAjaran }}"
               placeholder="2026/2027"
               pattern="\d{4}/\d{4}"
               aria-label="Tahun ajaran"
               style="flex: 0 1 130px;"
               required>

        <button class="btn btn-gelap" type="submit">Tampilkan Siswa</button>
    </form>
</div>

@if (! $kelasDipilih || ! $mapelDipilih)
    <div class="panel">
        <div class="kosong">
            <strong>Pilih kelas dan mata pelajaran terlebih dahulu</strong>
            Daftar siswa akan muncul di sini untuk diisi nilai tugas, UTS, dan UAS sekaligus.
        </div>
    </div>
@elseif ($daftarSiswa->isEmpty())
    <div class="panel">
        <div class="kosong">
            <strong>Belum ada siswa di kelas {{ $kelasDipilih->nama }}</strong>
            Tambahkan siswa pada kelas tersebut terlebih dahulu.
        </div>
    </div>
@else
    <form method="POST" action="{{ route('nilai.massal.simpan') }}" class="panel" id="formMassal">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelasDipilih->id }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ $mapelDipilih->id }}">
        <input type="hidden" name="semester" value="{{ $semester }}">
        <input type="hidden" name="tahun_ajaran" value="{{ $tahunAjaran }}">

        <div class="panel-judul">
            <div>
                <h2>{{ $kelasDipilih->nama }} · {{ $mapelDipilih->nama }}</h2>
                <p class="muted small">
                    Semester {{ $semester }} {{ $tahunAjaran }} · KKM {{ $mapelDipilih->kkm }} ·
                    Bobot: Tugas {{ config('sekolah.bobot.tugas') }}% + UTS {{ config('sekolah.bobot.uts') }}% + UAS {{ config('sekolah.bobot.uas') }}%
                </p>
            </div>
            <span class="badge badge-netral">{{ $daftarSiswa->count() }} siswa</span>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th class="center" style="width: 52px;">No</th>
                        <th>Siswa</th>
                        <th class="center" style="width: 120px;">Tugas</th>
                        <th class="center" style="width: 120px;">UTS</th>
                        <th class="center" style="width: 120px;">UAS</th>
                        <th class="center" style="width: 110px;">Nilai Akhir</th>
                        <th class="center" style="width: 90px;">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($daftarSiswa as $s)
                    @php($lama = $nilaiTercatat->get($s->id))
                    @php($vTugas = old("nilai.{$s->id}.tugas", $lama ? (float) $lama->tugas : ''))
                    @php($vUts = old("nilai.{$s->id}.uts", $lama ? (float) $lama->uts : ''))
                    @php($vUas = old("nilai.{$s->id}.uas", $lama ? (float) $lama->uas : ''))
                    <tr data-massal-row data-kkm="{{ $mapelDipilih->kkm }}">
                        <td class="center num">{{ $loop->iteration }}</td>
                        <td>
                            <b>{{ $s->nama }}</b>
                            <div class="muted small num">NIS {{ $s->nis }}</div>
                        </td>
                        <td class="center">
                            <input type="number" name="nilai[{{ $s->id }}][tugas]" value="{{ $vTugas }}" min="0" max="100" step="0.01" data-komponen="tugas" aria-label="Tugas {{ $s->nama }}">
                            @error("nilai.{$s->id}.tugas") <p class="galat">{{ $message }}</p> @enderror
                        </td>
                        <td class="center">
                            <input type="number" name="nilai[{{ $s->id }}][uts]" value="{{ $vUts }}" min="0" max="100" step="0.01" data-komponen="uts" aria-label="UTS {{ $s->nama }}">
                            @error("nilai.{$s->id}.uts") <p class="galat">{{ $message }}</p> @enderror
                        </td>
                        <td class="center">
                            <input type="number" name="nilai[{{ $s->id }}][uas]" value="{{ $vUas }}" min="0" max="100" step="0.01" data-komponen="uas" aria-label="UAS {{ $s->nama }}">
                            @error("nilai.{$s->id}.uas") <p class="galat">{{ $message }}</p> @enderror
                        </td>
                        <td class="center num" data-akhir>
                            @if ($lama)
                                <b class="{{ $lama->tuntas ? '' : 'nilai-rendah' }}">{{ number_format($lama->nilai_akhir, 2, ',', '.') }}</b>
                            @else
                                <span class="muted">–</span>
                            @endif
                        </td>
                        <td class="center" data-predikat>
                            @if ($lama)
                                <span class="badge badge-{{ strtolower($lama->predikat) }}">{{ $lama->predikat }}</span>
                            @else
                                <span class="muted">–</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="panel-isi" style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <span class="muted small">Baris yang dikosongkan semua komponennya tidak akan mengubah data.</span>
            <div class="actions">
                <a href="{{ route('nilai.index') }}" class="btn">Batal</a>
                <button type="submit" class="btn btn-utama">Simpan Semua Nilai</button>
            </div>
        </div>
    </form>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const bobot = @json(config('sekolah.bobot'));
        const predikat = @json(config('sekolah.predikat'));

        document.querySelectorAll('[data-massal-row]').forEach((row) => {
            const kkm = parseFloat(row.dataset.kkm);
            const inpT = row.querySelector('[data-komponen="tugas"]');
            const inpUts = row.querySelector('[data-komponen="uts"]');
            const inpUas = row.querySelector('[data-komponen="uas"]');
            const outAkhir = row.querySelector('[data-akhir]');
            const outPred = row.querySelector('[data-predikat]');

            const hitung = () => {
                const t = parseFloat(inpT.value);
                const u1 = parseFloat(inpUts.value);
                const u2 = parseFloat(inpUas.value);

                if ([t, u1, u2].some(Number.isNaN)) {
                    outAkhir.innerHTML = '<span class="muted">–</span>';
                    outPred.innerHTML = '<span class="muted">–</span>';
                    return;
                }

                const akhir = Math.round(((t * bobot.tugas + u1 * bobot.uts + u2 * bobot.uas) / 100) * 100) / 100;
                let huruf = 'E';
                for (const [h, batas] of Object.entries(predikat)) {
                    if (akhir >= batas) {
                        huruf = h;
                        break;
                    }
                }

                const rendah = akhir < kkm ? 'nilai-rendah' : '';
                outAkhir.innerHTML = `<b class="${rendah}">${akhir.toFixed(2).replace('.', ',')}</b>`;
                outPred.innerHTML = `<span class="badge badge-${huruf.toLowerCase()}">${huruf}</span>`;
            };

            [inpT, inpUts, inpUas].forEach((inp) => inp.addEventListener('input', hitung));
        });
    })();
</script>
@endpush
