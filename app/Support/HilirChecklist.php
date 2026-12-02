<?php

namespace App\Support;

class HilirChecklist
{
    /**
     * Checklist Industri Hilir Kelapa Sawit berdasarkan Peraturan Menteri Perindustrian
     * Republik Indonesia Nomor 38 Tahun 2025 tentang Sertifikasi Kelapa Sawit
     * Berkelanjutan Indonesia Terhadap Industri Hilir Kelapa Sawit.
     *
     * @return array<int, array{principle: int, principle_title: string, criteria: string, criteria_title: string, code: string, title: string, parameters: array<int, string>, verification_method: string}>
     */
    public static function indicators(): array
    {
        return [
            // PRINSIP 1: KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Aspek Legalitas',
                'code' => '1.1.1',
                'title' => 'Memiliki akta pendirian dengan kegiatan usaha Industri Hilir Kelapa Sawit yang sesuai dengan produk industrinya.',
                'parameters' => [
                    'a) Tersedia akta pendirian perusahaan atau perubahannya.',
                    'b) Kesesuaian nama perusahaan dan kegiatan usaha yang sesuai dengan kegiatan Perusahaan Industri Hilir Kelapa Sawit.',
                ],
                'verification_method' => 'Tinjauan Dokumen',
            ],
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Aspek Legalitas',
                'code' => '1.1.2',
                'title' => 'a. Memiliki perizinan berusaha dengan lingkup kegiatan usaha industri Hilir Kelapa Sawit dengan nomor KBLI yang sesuai dengan produk industrinya.',
                'parameters' => [
                    'a) Tersedia nomor perizinan berusaha berbasis risiko di bidang Industri Hilir Kelapa Sawit.',
                    'b) Kesesuaian lingkup kegiatan usaha Industri Hilir Kelapa Sawit dengan nomor KBLI yang sesuai dengan produk industrinya.',
                ],
                'verification_method' => 'Tinjauan Dokumen',
            ],
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Aspek Legalitas',
                'code' => '1.1.2',
                'title' => 'b. Memiliki NPWP yang sesuai dengan lokasi Perusahaan Industri Hilir Kelapa Sawit berada.',
                'parameters' => [
                    'a) Tersedia nomor NPWP yang sesuai objek wajib pajak.',
                    'b) Kesesuaian alamat yang tercantum pada NPWP dengan alamat lokasi Perusahaan Industri Hilir Kelapa Sawit.',
                ],
                'verification_method' => 'Tinjauan Dokumen',
            ],
            [
                'principle' => 1,
                'principle_title' => 'KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN',
                'criteria' => '1.1',
                'criteria_title' => 'Aspek Legalitas',
                'code' => '1.1.2',
                'title' => 'c. Memiliki sertifikat Merek atau Tanda Daftar Merek dengan kelas merek yang sesuai dengan produk industrinya (bagi Industri Hilir Kelapa Sawit yang relevan).',
                'parameters' => [
                    'a) Tersedia sertifikat merek atau tanda daftar merek.',
                    'b) Kesesuaian pemilik sertifikat merek dengan nama Perusahaan Industri Hilir Kelapa Sawit atau nama pemilik Perusahaan Industri Hilir Kelapa Sawit.',
                    'c) Kesesuaian kelas merek dengan produk dari Perusahaan Industri Hilir Kelapa Sawit.',
                ],
                'verification_method' => 'Tinjauan Dokumen',
            ],

            // PRINSIP 2: KETERTELUSURAN
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.a',
                'criteria_title' => 'Sertifikat ISPO untuk kegiatan Usaha Perkebunan Kelapa Sawit',
                'code' => '2.1.a.1',
                'title' => 'Memiliki sertifikat ISPO untuk kegiatan Usaha Perkebunan Kelapa Sawit',
                'parameters' => [
                    'a) Tersedia sertifikat ISPO untuk kegiatan Usaha Perkebunan Kelapa Sawit yang masih aktif/ berlaku.',
                    'b) Sertifikat ISPO diterbitkan oleh LS ISPO yang terakreditasi KAN.',
                    'c) Kesesuaian nama dan alamat Perusahaan Industri pada sertifikat ISPO.',
                    'd) Tersedianya dokumen pendukung yang membuktikan integrasi Perusahaan Industri dengan Usaha Perkebunan.',
                    'e) Ruang lingkup sertifikat ISPO memuat kegiatan Usaha Perkebunan yang sesuai dengan aktivitas Perusahaan Industri.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.1.b',
                'criteria_title' => 'Sertifikat ISPO dari pemasok bahan baku yang merupakan Perusahaan Industri Hilir Kelapa Sawit',
                'code' => '2.1.b.1',
                'title' => 'Memiliki sertifikat ISPO dari pemasok bahan baku yang merupakan Perusahaan Industri Hilir Kelapa Sawit',
                'parameters' => [
                    'a) Tersedia sertifikat ISPO dari pemasok bahan baku yang merupakan Perusahaan Industri Hilir Kelapa Sawit yang masih aktif/ berlaku.',
                    'b) Sertifikat ISPO diterbitkan oleh LS ISPO yang terakreditasi KAN.',
                    'c) Kesesuaian nama dan alamat pemasok pada Sertifikat ISPO dengan daftar pemasok bahan baku.',
                    'd) Tersedianya dokumen perjanjian atau kontrak kerja sama dengan pemasok yang mencantumkan kewajiban kepemilikan sertifikat ISPO.',
                    'e) Tersedianya bukti verifikasi atau pengecekan berkala terhadap status keaktifan sertifikat ISPO milik pemasok.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.2',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.2.1',
                'title' => 'Penggunaan bahan baku bersertifikat ISPO dan bahan baku tanpa sertifikat ISPO untuk model rantai pasok keseimbangan massa',
                'parameters' => [
                    'Memenuhi besaran persentase model rantai pasok keseimbangan massa paling sedikit 20% (dua puluh persen).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.2',
                'criteria_title' => 'Pemenuhan model ketertelusuran rantai pasok',
                'code' => '2.2.2',
                'title' => 'Penggunaan bahan baku bersertifikat ISPO untuk model rantai pasok segregasi',
                'parameters' => [
                    'Memenuhi besaran persentase model rantai pasok segregasi sebesar 100% (seratus persen).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.1',
                'title' => 'Memiliki daftar bahan baku, bahan tambahan dan/atau bahan penolong berbasis produk turunan kelapa sawit',
                'parameters' => [
                    'a) Tersedianya daftar bahan baku, bahan tambahan dan/atau bahan penolong berbasis produk turunan kelapa sawit.',
                    'b) Kesesuaian daftar bahan baku dengan data produksi produk hilir.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.2',
                'title' => 'Memiliki daftar pemasok bahan baku berbasis produk turunan kelapa sawit',
                'parameters' => [
                    'a) Tersedianya daftar pemasok bahan baku berbasis produk turunan kelapa sawit.',
                    'b) Kesesuaian daftar pemasok berbasis produk turunan kelapa sawit dengan data pembelian.',
                    'c) Tersedianya evaluasi pemasok bahan baku (laporan atau laporan evaluasi).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.3',
                'title' => 'Memiliki prosedur terkait kontrol pembelian bahan baku.',
                'parameters' => [
                    'a) Tersedianya prosedur terkait kontrol pembelian bahan baku.',
                    'b) Tersedianya persyaratan kepemilikan sertifikat ISPO untuk pemasok bahan baku yang berupa turunan kelapa sawit.',
                    'c) Tersedianya persyaratan certificate of analysis (CoA) bahan baku yang berupa turunan kelapa sawit.',
                    'd) Tersedianya mekanisme evaluasi dan seleksi pemasok secara berkala.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.4',
                'title' => 'Memiliki prosedur terkait penyimpanan bahan baku',
                'parameters' => [
                    'a) Tersedianya prosedur terkait penyimpanan bahan baku.',
                    'b) Tersedianya bukti pelaksanaan pemantauan kondisi penyimpanan dalam kegiatan preservasi bahan baku.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.5',
                'title' => 'Memiliki prosedur pemeriksaan kualitas bahan baku',
                'parameters' => [
                    'a) Tersedianya prosedur pemeriksaan kualitas bahan baku.',
                    'b) Tersedianya bukti pelaksanaan pemeriksaan kualitas bahan baku.',
                    'c) Tersedianya rekaman tindak lanjut terhadap bahan baku yang tidak memenuhi spesifikasi (jika ada).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.3',
                'criteria_title' => 'Asal usul bahan baku',
                'code' => '2.3.6',
                'title' => 'Memiliki prosedur penanganan bahan baku yang tidak sesuai',
                'parameters' => [
                    'a) Tersedianya prosedur penanganan bahan baku yang tidak sesuai.',
                    'b) Tersedianya bukti pelaksanaan prosedur, termasuk catatan identifikasi, pemisahan, terhadap bahan baku yang tidak sesuai.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.4',
                'criteria_title' => 'Komposisi bahan baku dan/atau bahan penolong yang digunakan untuk produk yang dihasilkan',
                'code' => '2.4.1',
                'title' => 'Memiliki komposisi penggunaan bahan baku bersertifikat ISPO dan bahan baku tanpa sertifikat ISPO untuk model rantai pasok keseimbangan massa',
                'parameters' => [
                    'a) Tersedianya komposisi penggunaan bahan baku bersertifikat ISPO dan bahan baku tanpa sertifikat ISPO untuk model rantai pasok keseimbangan massa.',
                    'b) Tersedianya metode atau perhitungan keseimbangan massa yang terdokumentasi.',
                    'c) Tersedianya catatan penggunaan aktual bahan baku ISPO dan non-ISPO secara periodik.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.4',
                'criteria_title' => 'Komposisi bahan baku dan/atau bahan penolong yang digunakan untuk produk yang dihasilkan',
                'code' => '2.4.2',
                'title' => 'Memiliki prosedur penerimaan bahan baku bersertifikat ISPO untuk model rantai pasok segregasi',
                'parameters' => [
                    'a) Tersedianya prosedur penerimaan bahan baku bersertifikat ISPO untuk model rantai pasok segregasi.',
                    'b) Tersedianya bukti pelaksanaan pemisahan bahan baku dalam proses penerimaan, penyimpanan, dan pencampuran.',
                    'c) Tersedianya mekanisme pencatatan atau pelabelan bahan baku ISPO dan non-ISPO secara jelas dan terdokumentasi.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.4',
                'criteria_title' => 'Komposisi bahan baku dan/atau bahan penolong yang digunakan untuk produk yang dihasilkan',
                'code' => '2.4.3',
                'title' => 'Memiliki prosedur pelacakan bahan bersertifikat yang mencakup pengendalian kuantitas bahan baku dan produk hilir',
                'parameters' => [
                    'a) Tersedianya Dokumen prosedur pelacakan bahan bersertifikat yang mencakup aspek kuantitatif.',
                    'b) Bukti catatan penerimaan bahan baku bersertifikat (log penerimaan, laporan pembelian).',
                    'c) Bukti catatan produksi dan pengeluaran produk hilir terkait bahan bersertifikat.',
                    'd) Bukti rekonsiliasi data antara penerimaan bahan baku dan pengeluaran produk hilir (laporan rekonsiliasi).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.4',
                'criteria_title' => 'Komposisi bahan baku dan/atau bahan penolong yang digunakan untuk produk yang dihasilkan',
                'code' => '2.4.4',
                'title' => 'Memiliki surat keterangan yang jelas dan valid mengenai asal usul bahan baku dan/atau bahan penolong yang digunakan sesuai komposisi bahan pada produk yang dihasilkan.',
                'parameters' => [
                    'a) Tersedianya surat keterangan yang jelas dan valid mengenai asal usul bahan baku dan/atau bahan penolong yang digunakan sesuai komposisi bahan pada produk yang dihasilkan.',
                    'b) Surat keterangan tersebut mencantumkan data yang dapat diverifikasi, seperti nama bahan, jumlah atau persentase penggunaan, dan sumber pemasok.',
                    'c) Surat keterangan tersebut diperbarui secara berkala sesuai dengan siklus produksi atau pembelian.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.1',
                'title' => 'a. Memiliki diagram alir proses produksi yang mendokumentasikan seluruh tahapan produksi dari bahan baku hingga produk akhir.',
                'parameters' => [
                    'Tersedianya dokumen diagram alir proses produksi yang lengkap dan mudah dipahami.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.1',
                'title' => 'b. Diagram alir mencakup titik pengendalian kritis dan langkah pengendalian kualitas (jika relevan).',
                'parameters' => [
                    'Diagram alir mencantumkan titik kontrol kualitas dan langkah pengendalian yang jelas.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.1',
                'title' => 'c. Diagram alir diperbarui secara berkala sesuai perubahan proses produksi.',
                'parameters' => [
                    'Bukti revisi dokumen diagram alir dengan tanggal dan nomor revisi yang terbaru.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.2',
                'title' => 'Memiliki daftar fasilitas produksi yang lengkap dan terperinci.',
                'parameters' => [
                    'a) Tersedianya dokumen daftar fasilitas produksi yang mencakup semua unit produksi.',
                    'b) Bukti revisi dokumen daftar fasilitas dengan tanggal dan nomor revisi terbaru (jika ada perubahan atau penambahan fasilitas).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.3',
                'title' => 'Memiliki prosedur produksi bahan baku menjadi produk hilir (konversi)',
                'parameters' => [
                    'a) Tersedianya dokumen prosedur produksi yang lengkap dan jelas terkait konversi bahan baku menjadi produk hilir.',
                    'b) Bukti pelaksanaan prosedur, seperti laporan atau catatan produksi.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.4',
                'title' => 'Memiliki Prosedur Pengendalian Mutu Produksi dari Bahan Baku ke Produk Akhir',
                'parameters' => [
                    'a) Tersedianya Prosedur Pengendalian Mutu Produksi dari Bahan Baku ke Produk Akhir.',
                    'b) Bukti pelaksanaan pengendalian mutu, seperti laporan atau catatan pemeriksaan atau pengujian.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.5',
                'title' => 'Memiliki prosedur penanganan produk tidak sesuai',
                'parameters' => [
                    'a) Tersedianya Dokumen prosedur penanganan produk tidak sesuai yang lengkap dan terbaru.',
                    'b) Bukti pelaksanaan prosedur, termasuk catatan identifikasi, pemisahan, dan tindakan korektif terhadap bahan baku atau produk yang tidak sesuai.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.6',
                'title' => 'a. Memiliki prosedur penyimpanan produk hilir.',
                'parameters' => [
                    'a) Tersedianya dokumen prosedur penyimpanan produk hilir yang terdokumentasi dan terkini.',
                    'b) Tersedianya bukti pelaksanaan prosedur penyimpanan produk hilir (misalnya catatan temperatur, kelembaban, atau log penyimpanan lainnya jika relevan).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.6',
                'title' => 'b. Kondisi penyimpanan produk hilir sesuai dengan standar mutu dan keamanan.',
                'parameters' => [
                    'a) Tersedianya data atau rekaman pemantauan kondisi penyimpanan yang menunjukkan kesesuaian dengan persyaratan mutu dan keamanan produk.',
                    'b) Tersedianya catatan penanganan jika terdapat penyimpangan kondisi penyimpanan produk hilir.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.7',
                'title' => 'a. Karyawan yang terlibat memiliki kualifikasi sesuai dengan kebutuhan pekerjaan.',
                'parameters' => [
                    'Tersedianya dokumen kualifikasi dan deskripsi pekerjaan karyawan yang relevan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.7',
                'title' => 'b. Memiliki program pelatihan dan pengembangan kompetensi karyawan.',
                'parameters' => [
                    'Dokumen rencana pelatihan dan catatan pelaksanaan pelatihan terkait kegiatan Industri Hilir Kelapa Sawit.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.7',
                'title' => 'c. Memiliki hasil evaluasi berkala terhadap kompetensi karyawan.',
                'parameters' => [
                    'Bukti hasil evaluasi kompetensi dan tindak lanjutnya (misal: pelatihan ulang atau pengembangan).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.5',
                'criteria_title' => 'Pemrosesan bahan baku menjadi produk hilir',
                'code' => '2.5.8',
                'title' => 'Memiliki ilustrasi atau panduan pembubuhan logo ISPO pada produk atau kemasan industri hilir kelapa sawit.',
                'parameters' => [
                    'a) Tersedianya dokumen ilustrasi atau panduan resmi pembubuhan logo ISPO yang diterapkan di perusahaan.',
                    'b) Bukti penerapan pembubuhan logo ISPO sesuai ilustrasi pada produk atau kemasan (misal: foto produk, contoh kemasan).',
                    'c) Adanya prosedur atau instruksi kerja terkait tata cara penggunaan logo ISPO yang sesuai ketentuan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.6',
                'criteria_title' => 'Informasi sarana pengangkutan bahan baku dan produk',
                'code' => '2.6.1',
                'title' => 'Memiliki prosedur terkait pengangkutan atau distribusi bahan baku yang terdokumentasi dan diterapkan.',
                'parameters' => [
                    'a) Tersedianya dokumen prosedur pengangkutan atau distribusi bahan baku yang lengkap dan terbaru.',
                    'b) Bukti pelaksanaan prosedur pengangkutan atau distribusi bahan baku, seperti catatan pengiriman, tanda terima, dan laporan inspeksi kendaraan.',
                    'c) Tersedianya mekanisme pengendalian mutu dan keamanan selama pengangkutan atau distribusi bahan baku, termasuk pengamanan dari kontaminasi atau kerusakan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 2,
                'principle_title' => 'KETERTELUSURAN',
                'criteria' => '2.6',
                'criteria_title' => 'Informasi sarana pengangkutan bahan baku dan produk',
                'code' => '2.6.2',
                'title' => 'Memiliki prosedur pengangkutan atau distribusi produk hilir yang terdokumentasi dan diterapkan',
                'parameters' => [
                    'a) Dokumen prosedur pengangkutan atau distribusi produk hilir yang lengkap dan terbaru.',
                    'b) Bukti pelaksanaan prosedur berupa catatan pengiriman, tanda terima produk, dan laporan inspeksi kendaraan pengangkut produk.',
                    'c) Prosedur mencakup pengendalian mutu dan keamanan produk selama proses pengangkutan atau distribusi.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],

            // PRINSIP 3: PENINGKATAN USAHA SECARA BERKELANJUTAN
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1',
                'criteria_title' => 'Aspek produk industri',
                'code' => '3.1.1',
                'title' => 'Memiliki dan menyampaikan laporan hasil uji mutu produk turunan kelapa sawit sesuai Permenperin Nomor 32 Tahun 2024.',
                'parameters' => [
                    'a) Tersedianya Dokumen laporan hasil uji mutu produk turunan kelapa sawit yang sesuai dengan persyaratan Permenperin Nomor 32 Tahun 2024.',
                    'b) Laporan hasil uji diterbitkan oleh laboratorium uji independen yang memiliki akreditasi KAN untuk SNI ISO/IEC 17025.',
                    'c) Kesesuaian data pada laporan hasil uji dengan produk turunan kelapa sawit yang diproduksi atau dipasarkan oleh perusahaan.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.1',
                'criteria_title' => 'Aspek produk industri',
                'code' => '3.1.2',
                'title' => 'Memiliki sistem pemantauan dan pengukuran efisiensi proses produksi yang terus dilakukan secara rutin.',
                'parameters' => [
                    'a) Tersedianya prosedur atau dokumen terkait pengukuran efisiensi produksi (misalnya penggunaan bahan baku, energi, dan waktu).',
                    'b) Bukti pelaksanaan pemantauan efisiensi produksi secara berkala (laporan monitoring, data penggunaan energi, bahan baku, waktu produksi).',
                    'c) Bukti adanya tindakan perbaikan atau inovasi yang dilakukan berdasarkan hasil pemantauan untuk meningkatkan efisiensi produksi.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.2',
                'criteria_title' => 'Aspek lingkungan',
                'code' => '3.2.1',
                'title' => 'a. Memiliki dokumen perizinan lingkungan yang sah sesuai dengan ketentuan peraturan perundang-undangan.',
                'parameters' => [
                    'Tersedianya Salinan dokumen izin lingkungan yang masih berlaku (AMDAL/UKL-UPL/SPPL).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.2',
                'criteria_title' => 'Aspek lingkungan',
                'code' => '3.2.1',
                'title' => 'b. Melaksanakan pengelolaan dan pemantauan lingkungan sebagaimana tercantum dalam dokumen lingkungan (seperti AMDAL, UKL-UPL, atau SPPL).',
                'parameters' => [
                    'Bukti berupa dokumen pelaksanaan pengelolaan dan pemantauan lingkungan (misalnya: logbook, catatan kegiatan pengelolaan limbah, laporan pemeriksaan internal).',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara, Observasi',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.2',
                'criteria_title' => 'Aspek lingkungan',
                'code' => '3.2.1',
                'title' => 'c. Memiliki laporan pemantauan lingkungan secara berkala dan bukti penyampaian kepada instansi yang berwenang.',
                'parameters' => [
                    'Bukti penyusunan dan penyampaian laporan pelaksanaan pengelolaan lingkungan kepada instansi terkait lingkungan hidup.',
                ],
                'verification_method' => 'Tinjauan Dokumen, Wawancara',
            ],
            [
                'principle' => 3,
                'principle_title' => 'PENINGKATAN USAHA SECARA BERKELANJUTAN',
                'criteria' => '3.3',
                'criteria_title' => 'Aspek efisiensi dan peningkatan kinerja',
                'code' => '3.3.1',
                'title' => 'Menggunakan sistem digitalisasi atau sistem informasi yang digunakan untuk mendukung proses produksi, pelacakan, pengelolaan data, dan pelaporan dalam kegiatan Industri Hilir Kelapa Sawit.',
                'parameters' => [
                    'a) Tersedianya dokumentasi sistem digitalisasi atau sistem informasi yang digunakan (seperti SOP penggunaan, diagram sistem, atau kebijakan teknologi informasi).',
                    'b) Bukti penggunaan sistem digital/informasi dalam kegiatan operasional (contoh: sistem pelacakan bahan baku dan produk, e-logbook, ERP, digital monitoring produksi, aplikasi manajemen mutu, dsb.).',
                    'c) Bukti pemeliharaan dan pembaruan sistem digitalisasi (misalnya audit sistem, pelatihan pengguna, pembaruan perangkat lunak).',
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
