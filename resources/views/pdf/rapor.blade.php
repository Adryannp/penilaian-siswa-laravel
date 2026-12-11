<!DOCTYPE html>
<html lang="id">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Rapor {{ $siswa->nama }}</title>
<style>
    @@page { margin: 36px 42px; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #0f2e28; }
    h1 { font-size: 17px; margin: 0; }
    .kop { border-bottom: 3px solid #0b4f43; padding-bottom: 8px; margin-bottom: 14px; }
    .kop-tabel { width: 100%; border-collapse: collapse; }
    .kop-tabel td { vertical-align: middle; border: 0; padding: 0; }
    .kop-logo { width: 54px; height: 54px; object-fit: contain; display: block; background: transparent; border: 0; padding: 0; }
    .kop .sekolah { font-size: 12px; font-weight: bold; color: #0b4f43; margin-bottom: 2px; }
    .kop .periode { margin-top: 3px; color: #4c6b64; }
    table { width: 100%; border-collapse: collapse; }
    .identitas td { padding: 3px 0; vertical-align: top; }
    .identitas .label { width: 95px; color: #4c6b64; }
    .foto { width: 80px; height: 100px; border: 1px solid #cce5df; }
    .nilai { margin-top: 14px; }
    .nilai th { background: #0b4f43; color: #fff; padding: 6px 5px; font-size: 10px; text-align: center; }
    .nilai td { border-bottom: 1px solid #cce5df; padding: 6px 5px; }
    .kiri { text-align: left !important; }
    .tengah { text-align: center; }
    .kanan { text-align: right; }
    .rendah { color: #d64545; font-weight: bold; }
    .ringkasan { margin-top: 12px; background: #eef7f5; border: 1px solid #cce5df; }
    .ringkasan td { padding: 8px 10px; }
    .ringkasan b { font-size: 14px; }
    .ttd { margin-top: 26px; }
    .ttd td { vertical-align: top; }
    .qr { width: 84px; height: 84px; }
    .kecil { font-size: 9px; color: #4c6b64; }
</style>
</head>
<body>

@php($logoPath = public_path('images/logo-sekolah.png'))
@php($logoSrc = file_exists($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : asset('images/logo-sekolah.png'))

<div class="kop">
    <table class="kop-tabel">
        <tr>
            <td style="width: 62px;">
                <img class="kop-logo" src="{{ $logoSrc }}" alt="Logo {{ config('sekolah.nama') }}">
            </td>
            <td>
                <div class="sekolah">{{ config('sekolah.nama') }} &bull; {{ config('sekolah.alamat') }}</div>
                <h1>Laporan Hasil Belajar Siswa</h1>
                <div class="periode">Semester {{ $semester }} · Tahun Ajaran {{ $tahun }}</div>
            </td>
        </tr>
    </table>
</div>

<table class="identitas">
    <tr>
        <td>
            <table>
                <tr><td class="label">Nama</td><td>: <b>{{ $siswa->nama }}</b></td></tr>
                <tr><td class="label">NIS</td><td>: {{ $siswa->nis }}</td></tr>
                <tr><td class="label">Kelas</td><td>: {{ $siswa->kelas->nama }}</td></tr>
                <tr><td class="label">Jenis kelamin</td><td>: {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><td class="label">Wali kelas</td><td>: {{ $siswa->kelas->wali_kelas ?? '-' }}</td></tr>
            </table>
        </td>
        <td style="width: 90px; text-align: right;">
            @if ($foto)
                <img class="foto" src="{{ $foto }}" alt="Foto siswa">
            @endif
        </td>
    </tr>
</table>

<table class="nilai">
    <thead>
        <tr>
            <th style="width: 24px;">No</th>
            <th class="kiri">Mata pelajaran</th>
            <th style="width: 34px;">KKM</th>
            <th style="width: 38px;">Tugas</th>
            <th style="width: 34px;">UTS</th>
            <th style="width: 34px;">UAS</th>
            <th style="width: 48px;">Nilai akhir</th>
            <th style="width: 44px;">Predikat</th>
            <th style="width: 58px;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($nilai as $n)
        <tr>
            <td class="tengah">{{ $loop->iteration }}</td>
            <td>{{ $n->mapel->nama }}</td>
            <td class="tengah">{{ $n->mapel->kkm }}</td>
            <td class="tengah">{{ rtrim(rtrim(number_format($n->tugas, 2, ',', '.'), '0'), ',') }}</td>
            <td class="tengah">{{ rtrim(rtrim(number_format($n->uts, 2, ',', '.'), '0'), ',') }}</td>
            <td class="tengah">{{ rtrim(rtrim(number_format($n->uas, 2, ',', '.'), '0'), ',') }}</td>
            <td class="tengah {{ $n->tuntas ? '' : 'rendah' }}"><b>{{ number_format($n->nilai_akhir, 2, ',', '.') }}</b></td>
            <td class="tengah">{{ $n->predikat }}</td>
            <td class="tengah {{ $n->tuntas ? '' : 'rendah' }}">{{ $n->tuntas ? 'Tuntas' : 'Remedial' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<table class="ringkasan">
    <tr>
        <td>Rata-rata nilai akhir<br><b>{{ number_format($rata, 2, ',', '.') }}</b></td>
        <td>Peringkat di kelas<br><b>{{ $rank ?? '-' }}</b>@if ($rank) <span class="kecil">dari {{ $jumlahSiswa }} siswa</span>@endif</td>
        <td>Mata pelajaran<br><b>{{ $nilai->count() }}</b> <span class="kecil">({{ $jumlahRemedial }} perlu remedial)</span></td>
    </tr>
</table>

<table class="ttd">
    <tr>
        <td style="width: 55%;">
            @if ($qr)
                <img class="qr" src="{{ $qr }}" alt="QR verifikasi">
                <div class="kecil" style="margin-top: 3px;">Pindai untuk memeriksa keaslian dokumen ini.</div>
            @endif
        </td>
        <td class="tengah">
            {{ config('sekolah.alamat') }}, {{ $tanggal }}<br>
            Wali Kelas,
            <br><br><br><br>
            <b><u>{{ $siswa->kelas->wali_kelas ?? '-' }}</u></b>
        </td>
    </tr>
</table>

</body>
</html>
