<section class="masuk-kiri">
    <div class="auth-brand">
        <img class="auth-logo" src="{{ asset('images/logo-sekolah.png') }}" alt="Logo {{ config('sekolah.nama') }}">
        <div class="auth-brand-text">
            <span>{{ config('app.name') }}</span>
            <small>{{ config('sekolah.nama') }}</small>
        </div>
    </div>

    <div class="auth-hero">
        <h1>Sistem Informasi Penilaian Siswa</h1>
        <p class="auth-subjudul">{{ config('sekolah.nama') }} &bull; {{ config('sekolah.alamat') }}</p>

        <ul class="auth-keunggulan">
            <li>
                <span class="auth-cek" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 10.5l3.5 3.5L15 7"/></svg>
                </span>
                <span>Pengelolaan Nilai Terpadu</span>
            </li>
            <li>
                <span class="auth-cek" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 10.5l3.5 3.5L15 7"/></svg>
                </span>
                <span>Perhitungan Predikat Otomatis</span>
            </li>
            <li>
                <span class="auth-cek" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 10.5l3.5 3.5L15 7"/></svg>
                </span>
                <span>Cetak Rapor &amp; Rekap PDF</span>
            </li>
        </ul>
    </div>

    <div class="auth-foot">
        <span>Tahun Ajaran {{ config('sekolah.tahun_ajaran') }} &middot; Semester {{ config('sekolah.semester') }}</span>
    </div>
</section>
