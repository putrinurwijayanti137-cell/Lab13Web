<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("form_proses.php", "Simpan Data");

$form->addField("nama", "Nama Lengkap", "text", [], true, "Putri");
$form->addField("email", "Email", "text", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true, "2005-01-01");
$form->addField("pass", "Password", "password", [], true);

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "P");

$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");

$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
], false, ["Membaca"]);

$form->addField("alamat", "Alamat Lengkap", "textarea", [], false, "Cikarang");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
