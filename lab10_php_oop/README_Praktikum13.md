README Praktikum 13 — Lab10Web
Gambaran Umum
Praktikum 13 membahas pemeriksaan aplikasi Lab10Web dari sisi fungsi, debugging, kinerja, kemudahan penggunaan, serta pengembangan daftar artikel dengan AJAX dan pagination.

Dokumen ini menjelaskan tujuan, aktivitas, alur kerja, dan cara memeriksa setiap bagian. Penjelasan teknis tidak dimaksudkan sebagai bukti bahwa seluruh pengujian runtime sudah berhasil dilakukan.

Aktivitas 1 — Menyiapkan Lingkungan
1. Pastikan folder proyek Lab10Web tersedia.
2. Letakkan folder proyek pada direktori web server lokal, misalnya C:\xampp\htdocs.
3. Jalankan Apache dari XAMPP.
4. Pastikan layanan MariaDB/MySQL berjalan sebelum menjalankan fitur yang membutuhkan database.
5. Buka aplikasi melalui http://localhost/nama-folder-proyek.
Penjelasan: Apache bertugas melayani permintaan HTTP dan menjalankan PHP. MariaDB menyimpan data yang digunakan aplikasi. Keduanya harus aktif agar halaman berbasis database dapat diuji secara menyeluruh.

Aktivitas 2 — Pengujian Fungsional
Pengujian fungsional memeriksa apakah fitur memberikan keluaran sesuai tujuan. Gunakan pendekatan black-box: berikan masukan, lakukan tindakan, lalu amati hasil.

Skenario yang diperiksa:
- Membuka halaman utama.
- Menampilkan daftar data.
- Menggunakan navigasi.
- Menambahkan data dengan masukan valid.
- Menguji validasi masukan kosong/tidak sesuai.
- Mengubah data.
- Menghapus data.
- Menangani daftar kosong.
- Melakukan pencarian.
- Memeriksa tampilan pada ukuran layar berbeda.
Untuk setiap skenario, catat kondisi awal, langkah, hasil aktual, dan kesimpulan lulus/gagal. Jangan menyatakan lulus sebelum tindakan benar-benar dicoba.

Aktivitas 3 — Debugging
Debugging adalah proses menemukan sumber masalah, memahami penyebab, melakukan perbaikan, lalu menguji ulang.

Pada lingkungan praktikum ini, XAMPP menampilkan kegagalan startup MySQL/MariaDB. Event Viewer mencatat tabel sistem mysql.db berstatus crashed. Folder data juga memuat berkas db.MAD dan db.MAI, yang berkaitan dengan tabel Aria. Pemeriksaan menggunakan aria_chk mengalami kendala terkait aria_log_control dan pembacaan indeks.

Langkah aman:
1. Hentikan XAMPP dan pastikan proses database berhenti.
2. Cadangkan seluruh folder C:\xampp\mysql\data.
3. Periksa my.ini, terutama lokasi datadir dan port.
4. Gunakan utilitas perbaikan yang sesuai dengan tipe tabel dan direktori data yang benar.
5. Jangan menghapus berkas .MAD atau .MAI secara manual.
6. Jika perbaikan gagal, lakukan pemulihan dari cadangan atau prosedur resmi sesuai versi MariaDB.
Catatan: gejala dan pesan error di atas merupakan temuan troubleshooting. Jangan mengklaim database telah pulih sebelum layanan benar-benar dapat dijalankan dan diuji.

Aktivitas 4 — Audit Kinerja
Audit kinerja menilai waktu muat, ukuran respons, jumlah request, dan banyaknya data yang dikirim. Pemeriksaan dapat menggunakan Lighthouse serta tab Network pada Developer Tools.

Optimasi yang dibahas:
- Pagination: SQL LIMIT membatasi jumlah baris yang dikirim; OFFSET menentukan posisi awal data. Tujuannya agar aplikasi tidak mengambil seluruh artikel sekaligus.
- Debounce: menunda request pencarian sampai pengguna berhenti mengetik selama jeda tertentu. Tujuannya mengurangi request yang berulang.
Lakukan pengukuran sebelum dan sesudah optimasi pada kondisi yang sama. Catat metrik aktual; jangan mengisi angka perkiraan sebagai hasil pengukuran.

Aktivitas 5 — Evaluasi Usability
Usability testing menilai apakah pengguna dapat menyelesaikan tugas dengan mudah. Praktikum ini menggunakan rancangan lima tugas:
1. Membuka halaman utama.
2. Menemukan daftar artikel/data.
3. Mencari data dengan kata kunci.
4. Berpindah halaman melalui pagination.
5. Membuka detail atau menjalankan tindakan yang tersedia.
Libatkan tiga responden. Amati keberhasilan tugas, waktu penyelesaian, kesalahan/kebingungan, dan komentar. Catat hasil dari pengamatan nyata, bukan perkiraan.

Aktivitas 6 — Pengembangan AJAX dan Pagination
Komponen yang dibahas:
- api/artikel-list.php: menerima parameter halaman dan pencarian, mengambil data dari database, lalu mengirim respons terstruktur.
- assets/js/artikel-list.js: menggunakan Fetch API untuk meminta data dan memperbarui daftar pada halaman.
- Halaman daftar artikel: menyediakan area hasil, kolom pencarian, dan kontrol pagination.
Alur kerja:
1. Halaman dibuka dan JavaScript meminta data awal.
2. Endpoint PHP memvalidasi parameter.
3. PHP menghitung OFFSET dan mengambil data dengan LIMIT.
4. Server mengirim respons, umumnya JSON.
5. JavaScript membaca respons dan memperbarui daftar tanpa memuat ulang seluruh halaman.
6. Perubahan halaman memicu request untuk halaman yang dipilih.
7. Pencarian menggunakan debounce agar request tidak dikirim pada setiap ketikan.
Perhatikan validasi parameter, prepared statement untuk query, escaping output HTML, serta penanganan respons kosong dan error.
Skenario Pengujian AJAX
- AJ-01: memuat daftar awal.
- AJ-02: berpindah ke halaman berikutnya.
- AJ-03: kembali ke halaman sebelumnya.
- AJ-04: pencarian dengan hasil yang cocok.
- AJ-05: pencarian tanpa hasil.
- AJ-06: memastikan debounce mengendalikan request.
- AJ-07: menangani parameter halaman yang tidak valid.
- AJ-08: menangani kegagalan request.
  
Struktur yang Diharapkan
Lab10Web/
├── api/
│   └── artikel-list.php
├── assets/
│   └── js/
│       └── artikel-list.js
└── [halaman daftar artikel]
