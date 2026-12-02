<?php

namespace App\Support;

use App\Models\Audit;

class HuluPekebunChecklist
{
    /**
     * Checklist Pekebun berdasarkan Peraturan Menteri Pertanian Nomor 33 Tahun 2025.
     *
     * @return array<int, array{principle: int, principle_title: string, criteria: string, criteria_title: string, code: string, title: string, parameters: array<int, string>, verification_method: string}>
     */
    public static function indicators(): array
    {
        $principles = [
            1 => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
            2 => 'PRAKTIK PERKEBUNAN YANG BAIK',
            3 => 'PENGELOLAAN LINGKUNGAN HIDUP, SUMBER DAYA ALAM, DAN KEANEKARAGAMAN HAYATI',
            4 => 'TRANSPARANSI',
            5 => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
        ];
        $criteria = [
            '1.1' => 'Legalitas Lahan',
            '1.2' => 'Sengketa Lahan dan Sengketa Lainnya',
            '1.3' => 'Pendaftaran Usaha Perkebunan',
            '1.4' => 'Izin Lingkungan atau Persetujuan Lingkungan',
            '2.1' => 'Organisasi Kelembagaan Pekebun',
            '2.2' => 'Perencanaan Perkebunan',
            '2.3' => 'Pembukaan dan Pengolahan Lahan',
            '2.4' => 'Perbenihan',
            '2.5' => 'Penanaman pada Lahan Mineral dan/atau Lahan Gambut',
            '2.6' => 'Pemeliharaan Tanaman',
            '2.7' => 'Pengendalian Organisme Pengganggu Tumbuhan (OPT)',
            '2.8' => 'Pemanenan',
            '2.9' => 'Pengangkutan TBS',
            '3.1' => 'Pelaksanaan Izin Lingkungan atau Persetujuan Lingkungan',
            '3.2' => 'Pencegahan dan Penanggulangan Kebakaran Lahan',
            '3.3' => 'Pelestarian Keanekaragaman Hayati',
            '4.1' => 'Ketertelusuran TBS',
            '4.2' => 'Informasi dan Realisasi Harga Penjualan TBS',
            '4.3' => 'Penyediaan Data dan Informasi',
            '5.1' => 'Mekanisme Audit Internal',
            '5.2' => 'Hasil Audit Internal dan Perbaikan',
            '5.3' => 'Rencana Peningkatan Usaha Berkelanjutan',
            '5.4' => 'Hasil Pelaksanaan Rencana',
        ];
        $indicators = [
            [
                'principle' => 1,
                'criteria' => '1.1',
                'code' => '1.1.1',
                'title' => 'Pekebun memiliki bukti hak atas tanah atau penguasaan fisik bidang tanah',
                'parameters' => [
                    'Tersedia dokumen hak atas tanah atau bukti penguasaan fisik bidang tanah atau dasar penguasaan atas tanah, seperti HGU, SHM, akta jual beli tanah, girik, surat penguasaan fisik bidang tanah, atau bukti kepemilikan lainnya yang dikeluarkan oleh instansi berwenang sesuai peraturan perundang-undangan.',
                    'Nama yang tertera pada dokumen hak atas tanah sesuai dengan nama pekebun yang disertifikasi.',
                    'Jika terdapat jual beli, waris, atau kegiatan lain yang menyebabkan peralihan kepemilikan lahan, tersedia bukti peralihan hak atas tanah seperti kuitansi jual beli atau surat keterangan dari desa.',
                    'Lokasi pada dokumen hak atas tanah sesuai dengan lokasi kebun yang diusahakan dan Rencana Tata Ruang Wilayah (RTRW).',
                    'Lokasi tidak tumpang tindih dengan perizinan lain yang lebih dahulu memiliki alas hak tanah.',
                ],
            ],
            [
                'principle' => 1,
                'criteria' => '1.2',
                'code' => '1.2.1',
                'title' => 'Pekebun menyelesaikan sengketa lahan dan sengketa lainnya di dalam arealnya',
                'parameters' => [
                    'Tersedia hasil identifikasi areal sengketa dalam bentuk peta lahan atau sketsa yang menjadi sengketa.',
                    'Tersedia dokumen kesepakatan penyelesaian sengketa yang telah dilaporkan kepada instansi terkait beserta tanda terimanya.',
                ],
            ],
            [
                'principle' => 1,
                'criteria' => '1.3',
                'code' => '1.3.1',
                'title' => 'Pekebun memiliki Surat Tanda Daftar Usaha Perkebunan untuk Budi Daya (STDB)',
                'parameters' => [
                    'Tersedia STDB yang diterbitkan oleh instansi terkait. Untuk kelompok pekebun, tersedia STDB seluruh anggota kelompok.',
                    'Informasi pada STDB sesuai dengan data pekebun yang disertifikasi dan paling sedikit mencakup nama pekebun, lokasi kebun, luas lahan berdasarkan hak atas tanah, luas operasional, minimal tiga titik koordinat yang membentuk poligon, dan komoditas.',
                ],
            ],
            [
                'principle' => 1,
                'criteria' => '1.4',
                'code' => '1.4.1',
                'title' => 'Pekebun memiliki Surat Pernyataan Kesanggupan Pengelolaan dan Pemantauan Lingkungan (SPPL)',
                'parameters' => [
                    'Tersedia SPPL yang diterbitkan oleh instansi terkait. Untuk kelompok pekebun, tersedia SPPL seluruh anggota kelompok.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.1',
                'code' => '2.1.1',
                'title' => 'Kelembagaan pekebun memiliki dokumen kelembagaan yang diketahui pejabat berwenang',
                'parameters' => [
                    'Tersedia dokumen profil kelembagaan pekebun serta Anggaran Dasar (AD) dan Anggaran Rumah Tangga (ART).',
                    'Kelompok pekebun dan gabungan kelompok pekebun terdaftar di Simluhtan.',
                    'Pekebun berbadan hukum memiliki akta pendirian dari notaris, surat keputusan badan hukum, NIB, dan NPWP.',
                    'Tersedia daftar anggota kelembagaan pekebun paling sedikit 20 orang atau disesuaikan dengan kondisi lingkungan dan masyarakatnya.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.2',
                'code' => '2.2.1',
                'title' => 'Pekebun memiliki dokumen rencana kegiatan operasional',
                'parameters' => [
                    'Tersedia rencana kegiatan operasional yang mencakup kebutuhan sarana produksi, perkiraan produksi, pemeliharaan tanaman, pengendalian OPT, panen, pengangkutan TBS, pemeliharaan terasering, drainase, jalan produksi, dan rencana peremajaan bila diperlukan.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.3',
                'code' => '2.3.1',
                'title' => 'Pekebun menerapkan pembukaan lahan baru dan operasional perkebunan tanpa bakar',
                'parameters' => [
                    'Tersedia laporan tertulis kepada kepala desa atau sebutan lain dan kepala dinas kabupaten/kota sebelum kegiatan pembukaan atau pengolahan lahan.',
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pembukaan lahan tanpa bakar sesuai ketentuan peraturan perundang-undangan.',
                    'Tersedia dokumen atau rekaman implementasi kegiatan pembukaan lahan tanpa bakar.',
                    'Tersedia dokumentasi atau rekaman kegiatan penyiapan lahan.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.4',
                'code' => '2.4.1',
                'title' => 'Pekebun menggunakan benih dari produsen yang memiliki IUPB',
                'parameters' => [
                    'Produsen benih memiliki izin usaha produksi benih (IUPB) dari instansi berwenang dan diakui oleh Kementerian Pertanian.',
                    'Tersedia surat keterangan penggunaan benih yang diterbitkan oleh instansi berwenang.',
                    'Tersedia rekaman penggunaan benih sesuai standar yang telah dilepas oleh Pemerintah.',
                    'Tersedia rekaman asal benih yang dapat disediakan oleh perusahaan yang bermitra dengan pekebun swadaya.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.4',
                'code' => '2.4.2',
                'title' => 'Pekebun memiliki catatan asal benih',
                'parameters' => [
                    'Tersedia dokumen atau catatan perbenihan berupa Sertifikat Mutu Benih (SMB) serta catatan penerimaan dan penanaman benih.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.5',
                'code' => '2.5.1',
                'title' => 'Pekebun menerapkan penanaman pada lahan mineral sesuai Good Agriculture Practices (GAP)',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja penanaman pada lahan mineral sesuai GAP.',
                    'SOP penanaman mengatur jumlah tanaman dan jarak tanam sesuai kondisi lapangan serta pembuatan terasering untuk lahan miring.',
                    'Tersedia rekaman penanaman sesuai SOP, petunjuk teknis, atau instruksi kerja.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.5',
                'code' => '2.5.2',
                'title' => 'Pekebun menerapkan penanaman pada lahan gambut sesuai ketentuan',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja penanaman pada lahan gambut sesuai GAP dan ketentuan yang berlaku.',
                    'Tersedia dokumen rekaman penanaman pada lahan gambut.',
                    'Tersedia dokumen yang menunjukkan lapisan tanah mineral di bawah gambut bukan pasir kuarsa atau tanah sulfat masam dan lahan gambut memiliki tingkat kematangan matang (saprik).',
                    'Proporsi areal lahan dengan ketebalan gambut kurang dari 3 meter minimal 70% dari luas areal yang diusahakan.',
                    'Tersedia dokumen pengaturan jumlah tanaman dan jarak tanam sesuai kondisi lapangan dan praktik budi daya perkebunan terbaik.',
                    'Tersedia dokumen keberadaan tanaman penutup tanah.',
                    'Tersedia dokumen pengaturan tinggi air tanah antara 60–80 cm dengan pembuatan tata air kebun (saluran cacing) untuk menghambat emisi CO2 dari lahan gambut.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.6',
                'code' => '2.6.1',
                'title' => 'Pekebun memelihara tanaman sesuai GAP',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pemeliharaan tanaman yang mencakup sanitasi kebun, pemupukan, penyemprotan, pemeliharaan piringan, pemangkasan (pruning), dan pemeliharaan tanaman penutup tanah (cover crop).',
                    'Tersedia dokumen implementasi pemeliharaan tanaman sesuai GAP.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.7',
                'code' => '2.7.1',
                'title' => 'Pekebun mengendalikan OPT dan menerapkan Pengendalian Hama Terpadu (PHT)',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pengamatan dan pengendalian OPT sesuai PHT.',
                    'Tersedia dokumen pestisida yang digunakan sesuai ketentuan yang berlaku.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.7',
                'code' => '2.7.2',
                'title' => 'Pekebun memiliki sarana pengendalian OPT dan tenaga pengendali yang terlatih',
                'parameters' => [
                    'Tersedia sarana pengendalian OPT sesuai petunjuk teknis.',
                    'Pekebun atau tenaga pengendali telah mengikuti pelatihan pengendalian OPT, dibuktikan dengan sertifikat.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.7',
                'code' => '2.7.3',
                'title' => 'Pekebun memiliki mekanisme dan dokumen penanganan limbah pestisida',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja penanganan limbah pestisida.',
                    'Tersedia rekaman implementasi penanganan limbah pestisida.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.8',
                'code' => '2.8.1',
                'title' => 'Pekebun memiliki mekanisme pemanenan kelapa sawit',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pemanenan dan kriteria TBS matang panen sesuai pedoman budi daya kelapa sawit.',
                    'Tersedia dokumen implementasi pemanenan sesuai ketentuan dan pedoman budi daya kelapa sawit.',
                ],
            ],
            [
                'principle' => 2,
                'criteria' => '2.9',
                'code' => '2.9.1',
                'title' => 'Pekebun mengangkut TBS secara efektif dan efisien untuk menghindari restan dan penurunan mutu',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pengangkutan TBS ke Tempat Pengumpulan Hasil (TPH).',
                    'Tersedia dokumen implementasi pengangkutan TBS dari TPH sampai ke Pabrik Pengolahan Kelapa Sawit (PKS) sesuai SOP atau instruksi kerja.',
                    'Tersedia rekaman yang menunjukkan mutu TBS tetap baik meskipun terdapat jarak antara kebun dan pabrik pengolahan.',
                ],
            ],
            [
                'principle' => 3,
                'criteria' => '3.1',
                'code' => '3.1.1',
                'title' => 'Pekebun memiliki mekanisme pengelolaan lingkungan',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pengelolaan lingkungan.',
                ],
            ],
            [
                'principle' => 3,
                'criteria' => '3.1',
                'code' => '3.1.2',
                'title' => 'Pekebun memiliki laporan pelaksanaan penerapan SPPL',
                'parameters' => [
                    'Tersedia laporan pelaksanaan penerapan SPPL dan bukti penyampaian laporan kepada instansi terkait.',
                ],
            ],
            [
                'principle' => 3,
                'criteria' => '3.2',
                'code' => '3.2.1',
                'title' => 'Pekebun melakukan pencegahan dan penanggulangan kebakaran bersama masyarakat dan instansi terkait',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pencegahan dan penanggulangan kebakaran.',
                    'Tersedia dokumen informasi areal rawan kebakaran.',
                    'Tersedia peralatan untuk mencegah dan menanggulangi kebakaran.',
                    'Tersedia dokumen implementasi simulasi tanggap darurat kebakaran secara periodik.',
                ],
            ],
            [
                'principle' => 3,
                'criteria' => '3.3',
                'code' => '3.3.1',
                'title' => 'Pekebun mengidentifikasi dan melindungi satwa serta tumbuhan di lokasi kebun dan sekitarnya',
                'parameters' => [
                    'Tersedia hasil identifikasi satwa dan tumbuhan di lokasi kebun dan sekitarnya.',
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja perlindungan satwa dan tumbuhan langka yang teridentifikasi di lokasi kebun dan sekitarnya.',
                    'Tidak terdapat satwa langka yang ditangkap atau dipelihara oleh pekebun atau pekerja pekebun, sesuai peraturan yang berlaku.',
                ],
            ],
            [
                'principle' => 3,
                'criteria' => '3.3',
                'code' => '3.3.2',
                'title' => 'Pekebun memiliki catatan keberadaan satwa dan tumbuhan di kebun dan sekitarnya',
                'parameters' => [
                    'Tersedia daftar satwa dan tumbuhan langka yang ditemukan di areal kebun dan sekitarnya.',
                ],
            ],
            [
                'principle' => 4,
                'criteria' => '4.1',
                'code' => '4.1.1',
                'title' => 'Pekebun memiliki catatan penjualan TBS seluruh anggota',
                'parameters' => [
                    'Tersedia catatan penjualan TBS seluruh anggota kelembagaan pekebun yang paling sedikit mencakup nama, asal kebun, dan volume TBS.',
                ],
            ],
            [
                'principle' => 4,
                'criteria' => '4.2',
                'code' => '4.2.1',
                'title' => 'Pekebun memiliki informasi harga TBS terkini untuk setiap tujuan penjualan',
                'parameters' => [
                    'Tersedia informasi harga acuan TBS dari Pemerintah atau kesepakatan harga sesuai perjanjian kerja sama.',
                ],
            ],
            [
                'principle' => 4,
                'criteria' => '4.2',
                'code' => '4.2.2',
                'title' => 'Pekebun memiliki dokumen realisasi penjualan TBS dan bukti pembayaran',
                'parameters' => [
                    'Tersedia catatan realisasi harga penjualan TBS.',
                    'Tersedia bukti pembayaran TBS oleh kelembagaan pekebun kepada pekebun.',
                ],
            ],
            [
                'principle' => 4,
                'criteria' => '4.3',
                'code' => '4.3.1',
                'title' => 'Pekebun memiliki mekanisme pelayanan informasi',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja pelayanan informasi internal dan eksternal.',
                ],
            ],
            [
                'principle' => 4,
                'criteria' => '4.3',
                'code' => '4.3.2',
                'title' => 'Pekebun memiliki dokumen implementasi pelayanan informasi',
                'parameters' => [
                    'Tersedia dokumen pelaksanaan pelayanan informasi internal dan eksternal.',
                ],
            ],
            [
                'principle' => 5,
                'criteria' => '5.1',
                'code' => '5.1.1',
                'title' => 'Kelembagaan pekebun memiliki mekanisme audit internal',
                'parameters' => [
                    'Tersedia SOP, petunjuk teknis, atau instruksi kerja audit internal yang disepakati oleh kelembagaan pekebun.',
                ],
            ],
            [
                'principle' => 5,
                'criteria' => '5.2',
                'code' => '5.2.1',
                'title' => 'Pekebun memiliki hasil audit internal ICS dan laporan perbaikan',
                'parameters' => [
                    'Tersedia rekaman hasil penilaian audit internal untuk mengidentifikasi pemenuhan penerapan ISPO.',
                    'Tersedia laporan perbaikan atas ketidaksesuaian hasil audit internal.',
                ],
            ],
            [
                'principle' => 5,
                'criteria' => '5.3',
                'code' => '5.3.1',
                'title' => 'Pekebun memiliki rencana peningkatan usaha kelapa sawit berkelanjutan',
                'parameters' => [
                    'Tersedia rencana peningkatan produksi, produktivitas, sumber daya manusia, dan/atau upaya peningkatan usaha kelapa sawit berkelanjutan lainnya.',
                ],
            ],
            [
                'principle' => 5,
                'criteria' => '5.4',
                'code' => '5.4.1',
                'title' => 'Pekebun memiliki dokumen hasil pelaksanaan rencana peningkatan usaha',
                'parameters' => [
                    'Tersedia dokumen hasil pelaksanaan peningkatan produksi, produktivitas, sumber daya manusia, dan/atau upaya peningkatan usaha kelapa sawit berkelanjutan lainnya.',
                ],
            ],
        ];

        return array_map(fn (array $indicator): array => $indicator + [
            'principle_title' => $principles[$indicator['principle']],
            'criteria_title' => $criteria[$indicator['criteria']],
            'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
        ], $indicators);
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
        return [
            1 => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
            2 => 'PRAKTIK PERKEBUNAN YANG BAIK',
            3 => 'PENGELOLAAN LINGKUNGAN HIDUP, SUMBER DAYA ALAM, DAN KEANEKARAGAMAN HAYATI',
            4 => 'TRANSPARANSI',
            5 => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
        ];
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

    public static function replaceItems(Audit $audit): void
    {
        $items = static::items();

        if ($items === []) {
            return;
        }

        $audit->items()->delete();
        $audit->items()->createMany(collect($items)
            ->map(fn (array $item, int $position): array => $item + ['sort_order' => $position, 'status' => 'pending'])
            ->values()
            ->all());
        $audit->update(['status' => 'in_progress']);
    }
}
