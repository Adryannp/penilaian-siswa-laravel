@extends('layouts.app')
@section('title', 'Siswa')

@section('content')
<div class="page-head">
    <div>
        <h1>Siswa</h1>
        <p>Kelola data siswa dan buka riwayat nilainya.</p>
    </div>
    @if (auth()->user()->role === 'admin')
        <div class="actions"><a href="{{ route('siswa.create') }}" class="btn btn-utama">Tambah siswa</a></div>
    @endif
</div>

<div class="panel">
    <form method="GET" action="{{ route('siswa.index') }}" class="filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS" aria-label="Cari nama atau NIS">
        <select name="kelas_id" aria-label="Filter kelas" onchange="this.form.submit()">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-gelap" type="submit">Cari</button>
        @if (request()->hasAny(['q', 'kelas_id']))
            <a href="{{ route('siswa.index') }}" class="btn">Reset</a>
        @endif
    </form>

    @if ($siswa->isEmpty())
        <div class="kosong">
            <strong>Tidak ada siswa yang cocok</strong>
            Coba ubah kata kunci atau filter, atau tambahkan siswa baru.
        </div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr><th>Siswa</th><th class="center">NIS</th><th>Kelas</th><th class="center">Jenis kelamin</th><th class="right">Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($siswa as $s)
                    <tr>
                        <td>
                            <div class="orang">
                                @if ($s->foto_url)
                                    <img class="avatar" src="{{ $s->foto_url }}" alt="Foto {{ $s->nama }}">
                                @else
                                    <span class="avatar" aria-hidden="true">{{ $s->inisial }}</span>
                                @endif
                                <a href="{{ route('siswa.show', $s) }}"><b>{{ $s->nama }}</b></a>
                            </div>
                        </td>
                        <td class="center num">{{ $s->nis }}</td>
                        <td>{{ $s->kelas->nama }}</td>
                        <td class="center">{{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="right">
                            <div class="aksi">
                                <a href="{{ route('siswa.show', $s) }}" class="btn btn-kecil">Detail</a>
                                @if (auth()->user()->role === 'admin')
                                    <a href="{{ route('siswa.edit', $s) }}" class="btn btn-kecil btn-ubah">Ubah</a>
                                    <form method="POST" action="{{ route('siswa.destroy', $s) }}" data-konfirmasi="Hapus {{ $s->nama }} beserta seluruh nilainya?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="tabel-bawah">{{ $siswa->links() }}</div>
    @endif
</div>
@endsection
