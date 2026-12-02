<?php

namespace Database\Seeders;

use App\Support\BioenergiChecklist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BioenergiPrinsipSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prinsips')->where('ruang_lingkup', 'bioenergi')->delete();

        foreach (BioenergiChecklist::indicators() as $indicator) {
            DB::table('prinsips')->insert([
                'ruang_lingkup' => 'bioenergi',
                'principle_number' => $indicator['principle'],
                'principle_title' => $indicator['principle_title'],
                'criteria_code' => $indicator['criteria'],
                'criteria_title' => $indicator['criteria_title'],
                'indicator_code' => $indicator['code'],
                'indicator_title' => $indicator['title'],
                'parameters' => implode("\n", $indicator['parameters']),
                'metode_verifikasi' => $indicator['verification_method'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
