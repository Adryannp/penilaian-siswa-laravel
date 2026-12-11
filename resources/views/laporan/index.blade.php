@extends('layouts.app')
@section('title', 'Laporan PDF')

@section('content')
<div class="page-head">
    <div>
        <h1>Laporan PDF</h1>
        <p>Unduh rapor per siswa atau rekap nilai satu kelas.</p>
    </div>
</div>

<div class="grid-2">
    <section class="panel">
        <div class="panel-judul"><h2>Rapor per siswa</h2></div>
        <form method="GET" class="panel-isi" id="formRapor" action="{{ url('/laporan/siswa') }}"
              onsubmit="this.action = '{{ url('/laporan/siswa') }}/' + this.elements['pilih_siswa'].value">
            <div class="stack">
                <div class="field">
                    <label for="pilih_siswa">Siswa</label>
                    <select id="pilih_siswa" name="pilih_siswa" required>
                        <option value="">Pilih siswa</option>
                        @foreach ($daftarSiswa->groupBy(fn ($s) => $s->kelas->nama) as $namaKelas => $kelompok)
                            <optgroup label="{{ $namaKelas }}">
                                @foreach ($kelompok as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="r_semester">Semester</label>
                        <select id="r_semester" name="semester">
                            @foreach (\App\Models\Nilai::SEMESTER as $sm)
                                <option value="{{ $sm }}" @selected(config('sekolah.semester') === $sm)>{{ $sm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="r_tahun">Tahun ajaran</label>
                        <input type="text" id="r_tahun" name="tahun_ajaran" list="daftarTahun" value="{{ config('sekolah.tahun_ajaran') }}" pattern="\d{4}/\d{4}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-gelap">Unduh rapor PDF</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-judul"><h2>Rekap nilai per kelas</h2></div>
        <form method="GET" class="panel-isi" action="{{ route('laporan.kelas') }}">
            <div class="stack">
                <div class="field">
                    <label for="k_kelas">Kelas</label>
                    <select id="k_kelas" name="kelas_id" required>
                        <option value="">Pilih kelas</option>
                        @foreach ($daftarKelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="k_semester">Semester</label>
                        <select id="k_semester" name="semester">
                            @foreach (\App\Models\Nilai::SEMESTER as $sm)
                                <option value="{{ $sm }}" @selected(config('sekolah.semester') === $sm)>{{ $sm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="k_tahun">Tahun ajaran</label>
                        <input type="text" id="k_tahun" name="tahun_ajaran" list="daftarTahun" value="{{ config('sekolah.tahun_ajaran') }}" pattern="\d{4}/\d{4}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-gelap">Unduh rekap PDF</button>
            </div>
        </form>
    </section>
</div>

<datalist id="daftarTahun">
    @foreach ($daftarTahun as $t)
        <option value="{{ $t }}">
    @endforeach
</datalist>
@endsection
