<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];
?>
<h2>Demo Integrasi REST API dan Fetch</h2>
<p>Halaman ini mengambil daftar artikel dari endpoint JSON tanpa memuat ulang seluruh halaman.</p>
<p><strong>Status login:</strong> <?= Auth::check() ? 'Sudah login' : 'Belum login (GET tetap dapat dicoba; POST membutuhkan login)' ?></p>
<section style="max-width:760px">
  <h3>Tambah Artikel melalui Fetch (POST)</h3>
  <form id="form-artikel">
    <p><label>Judul<br><input type="text" id="judul" maxlength="150" required></label></p>
    <p><label>Isi<br><textarea id="isi" rows="4" required></textarea></label></p>
    <button type="submit">Simpan Artikel</button>
  </form>
  <p id="pesan-api" aria-live="polite"></p>
  <h3>Daftar Artikel dari API (GET)</h3>
  <div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
</section>
<script>window.API_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;</script>
<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
