<?php

session_start();
require_once 'config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}


$totKategori = $mysqli->query("SELECT COUNT(*) AS cnt FROM kategori_barang")->fetch_assoc()['cnt'];
$totBarang = $mysqli->query("SELECT COUNT(*) AS cnt FROM koleksi_barang")->fetch_assoc()['cnt'];


$latest = $mysqli->query("SELECT b.*, k.nama_kategori FROM koleksi_barang b LEFT JOIN kategori_barang k ON b.id_kategori=k.id_kategori ORDER BY tanggal_input DESC LIMIT 5");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Museum Barang Antik</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <nav class="nav">
    <div class="brand">Museum Mini</div>
    <div class="nav-right">
      <span>Halo, <?=htmlspecialchars($_SESSION['user'])?></span>
      <a href="kategori/index.php" class="nav-link">Kategori</a>
      <a href="barang/index.php" class="nav-link">Koleksi</a>
      <a href="logout.php" class="btn-logout">Logout</a>
    </div>
  </nav>

  <main class="container">
    <h2>Dashboard</h2>
    <div class="cards">
      <div class="card">
        <h3>Total Kategori</h3>
        <p class="big"><?=$totKategori?></p>
      </div>
      <div class="card">
        <h3>Total Barang</h3>
        <p class="big"><?=$totBarang?></p>
      </div>
    </div>

    <section>
      <h3>Barang Terbaru</h3>
      <table class="table">
        <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Tahun</th><th>Tanggal Input</th></tr></thead>
        <tbody>
          <?php while($r = $latest->fetch_assoc()): ?>
            <tr>
              <td>
                <?php if($r['foto'] && file_exists('assets/uploads/'.$r['foto'])): ?>
                  <img src="assets/uploads/<?=htmlspecialchars($r['foto'])?>" alt="" class="thumb">
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><?=htmlspecialchars($r['nama_barang'])?></td>
              <td><?=htmlspecialchars($r['nama_kategori'])?></td>
              <td><?=htmlspecialchars($r['tahun_pembuatan'])?></td>
              <td><?=htmlspecialchars($r['tanggal_input'])?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
