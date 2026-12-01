<?php

namespace Database\Seeders;

use App\Support\HilirChecklist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HilirPrinsipSeeder extends Seeder
{
    public function run(): void
    {
        foreach (HilirChecklist::indicators() as $indicator) {
            DB::table('prinsips')->updateOrInsert(
                ['ruang_lingkup' => 'hilir', 'indicator_code' => $indicator['code'], 'indicator_title' => $indicator['title']],
                [
                    'principle_number' => $indicator['principle'],
                    'principle_title' => $indicator['principle_title'],
                    'criteria_code' => $indicator['criteria'],
                    'criteria_title' => $indicator['criteria_title'],
                    'parameters' => implode("\n", $indicator['parameters']),
                    'metode_verifikasi' => 'Tinjauan Dokumen, Wawancara, Observasi',
                    'updated_at' => now(),
                    'created_at' => now(),
                ],
            );
        }
    }
}
