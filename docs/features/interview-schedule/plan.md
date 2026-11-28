# Plan: Jadwal Wawancara

Rencana implementasi [PRD](PRD.md) fitur ini. Setiap langkah menjadi satu commit dan dapat diverifikasi sendiri sebelum lanjut ke langkah berikutnya.

Branch: `feature/interview-schedule`, dari `dev`.

| # | Langkah | Berkas | Commit | Verifikasi |
|---|---|---|---|---|
| 1 | Spesifikasi | `docs/features/interview-schedule/PRD.md`, `erd.md`, `openapi.yaml`, `plan.md` | `docs: add interview schedule spec` | Keempat berkas terbaca di GitHub, diagram ERD tampil |
| 2 | Tabel `interviews` | migrasi `create_interviews_table`, model `Interview`, relasi `Application::interviews()`, `InterviewFactory`, `InterviewSchemaTest` | `feat(api): add interviews table and model` | `php artisan migrate` berhasil, `InterviewSchemaTest` lulus (5 tes) |
| 3 | Tes API (merah) | `tests/Feature/InterviewApiTest.php` | `test(api): add failing interview schedule tests` | `php artisan test --filter=InterviewApiTest` **gagal** karena endpoint belum ada |
| 4 | Endpoint (hijau) | `InterviewRequest`, `InterviewResource`, `InterviewController`, `routes/api.php` | `feat(api): add interview schedule endpoints` | `php artisan test` **lulus semua**, tanpa mengubah berkas tes |
| 5 | Tampilan | `frontend/src/views/ApplicationsView.vue` | `feat(web): add interview schedule modal` | `docker compose up -d --build`, tambah dan hapus jadwal dari browser |
| 6 | Dokumentasi | `README.md` | `docs: document interview schedule feature` | README memuat fitur, endpoint, dan tautan ke spesifikasi |

## Pemetaan acceptance criteria ke tes

| AC | Tes |
|---|---|
| AC-J1 | `InterviewApiTest::test_semua_endpoint_jadwal_ditolak_401_tanpa_token` |
| AC-J2 | `InterviewApiTest::test_menambah_jadwal_pada_lamaran_interview_berhasil_201` |
| AC-J3 | `InterviewApiTest::test_menambah_jadwal_pada_lamaran_applied_ditolak_422` |
| AC-J4 | `InterviewApiTest::test_jadwal_keempat_ditolak_422` |
| AC-J5 | `InterviewApiTest::test_waktu_yang_sama_pada_lamaran_yang_sama_ditolak_422`, `InterviewSchemaTest::test_waktu_ganda_pada_lamaran_yang_sama_ditolak` |
| AC-J6 | `InterviewApiTest::test_waktu_tidak_diisi_atau_salah_format_ditolak_422`, `InterviewSchemaTest::test_jadwal_tanpa_waktu_ditolak` |
| AC-J7 | `InterviewApiTest::test_catatan_lebih_dari_255_karakter_ditolak_422` |
| AC-J8 | `InterviewApiTest::test_daftar_jadwal_urut_dari_waktu_terdekat` |
| AC-J9 | `InterviewApiTest::test_jadwal_tetap_ada_saat_status_kembali_ke_applied` |
| AC-J10 | `InterviewApiTest::test_menghapus_jadwal_berhasil_200` |
| AC-J11 | `InterviewApiTest::test_lamaran_atau_jadwal_yang_tidak_ada_404`, `InterviewSchemaTest::test_jadwal_tanpa_lamaran_yang_ada_ditolak` |
| AC-J12 | `InterviewSchemaTest::test_menghapus_lamaran_ikut_menghapus_jadwalnya` |

## Aturan pengerjaan

- Tes di langkah 3 di-commit sebelum kode di langkah 4. Jika tes gagal di langkah 4, yang diperbaiki kodenya, bukan tesnya.
- Perubahan di luar berkas yang tercantum pada satu langkah tidak masuk ke commit langkah itu.