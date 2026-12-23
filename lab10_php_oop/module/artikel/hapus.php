<?php
$id = (int) ($_GET["id"] ?? 0);
try {
    $db = new Database();
    $ok = $id > 0 ? $db->deleteArticle($id) : false;
    $pesan = $ok ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
} catch (Throwable $e) {
    $pesan = "Terjadi kesalahan saat menghapus artikel.";
}
header("Location: /lab10_php_oop/artikel/index?pesan=" . urlencode($pesan));
exit;
