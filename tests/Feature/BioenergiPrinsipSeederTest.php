<?php

namespace Tests\Feature;

use Database\Seeders\BioenergiPrinsipSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BioenergiPrinsipSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_bioenergi_seeder_persists_complete_scoped_indicators_without_removing_hulu_data(): void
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

        $this->seed(BioenergiPrinsipSeeder::class);

        $this->assertSame(
            14,
            DB::table('prinsips')->where('ruang_lingkup', 'bioenergi')->count(),
        );
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'hulu',
            'indicator_code' => '1.1.1',
            'indicator_title' => 'Indikator Hulu',
        ]);
        $this->assertDatabaseHas('prinsips', [
            'ruang_lingkup' => 'bioenergi',
            'indicator_code' => '1.1.1',
            'parameters' => implode("\n", [
                'a) Tersedia akta pendirian perusahaan atau perubahannya.',
                'b) Kesesuaian nama Perusahaan Bioenergi.',
                'c) Kesesuaian susunan pengurus.',
                'd) Kesesuaian kegiatan Usaha Bioenergi Kelapa Sawit.',
            ]),
            'metode_verifikasi' => 'Tinjauan Dokumen, Wawancara, Observasi',
        ]);
        $this->assertSame(
            14,
            DB::table('prinsips')
                ->where('ruang_lingkup', 'bioenergi')
                ->where('metode_verifikasi', 'Tinjauan Dokumen, Wawancara, Observasi')
                ->count(),
        );
    }
}
