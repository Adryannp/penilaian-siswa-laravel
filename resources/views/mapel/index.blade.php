@extends('layouts.app')
@section('title', 'Mata pelajaran')

@section('content')
<div class="page-head">
    <div><h1>Mata pelajaran</h1><p>Daftar mata pelajaran dan KKM masing-masing.</p></div>
    <div class="actions"><a href="{{ route('mapel.create') }}" class="btn btn-utama">Tambah mata pelajaran</a></div>
</div>

<div class="panel">
    <form method="GET" action="{{ route('mapel.index') }}" class="filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode" aria-label="Cari mata pelajaran">
        <button class="btn btn-gelap" type="submit">Cari</button>
        @if (request()->filled('q')) <a href="{{ route('mapel.index') }}" class="btn">Reset</a> @endif
    </form>

    @if ($mapel->isEmpty())
        <div class="kosong"><strong>Tidak ada mata pelajaran</strong>Tambahkan yang baru atau ubah kata kunci.</div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead><tr><th>Kode</th><th>Nama</th><th class="center">KKM</th><th class="center">Jumlah nilai</th><th class="right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($mapel as $m)
                    <tr>
                        <td class="num">{{ $m->kode }}</td>
                        <td><b>{{ $m->nama }}</b></td>
                        <td class="center num">{{ $m->kkm }}</td>
                        <td class="center num">{{ $m->nilai_count }}</td>
                        <td class="right">
                            <div class="aksi">
                                <a href="{{ route('mapel.edit', $m) }}" class="btn btn-kecil btn-ubah">Ubah</a>
                                <form method="POST" action="{{ route('mapel.destroy', $m) }}" data-konfirmasi="Hapus mata pelajaran {{ $m->nama }}?">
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
        <div class="tabel-bawah">{{ $mapel->links() }}</div>
    @endif
</div>
@endsection
