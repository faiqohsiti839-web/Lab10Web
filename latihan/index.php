<?php
// Daftar halaman latihan Praktikum 10.
$daftar = [
    "mobil.php"          => "Class Mobil (Bab 2.2)",
    "mahasiswa.php"      => "Latihan 1 - Class Mahasiswa",
    "form_input.php"     => "Latihan 2 - Form dinamis",
    "test_koneksi.php"   => "Latihan 3 - Class Database",
    "form_user.php"      => "Integrasi Form + Database",
    "produk.php"         => "Pengayaan A - Class Produk",
];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan Praktikum 10</title></head>
<body>
<h2>Latihan Praktikum 10 - PHP OOP</h2>
<ul>
<?php foreach ($daftar as $file => $judul): ?>
    <li><a href="<?= htmlspecialchars($file, ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?></a></li>
<?php endforeach; ?>
</ul>
<p><a href="../">Ke aplikasi modular (Artikel &amp; Kategori)</a></p>
</body>
</html>
