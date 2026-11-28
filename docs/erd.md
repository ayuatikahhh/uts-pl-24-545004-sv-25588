# ERD: Internship Application Tracker

Tabel, kolom, relasi, dan aturan yang ditegakkan database. Kode aturan bisnis (BR…) merujuk ke [PRD](PRD.md#4-aturan-bisnis).

Database: **MySQL 8.0.16 atau lebih baru** (versi minimum yang menegakkan CHECK constraint).

## Diagram

```mermaid
erDiagram
    users ||--o{ personal_access_tokens : "memiliki (polimorfik)"

    users {
        bigint id PK
        varchar name "NOT NULL"
        varchar email UK "NOT NULL"
        timestamp email_verified_at "NULL"
        varchar password "NOT NULL, hash bcrypt"
        varchar remember_token "NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    personal_access_tokens {
        bigint id PK
        varchar tokenable_type "NOT NULL"
        bigint tokenable_id "NOT NULL"
        text name "NOT NULL"
        varchar token UK "NOT NULL, hash SHA-256"
        text abilities "NULL"
        timestamp last_used_at "NULL"
        timestamp expires_at "NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    applications {
        bigint id PK
        varchar company "NOT NULL, CHECK tidak kosong"
        varchar position "NOT NULL, CHECK tidak kosong"
        varchar status "NOT NULL, DEFAULT applied, CHECK"
        date deadline "NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }
```

`applications` tidak berelasi dengan `users`, karena data lamaran dipakai bersama oleh semua akun (PRD §2).

## Tabel

### `applications`

Satu baris mewakili satu lamaran magang.

| Kolom | Tipe | Null | Default | Constraint | Aturan |
|---|---|---|---|---|---|
| `id` | BIGINT UNSIGNED | tidak | auto increment | PRIMARY KEY | – |
| `company` | VARCHAR(255) | tidak | – | `applications_company_not_blank`: `CHAR_LENGTH(TRIM(company)) > 0` | BR5 |
| `position` | VARCHAR(255) | tidak | – | `applications_position_not_blank`: `CHAR_LENGTH(TRIM(position)) > 0` | BR5 |
| `status` | VARCHAR(255) | tidak | `'applied'` | `applications_status_check`: `status IN ('applied', 'interview')` | BR6 |
| `deadline` | DATE | ya | NULL | – | BR8 |
| `created_at` | TIMESTAMP | ya | – | – | – |
| `updated_at` | TIMESTAMP | ya | – | – | – |

- Tidak ada UNIQUE pada `(company, position)`, karena lamaran ganda diperbolehkan (BR11).
- Batas 255 karakter ditegakkan oleh VARCHAR(255) dengan strict mode MySQL (`strict => true` pada koneksi Laravel).
- Urutan daftar (terbaru dulu) memakai `id`, yang sudah terindeks sebagai PRIMARY KEY.

### `users`

Akun pengguna, dibuat melalui seeder.

| Kolom | Tipe | Null | Constraint |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | tidak | PRIMARY KEY |
| `name` | VARCHAR(255) | tidak | – |
| `email` | VARCHAR(255) | tidak | UNIQUE |
| `email_verified_at` | TIMESTAMP | ya | – |
| `password` | VARCHAR(255) | tidak | – (hash bcrypt) |
| `remember_token` | VARCHAR(100) | ya | – |
| `created_at`, `updated_at` | TIMESTAMP | ya | – |

### `personal_access_tokens`

Token akses Laravel Sanctum (F1, F2, BR4).

| Kolom | Tipe | Null | Constraint |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | tidak | PRIMARY KEY |
| `tokenable_type`, `tokenable_id` | VARCHAR(255), BIGINT UNSIGNED | tidak | INDEX gabungan |
| `name` | TEXT | tidak | – |
| `token` | VARCHAR(64) | tidak | UNIQUE (hash SHA-256) |
| `abilities` | TEXT | ya | – |
| `last_used_at` | TIMESTAMP | ya | – |
| `expires_at` | TIMESTAMP | ya | INDEX (selalu NULL, BR4) |
| `created_at`, `updated_at` | TIMESTAMP | ya | – |

## Relasi

| Dari | Ke | Kardinalitas | Penegakan |
|---|---|---|---|
| `users` | `personal_access_tokens` | 1 : N | Relasi polimorfik Sanctum (`tokenable_type` + `tokenable_id`). Relasi polimorfik tidak dapat diberi FOREIGN KEY, sehingga integritasnya dijaga aplikasi. |

## Penegakan aturan

| Aturan | Database | Aplikasi |
|---|---|---|
| BR5: perusahaan dan posisi wajib, maksimal 255 | NOT NULL, CHECK tidak kosong, VARCHAR(255) | validasi `required`, `max:255` (422) |
| BR6: status `applied`/`interview`, bawaan `applied` | CHECK, DEFAULT | validasi `in:applied,interview` (422) |
| BR8: deadline opsional, format `YYYY-MM-DD` | NULL, tipe DATE | validasi `date_format:Y-m-d` (422) |
| BR11: lamaran ganda diperbolehkan | tanpa UNIQUE | – |
| Email pengguna unik | UNIQUE | – |
| BR1–BR4: autentikasi, batas login, token | – | Sanctum, middleware `throttle` |
| BR7: status bebas diubah | – | – |
| BR9: perubahan mengganti seluruh data | – | validasi request |

Validasi di aplikasi tetap dipasang untuk aturan yang sudah ditegakkan database, agar pengguna menerima respons 422 yang jelas, bukan error 500.

## Tabel bawaan framework

Dibuat oleh migrasi bawaan Laravel dan tidak termasuk domain aplikasi:

| Tabel | Pemakaian |
|---|---|
| `password_reset_tokens` | Tidak dipakai (reset password di luar cakupan) |
| `sessions` | Tidak dipakai API (autentikasi memakai token) |
| `cache`, `cache_locks` | Hanya jika `CACHE_STORE=database`. Docker Compose memakai Redis. |
| `jobs`, `job_batches`, `failed_jobs` | Belum dipakai |

## Migrasi

| Berkas | Isi |
|---|---|
| `0001_01_01_000000_create_users_table.php` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` |
| `2026_10_14_000000_create_applications_table.php` | `applications` (kolom, NOT NULL, DEFAULT) |
| `2026_10_18_145457_create_personal_access_tokens_table.php` | `personal_access_tokens` |
| `2026_11_29_000000_add_check_constraints_to_applications_table.php` | CHECK constraint pada `applications` |

CHECK constraint ditambahkan melalui migrasi baru agar database yang sudah berjalan ikut menerimanya. Pengujiannya ada di `backend/tests/Feature/ApplicationSchemaTest.php`, yang menyisipkan data langsung ke tabel untuk memastikan database sendiri menolak data tidak sah.