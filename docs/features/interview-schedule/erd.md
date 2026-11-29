# ERD: Jadwal Wawancara

Tabel baru `interviews` untuk fitur [Jadwal Wawancara](PRD.md). Tabel lain tidak berubah, lihat [ERD utama](../../erd.md). Kode aturan (BR-J…) merujuk ke PRD fitur ini.

## Diagram

```mermaid
erDiagram
    applications ||--o{ interviews : "memiliki (maks. 3)"

    applications {
        bigint id PK
        varchar company "NOT NULL"
        varchar position "NOT NULL"
        varchar status "NOT NULL, DEFAULT applied"
        date deadline "NULL"
    }

    interviews {
        bigint id PK
        bigint application_id FK "NOT NULL, ON DELETE CASCADE"
        datetime scheduled_at "NOT NULL"
        varchar note "NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }
```

## Tabel `interviews`

Satu baris mewakili satu jadwal wawancara dari satu lamaran.

| Kolom | Tipe | Null | Constraint | Aturan |
|---|---|---|---|---|
| `id` | BIGINT UNSIGNED | tidak | PRIMARY KEY | – |
| `application_id` | BIGINT UNSIGNED | tidak | FOREIGN KEY → `applications.id`, `ON DELETE CASCADE` | BR-J5 |
| `scheduled_at` | DATETIME | tidak | – | BR-J4 |
| `note` | VARCHAR(255) | ya | – | BR-J4 |
| `created_at`, `updated_at` | TIMESTAMP | ya | – | – |

Indeks: `interviews_application_id_scheduled_at_unique` = UNIQUE (`application_id`, `scheduled_at`) untuk BR-J3. Indeks ini juga dipakai saat mengambil jadwal satu lamaran, sehingga `application_id` tidak perlu indeks terpisah.

`scheduled_at` memakai DATETIME, bukan TIMESTAMP, karena waktu disimpan apa adanya tanpa konversi zona waktu.

## Relasi

| Dari | Ke | Kardinalitas | Penegakan |
|---|---|---|---|
| `applications` | `interviews` | 1 : 0..3 | FOREIGN KEY dengan `ON DELETE CASCADE`. Batas 3 dijaga aplikasi. |

## Penegakan aturan

| Aturan | Database | Aplikasi |
|---|---|---|
| BR-J1: hanya lamaran `interview` | – | validasi request (422) |
| BR-J2: maksimal 3 jadwal | – | validasi request (422) |
| BR-J3: waktu tidak ganda per lamaran | UNIQUE (`application_id`, `scheduled_at`) | validasi `unique` (422) |
| BR-J4: waktu wajib, catatan maks. 255 | NOT NULL, VARCHAR(255) | validasi `required`, `date_format`, `max:255` (422) |
| BR-J5: jadwal ikut terhapus | `ON DELETE CASCADE` | – |
| BR-J6: jadwal tetap saat status kembali `applied` | tidak ada CHECK pada status lamaran | – |

BR-J1 dan BR-J2 tidak ditegakkan database karena bergantung pada data di baris atau tabel lain. MySQL tidak mengizinkan CHECK constraint merujuk tabel lain, dan trigger tidak dipakai di proyek ini.

## Migrasi

| Berkas | Isi |
|---|---|
| `2026_11_30_000000_create_interviews_table.php` | Tabel `interviews`, FOREIGN KEY, UNIQUE |

Pengujian skema ada di `backend/tests/Feature/InterviewSchemaTest.php`, yang menyisipkan data langsung ke tabel untuk memastikan database sendiri menolak data tidak sah.