<?php
$id = (int) ($_GET["id"] ?? 0);
$db = new Database();
$article = $db->getArticle($id);
if (!$article) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } elseif ($db->updateArticle($id, $judul, $isi)) {
        header("Location: /lab10_php_oop/artikel/index?pesan=" . urlencode("Artikel berhasil diubah."));
        exit;
    } else {
        $pesan = "Data gagal diubah.";
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form method="post">
<p><label>Judul<br><input type="text" name="judul" required maxlength="150" value="<?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?>"></label></p>
<p><label>Isi<br><textarea name="isi" rows="6" required><?= htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8") ?></textarea></label></p>
<button type="submit">Simpan Perubahan</button>
<a href="/lab10_php_oop/artikel/index">Batal</a>
</form>
