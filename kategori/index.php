<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$categories = $mysqli->query("SELECT * FROM kategori_barang ORDER BY nama_kategori");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Kategori</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include '../_top_nav.php' ?? null; ?>
<main class="container">
  <h2>Manajemen Kategori</h2>
  <a href="tambah.php" class="btn">Tambah Kategori</a>
  <table class="table">
    <thead><tr><th>#</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $i=1; while($c=$categories->fetch_assoc()): ?>
        <tr>
          <td><?=$i++?></td>
          <td><?=htmlspecialchars($c['nama_kategori'])?></td>
          <td>
            <a href="edit.php?id=<?=$c['id_kategori']?>" class="btn small">Edit</a>
            <a href="hapus.php?id=<?=$c['id_kategori']?>" onclick="return confirm('Hapus kategori?')" class="btn small red">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>
