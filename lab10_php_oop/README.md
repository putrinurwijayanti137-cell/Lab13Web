# Praktikum 12 — Integrasi API dan Web Dinamis

Project ini merupakan kelanjutan base project Praktikum 10 dan 11. Struktur CRUD, autentikasi, session, template, dan routing sebelumnya dipertahankan. Praktikum 12 menambahkan endpoint REST API berbasis JSON dan frontend Fetch/AJAX.

## Fitur
- GET `/lab10_php_oop/api/artikel.php`: mengambil daftar artikel dalam JSON.
- GET dengan `?id=1`: mengambil satu artikel.
- POST: menambahkan artikel melalui JSON tanpa reload; wajib login dan token CSRF.
- PUT/PATCH: memperbarui artikel dengan ID; wajib login dan token CSRF.
- DELETE: menghapus artikel dengan ID; wajib login dan token CSRF.
- Status HTTP 200, 201, 400, 401, 403, 404, 405, dan 500 sesuai kondisi.
- Fetch menampilkan status loading, data kosong, dan error.
- Data ditampilkan menggunakan `textContent` untuk menghindari eksekusi markup dari input.
- Query database menggunakan prepared statement melalui class Database; properti koneksi tetap protected.

## Struktur tambahan Praktikum 12
```text
lab10_php_oop/
├── api/
│   └── artikel.php
├── assets/
│   └── js/
│       └── artikel-api.js
├── module/artikel/
│   └── api-demo.php
├── class/Database.php   # tambahan method createArticle()
├── index.php            # route artikel/api-demo
└── README.md
```

## Instalasi
1. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL/MariaDB di XAMPP.
3. Import `database.sql` melalui phpMyAdmin jika database `latihan_oop` belum tersedia.
4. Sesuaikan `config.php` dengan username, password, dan database lokal.
5. Buka `http://localhost/lab10_php_oop/auth/login` dan login menggunakan akun Praktikum 11. Jika belum memiliki akun, registrasi melalui halaman registrasi.
6. Buka `http://localhost/lab10_php_oop/artikel/api-demo`.
7. Endpoint JSON dapat dibuka langsung melalui `http://localhost/lab10_php_oop/api/artikel.php`.

## Pengujian
- GET: buka endpoint; respons yang diharapkan `200 OK` dan objek JSON dengan `success` serta `data`.
- GET data kosong: `data` berupa array kosong.
- POST tanpa login: `401 Unauthorized` dengan respons JSON.
- POST dengan input kosong: `400 Bad Request`.
- POST valid setelah login: `201 Created`; artikel muncul pada daftar tanpa reload.
- PUT/PATCH/DELETE: gunakan ID artikel yang tersedia, token CSRF, dan session login.
- ID tidak valid: `400`; data tidak ditemukan: `404`; method tidak didukung: `405`.
- Database bermasalah: `500` dengan pesan umum; detail teknis dicatat di error log server.
- Periksa DevTools → Network untuk method, status, payload, dan response; Console untuk error JavaScript; phpMyAdmin untuk memastikan perubahan tersimpan.

Catatan: keberhasilan pengujian harus diambil dari komputer saat aplikasi dijalankan. Jangan menganggap seluruh skenario sudah berhasil sebelum benar-benar diuji.

## Format request POST
Header: `Content-Type: application/json` dan `X-CSRF-Token: <token halaman demo>`.
```json
{"judul":"Belajar REST API","isi":"Contoh pengiriman data menggunakan Fetch."}
```
Contoh respons berhasil:
```json
{"success":true,"message":"Artikel berhasil ditambahkan.","id":1}
```

## Keamanan
Endpoint tulis memeriksa session login dan token CSRF. Input divalidasi di server. SQL menggunakan prepared statement. Respons error tidak membocorkan detail database. Jangan menaruh password atau token privat di repository. Gunakan HTTPS pada server publik.

## Catatan penyesuaian
Base project sebelumnya menggunakan nama folder `lab10_php_oop` dan database `latihan_oop`; karena itu URL dan prefix JavaScript mengikuti nama tersebut. Jika nama folder diubah, sesuaikan URL endpoint pada `assets/js/artikel-api.js` dan URL script pada halaman demo.
