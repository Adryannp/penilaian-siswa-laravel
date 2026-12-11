<?php

namespace Tests\Unit;

use App\Models\Nilai;
use Tests\TestCase;

class NilaiTest extends TestCase
{
    public function test_nilai_akhir_dihitung_dengan_bobot_dari_config(): void
    {
        // 80*30% + 70*30% + 90*40% = 81
        $this->assertSame(81.0, Nilai::hitung(80, 70, 90));
    }

    public function test_predikat_mengikuti_batas_di_config(): void
    {
        $this->assertSame('A', Nilai::predikatDari(92));
        $this->assertSame('B', Nilai::predikatDari(81));
        $this->assertSame('C', Nilai::predikatDari(70));
        $this->assertSame('D', Nilai::predikatDari(65));
        $this->assertSame('E', Nilai::predikatDari(59.99));
    }
}
