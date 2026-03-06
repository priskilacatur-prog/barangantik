<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$id = intval($_GET['id'] ?? 0);
$row = $mysqli->query("SELECT * FROM kategori_barang WHERE id_kategori = $id")->fetch_assoc();
if (!$row) {
    header('Location: index.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori']);
    if ($nama === '') $err = 'Nama kategori kosong';
    else {
        $stmt = $mysqli->prepare("UPDATE kategori_barang SET nama_kategori = ? WHERE id_kategori = ?");
        $stmt->bind_param('si', $nama, $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Kategori</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include '../_top_nav.php' ?? null; ?>
<main class="container">
  <h2>Edit Kategori</h2>
  <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
  <form method="post">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" value="<?=htmlspecialchars($row['nama_kategori'])?>" required>
    <button class="btn">Update</button>
    <a href="index.php" class="btn muted">Batal</a>
  </form>
</main>
</body>
</html>
