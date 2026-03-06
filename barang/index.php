<?php
session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$list = $mysqli->query("SELECT b.*, k.nama_kategori FROM koleksi_barang b LEFT JOIN kategori_barang k ON b.id_kategori=k.id_kategori ORDER BY tanggal_input DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Koleksi</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include '../_top_nav.php' ?? null; ?>
<main class="container">
  <h2>Manajemen Koleksi Barang Antik</h2>
  <a href="tambah.php" class="btn">Tambah Barang</a>
  <table class="table">
    <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Tahun</th><th>Kondisi</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $i=1; while($r=$list->fetch_assoc()): ?>
        <tr>
          <td><?=$i++?></td>
          <td>
  <?php if($r['foto'] && file_exists('../assets/uploads/'.$r['foto'])): ?>
    <img src="../assets/uploads/<?=htmlspecialchars($r['foto'])?>" class="thumb">
  <?php else: echo '-'; endif; ?>
</td>

          <td><?=htmlspecialchars($r['nama_barang'])?></td>
          <td><?=htmlspecialchars($r['nama_kategori'])?></td>
          <td><?=htmlspecialchars($r['tahun_pembuatan'])?></td>
          <td><?=htmlspecialchars($r['kondisi_barang'])?></td>
          <td>
            <a href="edit.php?id=<?=$r['id_barang']?>" class="btn small">Edit</a>
            <a href="hapus.php?id=<?=$r['id_barang']?>" onclick="return confirm('Hapus barang?')" class="btn small red">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>
