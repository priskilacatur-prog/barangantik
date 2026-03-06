<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori']);
    if ($nama === '') $err = 'Nama kategori tidak boleh kosong.';
    else {
        $stmt = $mysqli->prepare("INSERT INTO kategori_barang (nama_kategori) VALUES (?)");
        $stmt->bind_param('s', $nama);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Tambah Kategori</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include '../_top_nav.php' ?? null; ?>
<main class="container">
  <h2>Tambah Kategori</h2>
  <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
  <form method="post">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" required>
    <button class="btn">Simpan</button>
    <a href="index.php" class="btn muted">Batal</a>
  </form>
</main>
</body>
</html>
