# PRD: Jadwal Wawancara

Fitur tambahan untuk [Internship Application Tracker](../../PRD.md). Bentuk data ada di [ERD](erd.md), kontrak API di [openapi.yaml](openapi.yaml).

## 1. Masalah

Lamaran berstatus `interview` hanya menyatakan bahwa pengguna sudah dipanggil, tanpa menyimpan kapan wawancaranya. Waktu wawancara akhirnya kembali dicatat di chat atau kalender terpisah, sehingga mudah terlewat atau tertukar antarperusahaan.

## 2. Pengguna

Mahasiswa yang sedang melamar magang dan sudah dipanggil wawancara, yaitu pengguna yang sama dengan aplikasi utama (PRD §2). Jadwal mengikuti lamarannya, sehingga dapat dilihat semua akun yang login.

## 3. Aturan bisnis

| ID | Aturan |
|---|---|
| BR-J1 | Jadwal hanya dapat ditambahkan pada lamaran berstatus `interview`. |
| BR-J2 | Satu lamaran memiliki paling banyak 3 jadwal (misalnya HR, user, dan teknis). |
| BR-J3 | Satu lamaran tidak boleh memiliki dua jadwal pada waktu yang sama. |
| BR-J4 | Waktu wajib diisi dengan format `YYYY-MM-DD HH:MM`. Catatan opsional, maksimal 255 karakter. |
| BR-J5 | Jadwal ikut terhapus saat lamarannya dihapus. |
| BR-J6 | Jika status lamaran kembali ke `applied` (BR7), jadwal yang sudah ada tetap tersimpan dan dapat dilihat atau dihapus. |
| BR-J7 | Daftar jadwal diurutkan dari waktu paling awal. |

## 4. Acceptance criteria

| ID | Kondisi | Hasil yang diharapkan | Aturan |
|---|---|---|---|
| AC-J1 | Membuka, menambah, atau menghapus jadwal tanpa token | **401** | BR1 |
| AC-J2 | Menambah jadwal pada lamaran `interview` | **201**, jadwal tersimpan | BR-J1 |
| AC-J3 | Menambah jadwal pada lamaran `applied` | **422**, error pada `application` | BR-J1 |
| AC-J4 | Menambah jadwal keempat pada lamaran yang sama | **422**, error pada `application` | BR-J2 |
| AC-J5 | Menambah jadwal dengan waktu yang sudah ada pada lamaran itu | **422**, error pada `scheduled_at` | BR-J3 |
| AC-J6 | Menambah jadwal tanpa waktu, atau dengan waktu `01-12-2026 09:30` | **422**, error pada `scheduled_at` | BR-J4 |
| AC-J7 | Menambah jadwal dengan catatan 256 karakter | **422**, error pada `note` | BR-J4 |
| AC-J8 | Membuka daftar jadwal sebuah lamaran | **200**, hanya jadwal lamaran itu, urut dari waktu paling awal | BR-J7 |
| AC-J9 | Mengubah status lamaran yang punya jadwal ke `applied` | Jadwal tetap muncul di daftar | BR-J6 |
| AC-J10 | Menghapus jadwal | **200**, jadwal hilang | – |
| AC-J11 | Membuka atau menambah jadwal pada lamaran yang tidak ada, atau menghapus jadwal yang tidak ada | **404** | BR10 |
| AC-J12 | Menghapus lamaran yang punya jadwal | Jadwalnya ikut terhapus | BR-J5 |

AC-J3, AC-J4, AC-J6, AC-J7, dan AC-J9 menguji aturan yang tidak tercermin dari struktur tabel `interviews`.

## 5. Di luar cakupan

- Mengubah jadwal yang sudah dibuat (hapus lalu buat ulang)
- Pengingat atau notifikasi menjelang wawancara
- Sinkronisasi dengan Google Calendar atau kalender lain
- Lokasi, tautan meeting, atau pewawancara sebagai kolom tersendiri (cukup di catatan)
- Penolakan waktu yang sudah lewat
- Zona waktu: waktu disimpan apa adanya sesuai input pengguna