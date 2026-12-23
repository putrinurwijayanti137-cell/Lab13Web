<?php
try {
    $db = new Database();
    $articles = $db->getAllArticles();
} catch (Throwable $e) {
    echo '<p class="notice">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . '</p>';
    $articles = [];
}
?>
<h2>Daftar Artikel</h2>
<p><a class="button" href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></p>
<?php if (isset($_GET["pesan"])): ?><p class="notice"><?= htmlspecialchars($_GET["pesan"], ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<table>
<thead><tr><th>ID</th><th>Judul</th><th>Isi</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (!$articles): ?>
<tr><td colspan="4">Belum ada data artikel.</td></tr>
<?php else: foreach ($articles as $article): ?>
<tr>
<td><?= (int) $article["id"] ?></td>
<td><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= nl2br(htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8")) ?></td>
<td>
<a href="/lab10_php_oop/artikel/ubah?id=<?= (int) $article["id"] ?>">Ubah</a> |
<a href="/lab10_php_oop/artikel/hapus?id=<?= (int) $article["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
