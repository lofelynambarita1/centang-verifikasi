<?php

namespace Database\Seeders;

use App\Support\HilirChecklist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HilirPrinsipSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prinsips')->where('ruang_lingkup', 'hilir')->delete();

        foreach (HilirChecklist::indicators() as $indicator) {
            DB::table('prinsips')->insert([
                'ruang_lingkup' => 'hilir',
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
