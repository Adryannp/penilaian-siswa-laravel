@extends('layouts.polos')
@section('title', 'Verifikasi rapor')

@section('content')
<div class="verif">
    <div class="panel">
        <div class="panel-isi">
            <span class="verif-tanda">Dokumen asli</span>
            <h1>Rapor ini tercatat di sistem</h1>
            <p class="muted" style="margin-top: .5rem;">{{ config('sekolah.nama') }} menerbitkan laporan hasil belajar ini. Data di bawah cocok dengan arsip.</p>

            <dl>
                <dt>Nama</dt><dd>{{ $siswa->nama }}</dd>
                <dt>NIS</dt><dd>{{ $siswa->nis }}</dd>
                <dt>Kelas</dt><dd>{{ $siswa->kelas->nama }}</dd>
                <dt>Periode</dt><dd>Semester {{ $semester }} {{ $tahun }}</dd>
                <dt>Mata pelajaran</dt><dd>{{ $jumlahMapel }}</dd>
                <dt>Rata-rata nilai</dt><dd>{{ $rata !== null ? number_format($rata, 2, ',', '.') : '-' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
