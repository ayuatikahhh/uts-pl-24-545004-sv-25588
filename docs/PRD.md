# PRD: Internship Application Tracker

| | |
|---|---|
| Penyusun | Ayu Atikah (24/545004/SV/25588) |
| Mata kuliah | Konstruksi dan Evolusi Perangkat Lunak |
| Versi | 1.0 |

Bentuk data dijelaskan di [ERD](erd.md).

## 1. Masalah

Lamaran magang tercatat di banyak tempat sekaligus: catatan pribadi, chat, dan email. Akibatnya:

- deadline lamaran terlewat karena tidak terlihat di satu tempat;
- status setiap lamaran (sudah melamar atau sudah dipanggil interview) sulit dilacak.

Aplikasi ini memusatkan data lamaran dalam satu daftar yang dapat dilihat dan diperbarui kapan saja.

## 2. Pengguna

Mahasiswa yang sedang melamar magang, untuk pemakaian personal.

Akun disiapkan melalui seeder, tanpa pendaftaran mandiri. Data lamaran tidak dipisahkan per akun, sehingga setiap akun yang login melihat daftar yang sama.

## 3. Fitur

| ID | Fitur | Keterangan |
|---|---|---|
| F1 | Login | Masuk dengan email dan password, lalu menerima token akses. |
| F2 | Logout | Keluar dan mencabut token yang sedang dipakai. |
| F3 | Lihat daftar lamaran | Tabel berisi perusahaan, posisi, status, dan deadline, diurutkan dari yang terakhir dibuat. |
| F4 | Tambah lamaran | Form berisi perusahaan, posisi, status, dan deadline (opsional). |
| F5 | Ubah lamaran | Form yang sama, terisi data lamaran yang dipilih. |
| F6 | Hapus lamaran | Menghapus lamaran setelah konfirmasi. |

## 4. Aturan bisnis

| ID | Aturan |
|---|---|
| BR1 | Fitur lamaran (F3–F6) hanya dapat diakses setelah login. |
| BR2 | Login dari alamat yang sama dibatasi 10 percobaan per menit. Percobaan berikutnya ditolak sampai menit tersebut berakhir. |
| BR3 | Pesan login gagal tidak membedakan email yang tidak terdaftar dari password yang salah. |
| BR4 | Token tidak memiliki masa berlaku. Token dicabut hanya saat logout, dan logout hanya mencabut token yang sedang dipakai. |
| BR5 | Perusahaan dan posisi wajib diisi, maksimal 255 karakter. |
| BR6 | Status hanya `applied` atau `interview`. Jika tidak diisi, status menjadi `applied`. |
| BR7 | Status dapat diubah ke arah mana pun, termasuk dari `interview` kembali ke `applied`. |
| BR8 | Deadline opsional. Jika diisi, formatnya `YYYY-MM-DD`, dan tanggal yang sudah lewat tetap diterima. |
| BR9 | Perubahan lamaran mengganti seluruh data, sehingga perusahaan dan posisi tetap wajib dikirim. |
| BR10 | Lamaran yang dihapus hilang permanen. |
| BR11 | Lamaran dengan perusahaan dan posisi yang sama boleh dicatat lebih dari sekali. |

## 5. Acceptance criteria

| ID | Kondisi | Hasil yang diharapkan | Aturan |
|---|---|---|---|
| AC1 | Membuka daftar lamaran tanpa token | **401** | BR1 |
| AC2 | Login dengan email terdaftar dan password salah | **401**, pesan "Email atau password salah." | BR3 |
| AC3 | Percobaan login ke-11 dari alamat yang sama dalam satu menit | **429**, walaupun password benar | BR2 |
| AC4 | Menambah lamaran tanpa perusahaan | **422**, error pada `company` | BR5 |
| AC5 | Menambah lamaran dengan status `rejected` | **422**, error pada `status` | BR6 |
| AC6 | Menambah lamaran tanpa status | **201**, status tersimpan `applied` | BR6 |
| AC7 | Mengubah status dari `interview` ke `applied` | **200**, status menjadi `applied` | BR7 |
| AC8 | Menambah lamaran dengan deadline kemarin | **201**, deadline tersimpan sesuai input | BR8 |
| AC9 | Menambah lamaran dengan deadline `29-11-2026` | **422**, error pada `deadline` | BR8 |
| AC10 | Mengubah lamaran dengan hanya mengirim status | **422**, perusahaan dan posisi wajib | BR9 |
| AC11 | Memakai token yang sama setelah logout | **401** | BR4 |
| AC12 | Membuka, mengubah, atau menghapus lamaran yang sudah dihapus | **404** | BR10 |
| AC13 | Menambah lamaran dengan perusahaan dan posisi yang sama dua kali | Keduanya **201** dengan `id` berbeda | BR11 |

AC3, AC6, AC7, AC8, AC10, dan AC13 menguji aturan bisnis yang tidak tercermin dari struktur tabel `applications`.

## 6. Di luar cakupan

- Registrasi akun dan reset password
- Peran pengguna (misalnya admin dan pengguna biasa)
- Data lamaran terpisah per pengguna
- Status selain `applied` dan `interview`
- Unggah CV atau dokumen lamaran
- Notifikasi email atau pengingat deadline
- Pencarian, filter, dan pagination daftar lamaran

Contoh permintaan API tersedia di koleksi Postman (`docs/postman/`). Docker, CI/CD, logging, dan monitoring dijelaskan di [README](../README.md).