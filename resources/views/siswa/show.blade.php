@extends('layouts.app')
@section('title', $siswa->nama)

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $siswa->nama }}</h1>
        <p>{{ $siswa->kelas->nama }} · NIS {{ $siswa->nis }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('nilai.create', ['siswa_id' => $siswa->id]) }}" class="btn btn-utama">Tambah nilai</a>
        @if ($nilai->isNotEmpty())
            <a href="{{ route('laporan.siswa', [$siswa, 'semester' => $semester, 'tahun_ajaran' => $tahun]) }}" class="btn btn-gelap">Unduh rapor PDF</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-ubah">Ubah data</a>
        @endif
    </div>
</div>

<section class="panel" style="margin-bottom: 1.25rem;">
    <div class="profil">
        @if ($siswa->foto_url)
            <img class="foto" src="{{ $siswa->foto_url }}" alt="Foto {{ $siswa->nama }}">
        @else
            <span class="avatar avatar-besar" aria-hidden="true">{{ $siswa->inisial }}</span>
        @endif
        <dl>
            <div><dt>Kelas</dt><dd>{{ $siswa->kelas->nama }}</dd></div>
            <div><dt>Wali kelas</dt><dd>{{ $siswa->kelas->wali_kelas ?? '-' }}</dd></div>
            <div><dt>Jenis kelamin</dt><dd>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
            <div><dt>Tanggal lahir</dt><dd>{{ $siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</dd></div>
            <div><dt>Alamat</dt><dd>{{ $siswa->alamat ?? '-' }}</dd></div>
        </dl>
    </div>
</section>

@if ($periodeTersedia->isEmpty())
    <div class="panel"><div class="kosong">
        <strong>Belum ada nilai</strong>
        Tambahkan nilai pertama untuk siswa ini.
        <div style="margin-top: 1rem;"><a href="{{ route('nilai.create', ['siswa_id' => $siswa->id]) }}" class="btn btn-utama">Tambah nilai</a></div>
    </div></div>
@else
    <section class="panel" style="margin-bottom: 1.25rem;">
        <div class="panel-judul">
            <h2>Nilai per mata pelajaran</h2>
            <form method="GET" action="{{ route('siswa.show', $siswa) }}">
                <select name="periode" aria-label="Pilih periode" onchange="this.form.submit()">
                    @foreach ($periodeTersedia as $p)
                        <option value="{{ $p['nilai'] }}" @selected($p['nilai'] === $dipilih)>{{ $p['label'] }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Mata pelajaran</th><th class="center">KKM</th><th class="center">Tugas</th><th class="center">UTS</th>
                        <th class="center">UAS</th><th class="center">Nilai akhir</th><th class="center">Predikat</th><th class="center">Keterangan</th><th class="center">Lampiran</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($nilai as $n)
                    <tr>
                        <td><b>{{ $n->mapel->nama }}</b></td>
                        <td class="center num">{{ $n->mapel->kkm }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->tugas, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->uts, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num">{{ rtrim(rtrim(number_format($n->uas, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="center num {{ $n->tuntas ? '' : 'nilai-rendah' }}"><b>{{ number_format($n->nilai_akhir, 2, ',', '.') }}</b></td>
                        <td class="center"><span class="badge badge-{{ strtolower($n->predikat) }}">{{ $n->predikat }}</span></td>
                        <td class="center">@if ($n->tuntas)<span class="tuntas">Tuntas</span>@else<span class="nilai-rendah">Remedial</span>@endif</td>
                        <td class="center">@if ($n->lampiran)<a href="{{ asset('storage/'.$n->lampiran) }}" target="_blank" rel="noopener">Buka</a>@else<span class="muted">-</span>@endif</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="tabel-bawah"><b>Rata-rata:</b> <span class="num">{{ number_format($nilai->avg('nilai_akhir'), 2, ',', '.') }}</span></div>
    </section>

    <div class="grid-2">
        <section class="panel">
            <div class="panel-judul"><h2>Nilai akhir dibanding KKM</h2></div>
            <div class="panel-isi"><div class="grafik pendek"><canvas id="grafikNilai"></canvas></div></div>
        </section>
        <section class="panel">
            <div class="panel-judul"><h2>Perkembangan rata-rata antar semester</h2></div>
            <div class="panel-isi"><div class="grafik pendek"><canvas id="grafikTren"></canvas></div></div>
        </section>
    </div>
@endif
@endsection

@if ($periodeTersedia->isNotEmpty())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
    const chartText = () => isDark() ? '#cbd5e1' : '#4c6b64';
    const chartGrid = () => isDark() ? 'rgba(203, 213, 225, 0.16)' : 'rgba(15, 46, 40, 0.08)';

    Chart.defaults.font.family = '"Instrument Sans", system-ui, sans-serif';
    Chart.defaults.color = chartText();

    const mapel = @json($nilai->map(fn ($n) => $n->mapel->nama)->values());
    const akhir = @json($nilai->map(fn ($n) => (float) $n->nilai_akhir)->values());
    const kkm = @json($nilai->map(fn ($n) => $n->mapel->kkm)->values());

    const chartNilai = new Chart(document.getElementById('grafikNilai'), {
        data: {
            labels: mapel,
            datasets: [
                { type: 'bar', label: 'Nilai akhir', data: akhir, borderRadius: 6,
                  backgroundColor: akhir.map((v, i) => v >= kkm[i] ? '#148f77' : '#d64545') },
                { type: 'line', label: 'KKM', data: kkm, borderColor: '#f59e0b', borderDash: [6, 4], pointRadius: 3, backgroundColor: '#f59e0b' },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                x: { ticks: { color: chartText() }, grid: { color: chartGrid() } },
                y: { min: 0, max: 100, ticks: { color: chartText() }, grid: { color: chartGrid() } },
            },
            plugins: { legend: { position: 'bottom', labels: { color: chartText() } } },
        },
    });

    const chartTren = new Chart(document.getElementById('grafikTren'), {
        type: 'line',
        data: {
            labels: @json($tren->map(fn ($t) => $t->semester.' '.$t->tahun_ajaran)->values()),
            datasets: [{ label: 'Rata-rata', data: @json($tren->map(fn ($t) => round((float) $t->rata, 2))->values()),
                         borderColor: '#148f77', backgroundColor: '#148f77', tension: 0.25, pointRadius: 4 }],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                x: { ticks: { color: chartText() }, grid: { color: chartGrid() } },
                y: { min: 0, max: 100, ticks: { color: chartText() }, grid: { color: chartGrid() } },
            },
            plugins: { legend: { display: false } },
        },
    });

    window.addEventListener('themechange', () => {
        const text = chartText();
        const grid = chartGrid();
        Chart.defaults.color = text;
        [chartNilai, chartTren].forEach((c) => {
            if (c.options.scales?.x) {
                c.options.scales.x.ticks.color = text;
                c.options.scales.x.grid.color = grid;
            }
            if (c.options.scales?.y) {
                c.options.scales.y.ticks.color = text;
                c.options.scales.y.grid.color = grid;
            }
            if (c.options.plugins?.legend?.labels) {
                c.options.plugins.legend.labels.color = text;
            }
            c.update();
        });
    });
</script>
@endpush
@endif
