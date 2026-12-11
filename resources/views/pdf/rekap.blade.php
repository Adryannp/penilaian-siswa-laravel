<!DOCTYPE html>
<html lang="id">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Rekap {{ $kelas->nama }}</title>
<style>
    @@page { margin: 30px 36px; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #0f2e28; }
    h1 { font-size: 16px; margin: 0; }
    .kop { border-bottom: 3px solid #0b4f43; padding-bottom: 8px; margin-bottom: 12px; }
    .kop-tabel { width: 100%; border-collapse: collapse; }
    .kop-tabel td { vertical-align: middle; border: 0 !important; padding: 0 !important; }
    .kop-logo { width: 50px; height: 50px; object-fit: contain; display: block; background: transparent; border: 0; padding: 0; }
    .kop .sekolah { color: #0b4f43; font-size: 11px; font-weight: bold; margin-bottom: 2px; }
    .kop .periode { color: #4c6b64; font-size: 11px; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #0b4f43; color: #fff; padding: 6px 4px; text-align: center; font-size: 9px; }
    td { border-bottom: 1px solid #cce5df; padding: 5px 4px; }
    .tengah { text-align: center; }
    .kiri { text-align: left !important; }
    .rendah { color: #d64545; font-weight: bold; }
    .catatan { margin-top: 10px; color: #4c6b64; font-size: 9px; }
    .ttd { margin-top: 22px; }
    .ttd td { border: 0 !important; padding: 0 !important; vertical-align: top; }
</style>
</head>
<body>

@php($kkm = $daftarMapel->pluck('kkm', 'id'))
@php($logoPath = public_path('images/logo-sekolah.png'))
@php($logoSrc = file_exists($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : asset('images/logo-sekolah.png'))

<div class="kop">
    <table class="kop-tabel">
        <tr>
            <td style="width: 58px;">
                <img class="kop-logo" src="{{ $logoSrc }}" alt="Logo {{ config('sekolah.nama') }}">
            </td>
            <td>
                <div class="sekolah">{{ config('sekolah.nama') }} &bull; {{ config('sekolah.alamat') }}</div>
                <h1>Rekapitulasi Nilai Akhir Kelas {{ $kelas->nama }}</h1>
                <div class="periode">Semester {{ $semester }} · Tahun Ajaran {{ $tahun }} · Wali kelas: {{ $kelas->wali_kelas ?? '-' }}</div>
            </td>
        </tr>
    </table>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 24px;">No</th>
            <th class="kiri">Nama siswa</th>
            <th style="width: 60px;">NIS</th>
            @foreach ($daftarMapel as $m)
                <th>{{ $m->kode }}</th>
            @endforeach
            <th style="width: 52px;">Rata-rata</th>
            <th style="width: 44px;">Peringkat</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($peringkat as $s)
        <tr>
            <td class="tengah">{{ $loop->iteration }}</td>
            <td>{{ $s->nama }}</td>
            <td class="tengah">{{ $s->nis }}</td>
            @foreach ($daftarMapel as $m)
                @php($n = $matriks[$s->id][$m->id] ?? null)
                @if ($n)
                    <td class="tengah {{ $n->nilai_akhir < $kkm[$m->id] ? 'rendah' : '' }}">{{ number_format($n->nilai_akhir, 1, ',', '.') }}</td>
                @else
                    <td class="tengah">-</td>
                @endif
            @endforeach
            <td class="tengah"><b>{{ number_format($s->rata, 2, ',', '.') }}</b></td>
            <td class="tengah">{{ $s->rank }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="catatan">
    Nilai berwarna merah berada di bawah KKM mata pelajaran.
    Kode: @foreach ($daftarMapel as $m){{ $m->kode }} = {{ $m->nama }} (KKM {{ $m->kkm }}){{ $loop->last ? '' : '; ' }}@endforeach.
    Dicetak pada {{ $tanggal }}.
</div>

<table class="ttd">
    <tr>
        <td style="width: 65%;"></td>
        <td class="tengah">
            {{ config('sekolah.alamat') }}, {{ $tanggal }}<br>
            Wali Kelas,
            <br><br><br><br>
            <b><u>{{ $kelas->wali_kelas ?? '-' }}</u></b>
        </td>
    </tr>
</table>

</body>
</html>
