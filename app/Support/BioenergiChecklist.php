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
            ['principle' => 1, 'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN', 'criteria' => '1.1', 'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas', 'code' => '1.1.1', 'title' => 'Akta pendirian', 'parameters' => ['a. Akta pendirian dan perubahan terakhir.', 'b. Dokumen pengesahan badan usaha.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 1, 'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN', 'criteria' => '1.1', 'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas', 'code' => '1.1.2', 'title' => 'Perizinan berusaha dan KBLI', 'parameters' => ['a. Perizinan berusaha yang masih berlaku.', 'b. Kesesuaian KBLI dengan kegiatan usaha bioenergi.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 1, 'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN', 'criteria' => '1.1', 'criteria_title' => 'Perizinan berusaha untuk bahan bakar nabati, biomassa, dan/atau biogas', 'code' => '1.1.3', 'title' => 'NPWP', 'parameters' => ['a. NPWP badan usaha.', 'b. Kesesuaian identitas wajib pajak.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 2, 'principle_title' => 'KETERTELUSURAN', 'criteria' => '2.1.a', 'criteria_title' => 'Asal usul bahan baku', 'code' => '2.1.1', 'title' => 'Sumber bahan baku sah', 'parameters' => ['a. Dokumen asal usul bahan baku yang sah.', 'b. Rekaman penerimaan dan pemasok bahan baku.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 2, 'principle_title' => 'KETERTELUSURAN', 'criteria' => '2.1.b', 'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok', 'code' => '2.1.1.1', 'title' => 'Segregasi 100% ISPO', 'parameters' => ['a. Prosedur segregasi produk bersertifikat ISPO.', 'b. Rekaman pemisahan 100% bahan bersertifikat ISPO.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 2, 'principle_title' => 'KETERTELUSURAN', 'criteria' => '2.1.b', 'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok', 'code' => '2.1.1.2', 'title' => 'Mass balance 10%-<100% ISPO', 'parameters' => ['a. Rekaman perhitungan mass balance.', 'b. Rekonsiliasi bahan bersertifikat ISPO 10%-<100%.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 2, 'principle_title' => 'KETERTELUSURAN', 'criteria' => '2.1.b', 'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok', 'code' => '2.1.1.3', 'title' => 'Prosedur pelacakan bahan bersertifikat ISPO', 'parameters' => ['a. SOP pelacakan bahan bersertifikat ISPO.', 'b. Rekaman pelaksanaan pelacakan dari pemasok sampai produk.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 2, 'principle_title' => 'KETERTELUSURAN', 'criteria' => '2.1.b', 'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok', 'code' => '2.1.1.4', 'title' => 'Prosedur produksi dan pengendalian mutu produksi', 'parameters' => ['a. Prosedur produksi bioenergi.', 'b. Rekaman pengendalian mutu produksi.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.a', 'criteria_title' => 'Aspek ekonomi', 'code' => '3.1.1.1', 'title' => 'Laporan perhitungan produktivitas', 'parameters' => ['a. Laporan produktivitas bahan baku dan produk.', 'b. Rekaman evaluasi produktivitas.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.a', 'criteria_title' => 'Aspek ekonomi', 'code' => '3.2.1', 'title' => 'Perhitungan net energy balance', 'parameters' => ['a. Perhitungan net energy balance.', 'b. Data energi masuk, energi proses, dan energi produk.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.b', 'criteria_title' => 'Aspek sosial', 'code' => '3.1.1.2', 'title' => 'Sistem pengupahan', 'parameters' => ['a. Sistem dan daftar pengupahan pekerja.', 'b. Bukti pembayaran upah sesuai ketentuan.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.b', 'criteria_title' => 'Aspek sosial', 'code' => '3.3.1', 'title' => 'Dokumen CSR', 'parameters' => ['a. Kebijakan dan program CSR.', 'b. Rekaman pelaksanaan serta evaluasi CSR.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.b', 'criteria_title' => 'Aspek sosial', 'code' => '3.1.1.3', 'title' => 'Sistem K3', 'parameters' => ['a. Kebijakan dan prosedur K3.', 'b. Rekaman pelatihan, inspeksi, dan evaluasi K3.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
            ['principle' => 3, 'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN', 'criteria' => '3.1.c', 'criteria_title' => 'Aspek lingkungan', 'code' => '3.1.1', 'title' => 'Pengelolaan dan pemantauan lingkungan, AMDAL, dan/atau UKL-UPL', 'parameters' => ['a. Dokumen AMDAL dan/atau UKL-UPL.', 'b. Rencana dan rekaman pengelolaan serta pemantauan lingkungan.', 'c. Tindak lanjut hasil pemantauan lingkungan.'], 'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi'],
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
