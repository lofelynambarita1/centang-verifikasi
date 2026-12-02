<?php

namespace Database\Seeders;

use App\Support\BioenergiChecklist;
use App\Support\HilirChecklist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HilirPrinsipSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prinsips')->whereIn('ruang_lingkup', ['hilir', 'bioenergi'])->delete();

        foreach ([
            'hilir' => HilirChecklist::indicators(),
            'bioenergi' => BioenergiChecklist::indicators(),
        ] as $scope => $indicators) {
            foreach ($indicators as $indicator) {
                DB::table('prinsips')->insert([
                    'ruang_lingkup' => $scope,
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
}
