# Dokumentasi Teknis

## Sistem Verifikasi dan Monitoring Audit Sertifikasi ISPO

### 1. Informasi Umum

| Item | Keterangan |
|---|---|
| Nama aplikasi | Sistem Verifikasi dan Monitoring Audit Sertifikasi ISPO |
| Instansi | PT GIS |
| Jenis aplikasi | Aplikasi web internal |
| Framework | Laravel 13 |
| Bahasa pemrograman | PHP 8.3 atau lebih tinggi |
| Antarmuka | Blade, Tailwind CSS, dan Vite |
| Database | Mengikuti konfigurasi Laravel pada file `.env` |

### 2. Deskripsi Aplikasi

Aplikasi ini digunakan untuk membantu PT GIS mengelola proses audit dan verifikasi sertifikasi ISPO secara terpusat. Sistem menyediakan pengelolaan perusahaan, audit, tim audit, prinsip audit, hasil verifikasi, evidence, laporan, proses sertifikasi, dan notifikasi internal.

Sistem menerapkan pembatasan akses berdasarkan autentikasi dan role. Selain role global, beberapa kewenangan ditentukan berdasarkan assignment pengguna pada audit tertentu. Dengan demikian, seorang pengguna dengan role auditor dapat bertindak sebagai Lead pada audit tertentu apabila ditetapkan sebagai lead dalam assignment proyek.

### 3. Tujuan Sistem

- Memusatkan data perusahaan dan kegiatan audit.
- Membantu pembagian tim dan prinsip audit kepada anggota tim.
- Mencatat hasil verifikasi berdasarkan item audit.
- Menyimpan evidence audit secara terstruktur.
- Menyediakan laporan audit dalam bentuk tampilan dan file yang dapat diunduh.
- Mengelola proses sertifikasi ISPO setelah audit.
- Menyampaikan informasi aktivitas melalui notifikasi internal.

### 4. Aktor dan Hak Akses

#### Admin

Admin memiliki kewenangan utama untuk mengelola pengguna, role, perusahaan, membuat audit, mengelola assignment, memantau audit, mengelola proses sertifikasi, serta melihat dan mengunduh laporan.

#### Auditor

Auditor dapat mengakses audit yang menjadi kewenangannya, melakukan verifikasi, mengisi hasil audit, mengunggah evidence, melihat laporan, mengunduh laporan, dan menerima notifikasi.

#### Lead Auditor

Lead Auditor bukan role global terpisah pada implementasi terbaru. Lead ditentukan melalui `project_role` pada tabel `audit_project_members`. Lead dapat mengelola bagian tertentu dari audit dan proses sertifikasi apabila ditetapkan sebagai lead pada audit tersebut dan audit belum berstatus selesai.

### 5. Modul Aplikasi

#### 5.1 Autentikasi Pengguna

Modul autentikasi menyediakan login dan logout pengguna. Route utama login tersedia pada `/login`, sedangkan fitur internal berada di dalam middleware `auth`.

#### 5.2 Dashboard dan Monitoring Audit

Dashboard menampilkan ringkasan audit, audit yang sedang berjalan, audit selesai, progres verifikasi, tim audit, dan temuan ketidaksesuaian sesuai kewenangan pengguna.

#### 5.3 Manajemen Pengguna dan Role

Admin dapat mengelola data pengguna, role, serta persetujuan permintaan role. Role disimpan melalui tabel `roles` dan direferensikan oleh `users.role_id`.

#### 5.4 Manajemen Data Perusahaan

Modul ini menyimpan identitas perusahaan, bidang industri, alamat, kontak, luas lahan, dan tahun klien. Satu perusahaan dapat memiliki beberapa audit.

#### 5.5 Manajemen Audit

Audit berisi judul, perusahaan, status, jadwal, ruang lingkup, ringkasan, informasi auditor, dan status penerbitan sertifikat. Admin dapat membuat audit baru, sedangkan pengelolaan berikutnya mengikuti hak akses pengguna dan assignment audit.

#### 5.6 Assignment Tim dan Prinsip

Assignment digunakan untuk menghubungkan user dengan audit, menetapkan `project_role`, dan membagi nomor prinsip kepada anggota tim. Tabel `audit_project_members` menyimpan anggota tim, sedangkan `audit_principle_user` menyimpan pembagian prinsip.

#### 5.7 Verifikasi Audit

Pengguna yang berwenang dapat melihat item audit, memperbarui status atau hasil verifikasi, menambahkan catatan, dan mengirim hasil audit. Hasil verifikasi disimpan pada `audit_hasils`.

