<?php

namespace Tests\Feature;

use Database\Seeders\HuluPekebunPrinsipSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HuluPekebunPrinsipSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_hulu_pekebun_seeder_persists_all_scoped_indicators_and_preserves_other_scopes(): void
    {
        DB::table('prinsips')->insert([
            'principle_number' => 1,
            'principle_title' => 'PRINSIP HULU',
            'criteria_code' => '1.1',
            'criteria_title' => 'Kriteria Hulu',
            'indicator_code' => '1.1.1',
            'indicator_title' => 'Indikator Hulu',
            'parameters' => 'Parameter Hulu',
            'metode_verifikasi' => 'Tinjauan Dokumen',
            'ruang_lingkup' => 'hulu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->seed(HuluPekebunPrinsipSeeder::class);

        $this->assertSame(31, DB::table('prinsips')->where('ruang_lingkup', 'hulu_pekebun')->count());
        $this->assertSame(
            5,
            DB::table('prinsips')->where('ruang_lingkup', 'hulu_pekebun')->distinct()->count('principle_number'),
        );
        $this->assertSame(
            31,
            DB::table('prinsips')->where('ruang_lingkup', 'hulu_pekebun')->distinct()->count('indicator_code'),
        );
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu_pekebun',
            'indicator_code' => '1.2.1',
        ]);
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu_pekebun',
            'indicator_code' => '4.1.1',
        ]);
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu_pekebun',
            'indicator_code' => '1.1.1',
            'metode_verifikasi' => 'Tinjauan Dokumen, Wawancara, Observasi',
        ]);
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu_pekebun',
            'indicator_code' => '5.4.1',
            'parameters' => 'Tersedia dokumen hasil pelaksanaan peningkatan produksi, produktivitas, sumber daya manusia, dan/atau upaya peningkatan usaha kelapa sawit berkelanjutan lainnya.',
        ]);
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu',
            'indicator_code' => '1.1.1',
            'indicator_title' => 'Indikator Hulu',
        ]);
        $this->assertSame(
            31,
            DB::table('prinsips')
                ->where('ruang_lingkup', 'hulu_pekebun')
                ->where('metode_verifikasi', 'Tinjauan Dokumen, Wawancara, Observasi')
                ->count(),
        );
    }
}
