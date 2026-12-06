<?php
// file: module/artikel/hapus.php

$db = new Database();
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    echo "<p>ID artikel tidak valid.</p>";
    echo '<a href="/Lab10_php/artikel/index">Kembali ke Daftar Artikel</a>';
    return;
}

// Hapus data menggunakan prepared statement (sesuaikan nama tabel/kolom jika berbeda)
$stmt = $db->query("DELETE FROM artikel WHERE id = " . $id);
?>
<h2>Hapus Artikel</h2>
<?php if ($stmt): ?>
    <p>Data artikel dengan ID <?= htmlspecialchars((string)$id, ENT_QUOTES, "UTF-8") ?> berhasil dihapus.</p>
<?php else: ?>
    <p>Gagal menghapus data artikel.</p>
<?php endif; ?>
<a href="/Lab10_php/artikel/index">Kembali ke Daftar Artikel</a>