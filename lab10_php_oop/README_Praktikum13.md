# Praktikum 13 — Testing, Debugging, Evaluasi Performa dan Usability

## Ruang lingkup
Pengembangan dilakukan pada base project Praktikum 12 `lab10_php_oop`. Fitur baru: daftar artikel dengan pagination dan Fetch/AJAX, pencarian dengan debounce, pengujian fungsional, audit performa, dan evaluasi usability.

## File tambahan
- `api/artikel-list.php`: endpoint GET dengan parameter `page`, `per_page`, dan `q`.
- `assets/js/artikel-list.js`: Fetch API, pagination, pencarian debounce 350 ms, penanganan loading/error, dan pembatalan request sebelumnya.
- `module/artikel/list.php`: antarmuka daftar artikel.
- `class/Database.php`: method `getArticlesPaginated()` menggunakan prepared statement.

## Cara menjalankan
1. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL/MariaDB.
3. Import `database.sql` jika database `latihan_oop` belum tersedia.
4. Periksa `config.php` sesuai pengaturan database lokal.
5. Buka `http://localhost/lab10_php_oop/artikel/list`.
6. Uji endpoint `http://localhost/lab10_php_oop/api/artikel-list.php?page=1&per_page=5`.

## Test case
| ID | Skenario | Hasil yang diharapkan | Hasil aktual |
|---|---|---|---|
| TC-01 | Buka halaman daftar artikel AJAX | Halaman tampil dan status loading muncul lalu data ditampilkan | Belum diuji |
| TC-02 | API tanpa parameter | HTTP 200; JSON success=true; halaman pertama ditampilkan | Belum diuji |
| TC-03 | Pindah ke halaman berikutnya | Data halaman berikutnya tampil tanpa reload penuh | Belum diuji |
| TC-04 | Klik Sebelumnya di halaman pertama | Tombol Sebelumnya nonaktif; halaman tidak menjadi 0 | Belum diuji |
| TC-05 | Ubah jumlah data per halaman | Pilihan 5/10/20 mengubah jumlah item; kembali ke halaman 1 | Belum diuji |
| TC-06 | Cari kata kunci yang cocok | Hasil sesuai kata kunci dan debounce berjalan | Belum diuji |
| TC-07 | Cari kata kunci yang tidak cocok | Pesan tidak ada artikel yang sesuai ditampilkan | Belum diuji |
| TC-08 | Kirim parameter page/per_page tidak valid | API menggunakan nilai default yang aman | Belum diuji |
| TC-09 | Panggil API dengan method POST | HTTP 405 dan pesan method tidak diizinkan | Belum diuji |
| TC-10 | Matikan database lalu panggil API | HTTP 500 dengan pesan umum; detail dicatat di error log | Belum diuji |

**Catatan:** kolom hasil aktual wajib diisi setelah pengujian dijalankan pada komputer. Jangan menyatakan seluruh test berhasil tanpa bukti.

## Prosedur debugging
1. Browser DevTools → Console: periksa error JavaScript.
2. DevTools → Network → Fetch/XHR: periksa URL, query string, status HTTP, response JSON, dan waktu request.
3. Periksa log PHP/Apache jika API mengembalikan 500.
4. Periksa `C:\xampp\mysql\data\mysql_error.log` bila koneksi database gagal.
5. Catat gejala, penyebab yang terbukti, tindakan perbaikan, dan hasil retest.

## Audit performa (minimal dua halaman)
Audit halaman `artikel/index` dan `artikel/list` menggunakan Chrome DevTools → Lighthouse atau Performance. Catat tanggal, perangkat, browser, kondisi cache, dan hasil. Ukur setidaknya Performance score, LCP, CLS, serta ukuran transfer jika tersedia. Lakukan pengukuran sebelum dan sesudah optimasi pada kondisi yang sama.

Optimasi yang disiapkan pada halaman list:
- pagination server-side `LIMIT/OFFSET`, sehingga browser tidak memuat semua baris sekaligus;
- pencarian memakai debounce 350 ms agar request tidak dikirim pada setiap ketikan;
- request lama dibatalkan dengan `AbortController`;
- JavaScript menggunakan `defer`;
- nilai artikel dimasukkan melalui `textContent`.

**Tabel pencatatan performa (isi dari hasil Lighthouse/DevTools):**

| Halaman | Kondisi | Performance score | LCP | CLS | Catatan |
|---|---|---:|---:|---:|---|
| artikel/index | Sebelum | — | — | — | Belum diukur |
| artikel/index | Sesudah | — | — | — | Belum diukur |
| artikel/list | Sebelum | — | — | — | Belum diukur |
| artikel/list | Sesudah | — | — | — | Belum diukur |

## Evaluasi usability (minimal 3 responden)
Minta tiga responden menyelesaikan lima tugas berikut tanpa dibimbing:
1. Membuka daftar artikel.
2. Menemukan artikel dengan kata kunci.
3. Berpindah ke halaman berikutnya.
4. Mengubah jumlah artikel per halaman.
5. Memahami pesan ketika pencarian tidak menemukan data.

Catat keberhasilan tugas, waktu penyelesaian, kesalahan, dan komentar. Jangan mengisi identitas atau jawaban responden secara fiktif.

| Responden | Tugas 1 | Tugas 2 | Tugas 3 | Tugas 4 | Tugas 5 | Catatan |
|---|---|---|---|---|---|---|
| R1 | — | — | — | — | — | Belum diuji |
| R2 | — | — | — | — | — | Belum diuji |
| R3 | — | — | — | — | — | Belum diuji |

## Bukti yang perlu dilampirkan
- halaman daftar artikel tampil;
- hasil pencarian;
- perpindahan halaman;
- Network tab menampilkan request API dan status HTTP;
- Console tanpa error yang belum ditangani;
- dua audit performa sebelum/sesudah;
- lembar evaluasi tiga responden.

## Batasan
Hasil pengujian browser, performa aktual, dan penilaian responden tidak dapat dipastikan dari pembuatan source code saja. Semua nilai aktual harus diisi setelah aplikasi berjalan pada lingkungan lokal.
