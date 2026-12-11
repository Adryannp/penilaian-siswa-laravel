@extends('layouts.app')
@section('title', 'Peringkat')

@section('content')
<div class="page-head">
    <div>
        <h1>Peringkat kelas</h1>
        <p>Urutan siswa berdasarkan rata-rata nilai akhir. Rata-rata yang sama berbagi peringkat.</p>
    </div>
</div>

<div class="panel">
    <form method="GET" action="{{ route('peringkat') }}" class="filter">
        <select name="kelas_id" aria-label="Kelas" onchange="this.form.submit()">
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected($kelasId === $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="semester" aria-label="Semester" onchange="this.form.submit()">
            @foreach (\App\Models\Nilai::SEMESTER as $sm)
                <option value="{{ $sm }}" @selected($semester === $sm)>Semester {{ $sm }}</option>
            @endforeach
        </select>
        <select name="tahun_ajaran" aria-label="Tahun ajaran" onchange="this.form.submit()">
            @foreach ($daftarTahun->push($tahun)->unique()->sortDesc()->values() as $t)
                <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
            @endforeach
        </select>
        <noscript><button class="btn btn-gelap" type="submit">Tampilkan</button></noscript>
    </form>

    @if ($peringkat->isEmpty())
        <div class="kosong"><strong>Belum ada nilai</strong>Tidak ada nilai untuk kelas dan periode ini.</div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead><tr><th class="center">Peringkat</th><th>Siswa</th><th class="center">NIS</th><th class="center">Mata pelajaran</th><th class="center">Rata-rata</th></tr></thead>
                <tbody>
                @foreach ($peringkat as $s)
                    <tr>
                        <td class="center num">@if ($s->rank <= 3)<span class="badge badge-c">{{ $s->rank }}</span>@else{{ $s->rank }}@endif</td>
                        <td><a href="{{ route('siswa.show', $s) }}"><b>{{ $s->nama }}</b></a></td>
                        <td class="center num">{{ $s->nis }}</td>
                        <td class="center num">{{ $s->jumlah_nilai }}</td>
                        <td class="center num"><b>{{ number_format($s->rata, 2, ',', '.') }}</b></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="tabel-bawah">
            <a class="btn btn-gelap" href="{{ route('laporan.kelas', ['kelas_id' => $kelasId, 'semester' => $semester, 'tahun_ajaran' => $tahun]) }}">Unduh rekap kelas PDF</a>
        </div>
    @endif
</div>
@endsection
