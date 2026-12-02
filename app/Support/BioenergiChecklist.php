<?php

namespace App\Support;

class BioenergiChecklist
{
    /**
     * Checklist Bioenergi Kelapa Sawit berdasarkan Permen ESDM Nomor 3 Tahun 2026.
     *
     * @return array<int, array{principle: int, principle_title: string, criteria: string, criteria_title: string, code: string, title: string, parameters: array<int, string>, verification_method: string}>
     */
    public static function indicators(): array
    {
        return [
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas',
                'code' => '1.1.1',
                'title' => 'Perusahaan Bioenergi memiliki akta pendirian perusahaan atau perubahannya',
                'parameters' => [
                    'a) Tersedia akta pendirian perusahaan atau perubahannya.',
                    'b) Kesesuaian nama Perusahaan Bioenergi.',
                    'c) Kesesuaian susunan pengurus.',
                    'd) Kesesuaian kegiatan Usaha Bioenergi Kelapa Sawit.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas',
                'code' => '1.1.2',
                'title' => 'Perusahaan Bioenergi memiliki perizinan berusaha sesuai dengan ketentuan peraturan perundang-undangan',
                'parameters' => [
                    'a) Memiliki dokumen perizinan berusaha beserta perubahannya yang masih berlaku.',
                    'b) Kesesuaian lingkup kegiatan Usaha Bioenergi Kelapa Sawit dengan KBLI:',
                    '   - Badan usaha bahan bakar nabati.',
                    '   - Badan usaha bahan bakar biogas.',
                    '   - Badan usaha bahan bakar biomassa.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas',
                'code' => '1.1.3',
                'title' => 'Perusahaan Bioenergi memiliki NPWP yang sesuai dengan objek wajib pajak',
                'parameters' => [
                    'Tersedia nomor pokok wajib pajak (NPWP) yang sesuai dengan objek wajib pajak.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.a',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.1.1',
                'title' => 'Perusahaan Bioenergi mampu membuktikan bahwa bahan baku yang diterima berasal dari sumber yang sah',
                'parameters' => [
                    'a) Tersedia dokumen penyediaan bahan baku yang berasal dari sumber yang sah:',
                    '   - Dokumen jual beli untuk usaha bahan bakar nabati.',
                    '   - Dokumen jual beli dan/atau dokumen kerja sama operasi yang meliputi penyediaan bahan baku untuk usaha biomassa dan usaha biogas.',
                    'b) Penyediaan bahan baku dilakukan pencatatan dengan baik.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.b',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.1.1.1',
                'title' => 'Model segregasi 100% bahan baku bersertifikat ISPO',
                'parameters' => [
                    'a) Tersedia daftar pemasok bahan baku yang bersertifikat ISPO.',
                    'b) Tersedia data atau laporan volume pasokan bahan baku.',
                    'c) Terdapat perhitungan neraca massa kebutuhan bahan baku.',
                    'd) Seluruh fasilitas pengolahan digunakan untuk bahan baku yang tersertifikasi ISPO.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.b',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.1.1.2',
                'title' => 'Model mass balance 10% sampai kurang dari 100% bahan baku bersertifikat ISPO',
                'parameters' => [
                    'a) Tersedia daftar pemasok bahan baku yang bersertifikat ISPO.',
                    'b) Tersedia daftar pemasok bahan baku yang belum memiliki sertifikat ISPO.',
                    'c) Tersedia data atau laporan volume pasokan bahan baku, baik yang sudah maupun yang belum memiliki sertifikat ISPO.',
                    'd) Terdapat perhitungan neraca massa kebutuhan bahan baku.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.b',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.1.1.3',
                'title' => 'Prosedur pelacakan bahan bersertifikat ISPO',
                'parameters' => [
                    'Tersedia dokumen prosedur pelacakan bahan bersertifikat ISPO yang sesuai dengan kondisi lapangan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.b',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.1.1.4',
                'title' => 'Prosedur produksi dan pengendalian mutu produksi',
                'parameters' => [
                    'a) Tersedia dokumen prosedur produksi yang minimal memuat diagram alir proses produksi.',
                    'b) Prosedur produksi memuat konversi bahan baku menjadi produk akhir.',
                    'c) Tersedia dokumen prosedur pengendalian mutu produksi dari bahan baku ke produk akhir.',
                    'd) Tersedia bukti pelaksanaan pengendalian mutu produksi.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.a',
                'criteria_title' => 'Aspek ekonomi',
                'code' => '3.1.1.1',
                'title' => 'Perusahaan Bioenergi memiliki laporan perhitungan produktivitas',
                'parameters' => [
                    'Tersedia dokumen perhitungan produktivitas tahunan (rasio output-input) yang minimal berisi:',
                    'a) Volume bioenergi yang diproduksi.',
                    'b) Volume bahan baku dan bahan penunjang yang digunakan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.a',
                'criteria_title' => 'Aspek ekonomi',
                'code' => '3.2.1',
                'title' => 'Perusahaan Bioenergi memiliki perhitungan net energy balance untuk memproduksi produk bioenergi',
                'parameters' => [
                    'a) Tersedia dokumen perhitungan net energy balance yang minimal berisi data energi input untuk memproduksi produk bioenergi:',
                    '   - Data penggunaan listrik.',
                    '   - Data penggunaan bahan bakar, misalnya minyak solar, batu bara, biomassa, dan lain-lain.',
                    'b) Data energi output berupa besaran bioenergi yang dihasilkan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.b',
                'criteria_title' => 'Aspek sosial',
                'code' => '3.1.1.1',
                'title' => 'Perusahaan Bioenergi memiliki sistem pengupahan sesuai dengan ketentuan peraturan perundang-undangan',
                'parameters' => [
                    'Tersedia dokumen kebijakan pengupahan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.b',
                'criteria_title' => 'Aspek sosial',
                'code' => '3.3.1',
                'title' => 'Perusahaan Bioenergi memiliki dokumen tanggung jawab sosial kemasyarakatan (corporate social responsibility)',
                'parameters' => [
                    'a) Tersedia kebijakan terkait tanggung jawab sosial kemasyarakatan (corporate social responsibility).',
                    'b) Tersedia dokumen perencanaan tanggung jawab sosial kemasyarakatan (corporate social responsibility).',
                    'c) Tersedia dokumen pelaporan pelaksanaan program tanggung jawab sosial kemasyarakatan (corporate social responsibility).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.b',
                'criteria_title' => 'Aspek sosial',
                'code' => '3.1.1.3',
                'title' => 'Perusahaan Bioenergi menerapkan sistem keselamatan dan kesehatan kerja',
                'parameters' => [
                    'a) Tersedia kebijakan keselamatan dan kesehatan kerja.',
                    'b) Tersedia dokumen sistem keselamatan dan kesehatan kerja.',
                    'c) Tersedia dokumen laporan internal penerapan sistem keselamatan dan kesehatan kerja.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1.c',
                'criteria_title' => 'Aspek lingkungan',
                'code' => '3.1.1',
                'title' => 'Perusahaan Bioenergi melakukan pengelolaan dan pemantauan lingkungan',
                'parameters' => [
                    'a) Tersedia kebijakan pengelolaan lingkungan.',
                    'b) Memiliki persetujuan lingkungan (AMDAL dan/atau UKL-UPL).',
                    'c) Tersedia dokumen pelaksanaan pengelolaan dan pemantauan lingkungan beserta bukti penyampaian kepada instansi yang berwenang secara berkala, misalnya logbook, catatan kegiatan pengelolaan limbah, dan laporan pemeriksaan internal.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
        ];
    }

    /** @return array<int, array{title: string, description: string}> */
    public static function items(): array
    {
        return array_map(fn (array $indicator): array => [
            'title' => $indicator['code'].' '.$indicator['title'],
            'description' => implode("\n", $indicator['parameters']),
        ], static::indicators());
    }

    /** @return array<int, string> */
    public static function principles(): array
    {
        return collect(static::indicators())
            ->mapWithKeys(fn (array $item): array => [$item['principle'] => $item['principle_title']])
            ->all();
    }

    /** @return array<string, array{title: string}> */
    public static function criteria(): array
    {
        return collect(static::indicators())
            ->mapWithKeys(fn (array $item): array => [$item['criteria'] => ['title' => $item['criteria_title']]])
            ->all();
    }

    /**
     * @return ?array{principle: int, principle_title: string, criteria: string, criteria_title: string, code: string, title: string, parameters: array<int, string>, verification_method: string}
     */
    public static function findIndicator(?string $title): ?array
    {
        if ($title === null) {
            return null;
        }

        $normalizedTitle = trim($title);

        foreach (static::indicators() as $indicator) {
            if ($normalizedTitle === $indicator['code'].' '.$indicator['title']) {
                return $indicator;
            }
        }

        foreach (static::indicators() as $indicator) {
            if (str_starts_with($normalizedTitle, $indicator['code'].' ')) {
                return $indicator;
            }
        }

        return null;
    }

    public static function criteriaCode(?string $title): ?string
    {
        return static::findIndicator($title)['criteria'] ?? null;
    }

    public static function verificationMethod(?string $title): ?string
    {
        return static::findIndicator($title)['verification_method'] ?? null;
    }
}
