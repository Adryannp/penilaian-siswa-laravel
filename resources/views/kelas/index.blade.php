@extends('layouts.app')
@section('title', 'Kelas')

@section('content')
<div class="page-head">
    <div><h1>Kelas</h1><p>Data master kelas dan wali kelas.</p></div>
    <div class="actions"><a href="{{ route('kelas.create') }}" class="btn btn-utama">Tambah kelas</a></div>
</div>

<div class="panel">
    <form method="GET" action="{{ route('kelas.index') }}" class="filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kelas atau wali kelas" aria-label="Cari kelas">
        <button class="btn btn-gelap" type="submit">Cari</button>
        @if (request()->filled('q')) <a href="{{ route('kelas.index') }}" class="btn">Reset</a> @endif
    </form>

    @if ($kelas->isEmpty())
        <div class="kosong"><strong>Tidak ada kelas</strong>Tambahkan kelas baru atau ubah kata kunci.</div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead><tr><th>Kelas</th><th class="center">Tingkat</th><th>Wali kelas</th><th class="center">Jumlah siswa</th><th class="right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($kelas as $k)
                    <tr>
                        <td><b>{{ $k->nama }}</b></td>
                        <td class="center">{{ $k->tingkat }}</td>
                        <td>{{ $k->wali_kelas ?? '-' }}</td>
                        <td class="center num">{{ $k->siswa_count }}</td>
                        <td class="right">
                            <div class="aksi">
                                <a href="{{ route('siswa.index', ['kelas_id' => $k->id]) }}" class="btn btn-kecil">Lihat siswa</a>
                                <a href="{{ route('kelas.edit', $k) }}" class="btn btn-kecil btn-ubah">Ubah</a>
                                <form method="POST" action="{{ route('kelas.destroy', $k) }}" data-konfirmasi="Hapus kelas {{ $k->nama }}?">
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
        <div class="tabel-bawah">{{ $kelas->links() }}</div>
    @endif
</div>
@endsection
