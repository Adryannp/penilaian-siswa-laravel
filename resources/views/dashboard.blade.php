@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan semester {{ $semester }} tahun ajaran {{ $tahun }}.</p>
    </div>
    <div class="actions">
        <a href="{{ route('nilai.create') }}" class="btn btn-utama">Input nilai</a>
        <a href="{{ route('laporan.index') }}" class="btn">Laporan PDF</a>
    </div>
</div>

<section class="hero">
    <div class="hero-utama">
        <p>Rata-rata nilai akhir seluruh siswa</p>
        <div class="hero-angka num">{{ $rataUmum !== null ? number_format($rataUmum, 1, ',', '.') : '–' }}@if ($rataUmum !== null)<span class="hero-skala">/ 100</span>@endif</div>
        <div class="hero-catatan">
            <span><b>{{ $jumlahRemedial }}</b> nilai di bawah KKM</span>
            <span><b>{{ $total['nilai'] }}</b> nilai tercatat periode ini</span>
        </div>
    </div>
    <div class="ringkas">
        <div><b class="num">{{ $total['siswa'] }}</b><span>Siswa</span></div>
        <div><b class="num">{{ $total['kelas'] }}</b><span>Kelas</span></div>
        <div><b class="num">{{ $total['mapel'] }}</b><span>Mata pelajaran</span></div>
        <div><b class="num">{{ $predikat->get('A', 0) }}</b><span>Nilai berpredikat A</span></div>
    </div>
</section>

@if ($total['nilai'] === 0)
    <div class="panel"><div class="kosong">
        <strong>Belum ada nilai pada periode ini</strong>
        Mulai dengan menginput nilai agar grafik dan peringkat muncul di sini.
        <div style="margin-top: 1rem;"><a href="{{ route('nilai.create') }}" class="btn btn-utama">Input nilai pertama</a></div>
    </div></div>
