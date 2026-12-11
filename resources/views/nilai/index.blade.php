@extends('layouts.app')
@section('title', 'Nilai')

@section('content')
<div class="page-head">
    <div>
        <h1>Nilai</h1>
        <p>Nilai akhir dan predikat dihitung otomatis dari tugas, UTS, dan UAS.</p>
    </div>
    <div class="actions">
        <a href="{{ route('nilai.massal') }}" class="btn btn-ubah">Input Nilai per Kelas</a>
        <a href="{{ route('nilai.create') }}" class="btn btn-utama">Input nilai</a>
    </div>
</div>

<div class="panel">
    <form method="GET" action="{{ route('nilai.index') }}" class="filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS siswa" aria-label="Cari siswa">
        <select name="kelas_id" aria-label="Filter kelas" onchange="this.form.submit()">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="mapel_id" aria-label="Filter mata pelajaran" onchange="this.form.submit()">
            <option value="">Semua mapel</option>
            @foreach ($daftarMapel as $m)
                <option value="{{ $m->id }}" @selected(request('mapel_id') == $m->id)>{{ $m->nama }}</option>
            @endforeach
        </select>
        <select name="semester" aria-label="Filter semester" onchange="this.form.submit()">
            <option value="">Semua semester</option>
            @foreach (\App\Models\Nilai::SEMESTER as $sm)
                <option value="{{ $sm }}" @selected(request('semester') === $sm)>{{ $sm }}</option>
            @endforeach
        </select>
        <select name="tahun_ajaran" aria-label="Filter tahun ajaran" onchange="this.form.submit()">
            <option value="">Semua tahun ajaran</option>
            @foreach ($daftarTahun as $t)
                <option value="{{ $t }}" @selected(request('tahun_ajaran') === $t)>{{ $t }}</option>
            @endforeach
        </select>
        <button class="btn btn-gelap" type="submit">Cari</button>
        @if (request()->hasAny(['q', 'kelas_id', 'mapel_id', 'semester', 'tahun_ajaran']))
            <a href="{{ route('nilai.index') }}" class="btn">Reset</a>
        @endif
    </form>

    @if ($nilai->isEmpty())
        <div class="kosong">
            <strong>Tidak ada nilai yang cocok</strong>
            Ubah filter, atau input nilai baru.
        </div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Siswa</th><th>Mata pelajaran</th><th class="center">Periode</th>
                        <th class="center">Tugas</th><th class="center">UTS</th><th class="center">UAS</th>
                        <th class="center">Nilai akhir</th><th class="center">Predikat</th><th class="center">Lampiran</th><th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($nilai as $n)
                    <tr>
                        <td>
                            <a href="{{ route('siswa.show', $n->siswa) }}"><b>{{ $n->siswa->nama }}</b></a>
                            <div class="muted small">{{ $n->siswa->kelas->nama }}</div>
                        </td>
                        <td>{{ $n->mapel->nama }}</td>
                        <td class="center nowrap">{{ $n->semester }} {{ $n->tahun_ajaran }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->tugas, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->uts, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->uas, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num {{ $n->tuntas ? '' : 'nilai-rendah' }}"><b>{{ number_format($n->nilai_akhir, 2, ',', '.') }}</b></td>
                        <td class="center"><span class="badge badge-{{ strtolower($n->predikat) }}">{{ $n->predikat }}</span></td>
                        <td class="center">@if ($n->lampiran)<a href="{{ asset('storage/'.$n->lampiran) }}" target="_blank" rel="noopener">Buka</a>@else<span class="muted">-</span>@endif</td>
                        <td class="right">
                            <div class="aksi">
                                <a href="{{ route('nilai.edit', $n) }}" class="btn btn-kecil btn-ubah">Ubah</a>
                                <form method="POST" action="{{ route('nilai.destroy', $n) }}" data-konfirmasi="Hapus nilai {{ $n->mapel->nama }} milik {{ $n->siswa->nama }}?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="tabel-bawah">{{ $nilai->links() }}</div>
    @endif
</div>
@endsection
