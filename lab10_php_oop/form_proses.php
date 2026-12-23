<?php
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil Form</title></head>
<body>
<h2>Data yang Dikirim</h2>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <?php foreach ($_POST as $key => $value): ?>
        <p><strong><?= e($key) ?>:</strong>
        <?php
        if (is_array($value)) {
            echo e(implode(", ", $value));
        } else {
            echo e($value);
        }
        ?>
        </p>
    <?php endforeach; ?>
<?php else: ?>
    <p>Belum ada data yang dikirim.</p>
<?php endif; ?>
<a href="form_input.php">Kembali ke form</a>
</body>
</html>