#### 5.8 Evidence Audit

Evidence dapat diunggah pada item audit atau hasil verifikasi. File evidence hasil verifikasi disimpan pada `audit_hasil_evidences`, sedangkan informasi path file disimpan di database.

#### 5.9 Laporan Audit

Sistem menyediakan tampilan laporan audit, pembuatan PDF, dan pengunduhan laporan. Route laporan, PDF, dan download dapat diakses oleh role `admin` dan `auditor`, dengan pembatasan tambahan berdasarkan audit yang terlihat oleh pengguna.

#### 5.10 Proses Sertifikasi ISPO

Proses sertifikasi berhubungan langsung dengan audit. Sistem menyimpan dokumen ringkasan, dokumen koreksi audit, laporan audit, panel review, dokumen sertifikat, token sertifikat, serta metadata penerbitan sertifikat.

Admin dapat mengelola proses sertifikasi. Lead pada audit tertentu juga dapat mengubah proses sertifikasi selama audit belum selesai. Auditor biasa dapat melihat proses yang menjadi kewenangannya.

#### 5.11 Notifikasi Internal

Notifikasi dibuat otomatis untuk aktivitas tertentu seperti assignment audit, perubahan hasil, temuan, penyelesaian audit, dan aktivitas pengguna. Pengguna dapat melihat daftar notifikasi, membuka notifikasi, menandai satu notifikasi telah dibaca, atau menandai seluruh notifikasi telah dibaca.

### 6. Struktur Data dan Relasi ERD

#### `roles`

Menyimpan master role pengguna.

```text
roles
- id (PK)
- name
- label
- description
- created_at
- updated_at
```

Relasi: `roles 1:N users`.

#### `users`

Menyimpan akun pengguna sistem.

```text
users
- id (PK)
- name
- email
- role
- requested_role
- password
- role_id (FK -> roles.id)
- email_verified_at
- remember_token
- created_at
- updated_at
```

#### `companies`

Menyimpan data perusahaan yang diaudit.

```text
companies
- id (PK)
- name
- industry
- address
- contact_name
- contact_email
- land_area
- client_year
- created_at
- updated_at
```

Relasi: `companies 1:N audits`.

#### `audits`

Menyimpan data utama audit.

```text
audits
- id (PK)
- company_id (FK -> companies.id)
- title
- status
- auditor_name
- due_date
- start_date
- end_date
- scope
- ruang_lingkup
- summary_notes
- completed_at
- terbit_sertifikat
- nomor_sertifikat
- tanggal_terbit_sertifikat
- file_sertifikat
- created_at
- updated_at
```

Relasi: `audits 1:N audit_items`, `audit_findings`, `audit_project_members`, dan `certification_processes`.

#### `audit_items`

Menyimpan indikator atau item pemeriksaan dalam audit.

```text
audit_items
- id (PK)
- audit_id (FK -> audits.id)
- sort_order
- title
- description
- status
- note
- evidence_path
- created_at
- updated_at
```

Relasi: `audit_items 1:N audit_hasils`.

#### `audit_hasils`

Menyimpan hasil verifikasi dari item audit.

```text
audit_hasils
- id (PK)
- audit_item_id (FK -> audit_items.id)
- sort_order
- content
- evidence_path
- created_at
- updated_at
```

Relasi: `audit_hasils 1:N audit_hasil_evidences`.

#### `audit_hasil_evidences`

Menyimpan path file evidence hasil verifikasi.

```text
audit_hasil_evidences
- id (PK)
- audit_hasil_id (FK -> audit_hasils.id)
- path
- created_at
- updated_at
```

#### `audit_findings`

Menyimpan temuan audit dan rekomendasi perbaikannya.

```text
audit_findings
- id (PK)
- audit_id (FK -> audits.id)
- note
- recommendation
- created_at
- updated_at
```

#### `audit_project_members`

Menyimpan anggota tim audit dan peran proyeknya.

```text
audit_project_members
- id (PK)
- audit_id (FK -> audits.id)
- audit_project_id
- user_id (FK -> users.id)
- project_role
- added_by (FK -> users.id)
- created_at
- updated_at
```

Relasi ini menghubungkan `audits` dan `users` dalam hubungan many-to-many. `added_by` merupakan relasi tambahan ke user yang menambahkan anggota.

#### `prinsips`

Menyimpan master prinsip, kriteria, indikator, parameter, metode verifikasi, dan ruang lingkup audit.