@else
    <div class="grid-3">
        <section class="panel">
            <div class="panel-judul"><h2>Rata-Rata Nilai per Mata Pelajaran</h2></div>
            <div class="panel-isi"><div class="grafik"><canvas id="grafikMapel"></canvas></div></div>
        </section>
        <section class="panel">
            <div class="panel-judul"><h2>Distribusi Predikat Nilai</h2></div>
            <div class="panel-isi"><div class="grafik"><canvas id="grafikPredikat"></canvas></div></div>
        </section>
    </div>

    <div class="grid-2">
        <section class="panel">
            <div class="panel-judul"><h2>Rata-Rata Nilai per Kelas</h2></div>
            <div class="panel-isi"><div class="grafik pendek"><canvas id="grafikKelas"></canvas></div></div>
        </section>
        <section class="panel">
            <div class="panel-judul"><h2>Peringkat Nilai Tertinggi Siswa</h2></div>
            <div class="tabel-bungkus">
                <table class="tabel">
                    <thead><tr><th>Siswa</th><th>Kelas</th><th class="center">Rata-rata</th></tr></thead>
                    <tbody>
                    @foreach ($terbaik as $s)
                        <tr>
                            <td><a href="{{ route('siswa.show', $s) }}"><b>{{ $s->nama }}</b></a></td>
                            <td>{{ $s->kelas->nama }}</td>
                            <td class="center num"><b>{{ number_format($s->rata, 2, ',', '.') }}</b></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section class="panel">
        <div class="panel-judul">
            <h2>Perlu remedial</h2>
            <span class="muted small">{{ $jumlahRemedial }} nilai di bawah KKM, enam terendah ditampilkan</span>
        </div>
        @if ($remedial->isEmpty())
            <div class="kosong"><strong>Semua nilai sudah mencapai KKM</strong>Tidak ada siswa yang perlu remedial pada periode ini.</div>
        @else
            <div class="tabel-bungkus">
                <table class="tabel">
                    <thead><tr><th>Siswa</th><th>Kelas</th><th>Mata pelajaran</th><th class="center">KKM</th><th class="center">Nilai akhir</th></tr></thead>
                    <tbody>
                    @foreach ($remedial as $n)
                        <tr>
                            <td><a href="{{ route('siswa.show', $n->siswa) }}"><b>{{ $n->siswa->nama }}</b></a></td>
                            <td>{{ $n->siswa->kelas->nama }}</td>
                            <td>{{ $n->mapel->nama }}</td>
                            <td class="center num">{{ $n->mapel->kkm }}</td>
                            <td class="center num nilai-rendah">{{ number_format($n->nilai_akhir, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endif
@endsection

@if ($total['nilai'] > 0)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
    const chartText = () => isDark() ? '#cbd5e1' : '#4c6b64';
    const chartGrid = () => isDark() ? 'rgba(203, 213, 225, 0.16)' : 'rgba(15, 46, 40, 0.08)';
    const ringBorder = () => isDark() ? '#1e293b' : '#ffffff';

    Chart.defaults.font.family = '"Instrument Sans", system-ui, sans-serif';
    Chart.defaults.color = chartText();

    const bulat = (v) => Math.round(v * 10) / 10;
    const mapelLabel = @json($perMapel->pluck('nama')->values());
    const mapelRata = @json($perMapel->pluck('rata')->map(fn ($v) => round((float) $v, 1))->values());
    const kelasLabel = @json($perKelas->pluck('nama')->values());
    const kelasRata = @json($perKelas->pluck('rata')->map(fn ($v) => round((float) $v, 1))->values());
    const predikatLabel = @json($predikat->keys()->values());
    const predikatJumlah = @json($predikat->values());
    const warnaPredikat = { A: '#10b981', B: '#2563eb', C: '#f59e0b', D: '#dc2626', E: '#7f1d1d' };

    const chartMapel = new Chart(document.getElementById('grafikMapel'), {
        type: 'bar',
        data: { labels: mapelLabel, datasets: [{ label: 'Rata-rata', data: mapelRata, backgroundColor: '#0f766e', borderRadius: 6 }] },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: chartText() }, grid: { color: chartGrid() } },
                y: { min: 0, max: 100, ticks: { color: chartText() }, grid: { color: chartGrid() } },
            },
        },
    });

    const chartKelas = new Chart(document.getElementById('grafikKelas'), {
        type: 'bar',
        data: { labels: kelasLabel, datasets: [{ label: 'Rata-rata', data: kelasRata, backgroundColor: '#059669', borderRadius: 6 }] },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { min: 0, max: 100, ticks: { color: chartText() }, grid: { color: chartGrid() } },
                y: { ticks: { color: chartText() }, grid: { color: chartGrid() } },
            },
        },
    });

    const chartPredikat = new Chart(document.getElementById('grafikPredikat'), {
        type: 'doughnut',
        data: {
            labels: predikatLabel.map((p) => 'Predikat ' + p),
            datasets: [{ data: predikatJumlah, backgroundColor: predikatLabel.map((p) => warnaPredikat[p]), borderWidth: 2, borderColor: ringBorder() }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '58%',
            plugins: { legend: { position: 'bottom', labels: { color: chartText() } } },
        },
    });

    window.addEventListener('themechange', () => {
        const text = chartText();
        const grid = chartGrid();
        Chart.defaults.color = text;

        [chartMapel, chartKelas].forEach((c) => {
            if (c.options.scales?.x) {
                c.options.scales.x.ticks.color = text;
                c.options.scales.x.grid.color = grid;
            }
            if (c.options.scales?.y) {
                c.options.scales.y.ticks.color = text;
                c.options.scales.y.grid.color = grid;
            }
            c.update();
        });

        chartPredikat.data.datasets[0].borderColor = ringBorder();
        chartPredikat.options.plugins.legend.labels.color = text;
        chartPredikat.update();
    });
</script>
@endpush
@endif
