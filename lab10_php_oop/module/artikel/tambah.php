<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArticle($judul, $isi)) {
                header("Location: /lab10_php_oop/artikel/index?pesan=" . urlencode("Artikel berhasil ditambahkan."));
                exit;
            }
            $pesan = "Data gagal disimpan.";
        } catch (Throwable $e) {
            $pesan = $e->getMessage();
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form method="post">
<p><label>Judul<br><input type="text" name="judul" required maxlength="150"></label></p>
<p><label>Isi<br><textarea name="isi" rows="6" required></textarea></label></p>
<button type="submit">Simpan</button>
<a href="/lab10_php_oop/artikel/index">Batal</a>
</form>
