<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];
?>
<section class="pagination-demo">
    <h2>Daftar Artikel — Pagination &amp; AJAX</h2>
    <p>Data dimuat dari API tanpa memuat ulang seluruh halaman.</p>
    <label for="artikel-search">Cari artikel</label>
    <input id="artikel-search" type="search" placeholder="Masukkan kata kunci..." autocomplete="off">
    <p id="artikel-status" role="status" aria-live="polite">Memuat artikel...</p>
    <div class="table-responsive">
      <table>
        <thead><tr><th>ID</th><th>Judul</th><th>Isi</th><th>Dibuat</th></tr></thead>
        <tbody id="artikel-list-body"><tr><td colspan="4">Memuat...</td></tr></tbody>
      </table>
    </div>
    <div class="pagination-controls">
      <button type="button" id="artikel-prev" disabled>Sebelumnya</button>
      <span id="artikel-page-info">Halaman 1</span>
      <button type="button" id="artikel-next" disabled>Berikutnya</button>
      <label for="artikel-per-page">Data per halaman</label>
      <select id="artikel-per-page">
        <option value="5" selected>5</option>
        <option value="10">10</option>
        <option value="20">20</option>
      </select>
    </div>
</section>
<script>
window.ARTIKEL_LIST_CONFIG = {
  endpoint: '/lab10_php_oop/api/artikel-list.php',
  csrfToken: <?= json_encode($csrfToken) ?>
};
</script>
<script src="/lab10_php_oop/assets/js/artikel-list.js" defer></script>