```text
prinsips
- id (PK)
- principle_number
- principle_title
- criteria_code
- criteria_title
- indicator_code
- indicator_title
- parameters
- metode_verifikasi
- ruang_lingkup
- created_at
- updated_at
```

#### `audit_principle_user`

Menyimpan pembagian prinsip kepada user dalam audit.

```text
audit_principle_user
- id (PK)
- audit_id (FK -> audits.id)
- user_id (FK -> users.id)
- principle_number
- created_at
- updated_at
```

Tabel ini membentuk relasi many-to-many antara `audits` dan `users`. `principle_number` belum memiliki foreign key langsung ke `prinsips.id`; hubungannya bersifat logis berdasarkan nomor prinsip.

#### `certification_processes`

Menyimpan proses sertifikasi yang terkait dengan audit.

```text
certification_processes
- id (PK)
- audit_id (FK -> audits.id)
- category
- summary_document_path
- audit_correction_document_path
- audit_report
- review_panel
- certificate_document_path
- certificate_token
- created_at
- updated_at
```

Relasi: `audits 1:N certification_processes`.

#### `notifications`

Menyimpan notifikasi internal menggunakan relasi polymorphic ke penerima notifikasi.

```text
notifications
- id (PK, UUID)
- type
- notifiable_type
- notifiable_id
- data
- read_at
- created_at
- updated_at
```

Dalam penggunaan aplikasi saat ini, penerima notifikasi adalah user.

### 7. Relasi ERD Ringkas

```text
ROLES 1 ----- N USERS
                 |
                 +----- N NOTIFICATIONS
                 |
                 +----- N AUDIT_PROJECT_MEMBERS ----- N:1 AUDITS
                 |
                 +----- N AUDIT_PRINCIPLE_USER ----- N:1 AUDITS

COMPANIES 1 ----- N AUDITS

AUDITS 1 ----- N AUDIT_ITEMS
AUDITS 1 ----- N AUDIT_FINDINGS
AUDITS 1 ----- N CERTIFICATION_PROCESSES

AUDIT_ITEMS 1 ----- N AUDIT_HASILS
AUDIT_HASILS 1 ----- N AUDIT_HASIL_EVIDENCES
```

### 8. Endpoint Utama

| Fitur | Method | Endpoint |
|---|---:|---|
| Login | GET/POST | `/login` |
| Dashboard | GET | `/` |
| Notifikasi | GET | `/notifications` |
| Tandai semua notifikasi dibaca | POST | `/notifications/read-all` |
| Daftar perusahaan | Resource | `/companies` |
| Assignment audit | GET | `/audits/assignments` |
| Detail audit | GET | `/audits/{audit}` |
| Hasil verifikasi | POST/PUT | `/audit-items/{auditItem}/hasil` |
| Evidence | POST/GET/DELETE | `/audit-items/{auditItem}/evidence` |
| Laporan audit | GET | `/audits/{audit}/report` |
| PDF audit | GET | `/audits/{audit}/pdf` |
| Download laporan | GET | `/audits/{audit}/download` |
| Proses sertifikasi | GET/PUT | `/certification-process/{category}/audit/{audit}` |
| Dokumen sertifikasi | GET | `/certification-process/{category}/audit/{audit}/documents/{document}` |

### 9. Teknologi dan Paket Pendukung

- Laravel Framework 13.
- PHP 8.3+.
- Blade untuk templating halaman.
- Tailwind CSS dan Vite untuk aset frontend.
- Laravel Notifications untuk notifikasi internal.
- `barryvdh/laravel-dompdf` untuk pembuatan PDF laporan.
- `endroid/qr-code` untuk QR Code sertifikat.
- `phpoffice/phpword` untuk kebutuhan dokumen Word.
- PHPUnit untuk pengujian aplikasi.

### 10. Catatan Implementasi

- Seluruh route internal utama berada di dalam middleware `auth`.
- Route tertentu menggunakan middleware `role:admin,auditor`.
- Hak akses Lead ditentukan melalui assignment proyek, bukan role global `lead`.
- Akses audit menggunakan penyaringan berdasarkan audit yang terlihat oleh user.
- File dokumen dan evidence disimpan pada storage Laravel, sedangkan database menyimpan path file.
- Tabel `sessions`, `cache`, `jobs`, `job_batches`, dan `failed_jobs` merupakan tabel pendukung framework dan tidak termasuk ERD bisnis utama.
- Jika dokumentasi ini digunakan sebagai dasar pengembangan lanjutan, struktur migration terbaru harus dijadikan acuan karena beberapa migration sebelumnya telah melakukan migrasi relasi proses sertifikasi dari perusahaan ke audit.
