<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login. Kata sandi keduanya: password
        User::create(['name' => 'Administrator', 'email' => 'admin@sekolah.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Ahmad Zaki', 'email' => 'guru@sekolah.test', 'password' => 'password', 'role' => 'guru']);

        $kelas = collect([
            ['nama' => 'X IPA 1', 'tingkat' => 'X', 'wali_kelas' => 'Rina Marlina, S.Pd'],
            ['nama' => 'X IPA 2', 'tingkat' => 'X', 'wali_kelas' => 'Budi Santoso, S.Pd'],
            ['nama' => 'XI IPS 1', 'tingkat' => 'XI', 'wali_kelas' => 'Siti Hartati, M.Pd'],
        ])->map(fn ($k) => Kelas::create($k));

        $mapel = collect([
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kkm' => 75],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'kkm' => 75],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'kkm' => 75],
            ['kode' => 'FIS', 'nama' => 'Fisika', 'kkm' => 72],
            ['kode' => 'SEJ', 'nama' => 'Sejarah', 'kkm' => 70],
            ['kode' => 'PJOK', 'nama' => 'Pendidikan Jasmani', 'kkm' => 75],
        ])->map(fn ($m) => MataPelajaran::create($m));

        $nama = [
            ['Aulia Rahma', 'P'], ['Fajar Pratama', 'L'], ['Nabila Putri', 'P'], ['Rizky Ramadhan', 'L'],
            ['Dinda Maharani', 'P'], ['Alif Hidayat', 'L'], ['Salsabila Azzahra', 'P'], ['Dimas Saputra', 'L'],
            ['Putri Anjani', 'P'], ['Muhammad Iqbal', 'L'], ['Citra Lestari', 'P'], ['Bayu Firmansyah', 'L'],
            ['Zahra Amelia', 'P'], ['Raka Wijaya', 'L'], ['Intan Permata', 'P'], ['Galih Nugroho', 'L'],
            ['Mutiara Sari', 'P'], ['Yoga Prakoso', 'L'], ['Wulan Kusuma', 'P'], ['Taufik Hidayah', 'L'],
            ['Nadia Safitri', 'P'], ['Hendra Gunawan', 'L'], ['Rahmi Fitria', 'P'], ['Andika Syahputra', 'L'],
        ];

        // Angka acak dibuat tetap agar data contoh sama di setiap komputer.
        mt_srand(2026);

        $periode = [['2025/2026', 'Genap'], ['2026/2027', 'Ganjil']];

        foreach ($nama as $i => [$namaSiswa, $jk]) {
            $siswa = Siswa::create([
                'kelas_id' => $kelas[intdiv($i, 8)]->id,
                'nis' => (string) (2026001 + $i),
                'nama' => $namaSiswa,
                'jenis_kelamin' => $jk,
                'tanggal_lahir' => sprintf('%d-%02d-%02d', 2009 + intdiv($i, 16), 1 + ($i % 12), 1 + ($i * 3 % 27)),
                'alamat' => 'Kota Padang, Sumatera Barat',
            ]);

            // Setiap siswa punya "kemampuan dasar" supaya nilainya tidak acak total.
            $dasar = mt_rand(66, 90);

            foreach ($periode as [$tahun, $semester]) {
                foreach ($mapel as $m) {
                    $skor = fn () => max(40, min(100, $dasar + mt_rand(-12, 10)));

                    Nilai::create([
                        'siswa_id' => $siswa->id,
                        'mata_pelajaran_id' => $m->id,
                        'semester' => $semester,
                        'tahun_ajaran' => $tahun,
                        'tugas' => $skor(),
                        'uts' => $skor(),
                        'uas' => $skor(),
                    ]);
                }
            }
        }
    }
}
