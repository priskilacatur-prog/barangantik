<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$id = intval($_GET['id'] ?? 0);
$row = $mysqli->query("SELECT * FROM koleksi_barang WHERE id_barang = $id")->fetch_assoc();
if (!$row) { header('Location: index.php'); exit; }

$cats = $mysqli->query("SELECT * FROM kategori_barang ORDER BY nama_kategori");
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_barang']);
    $tahun = intval($_POST['tahun_pembuatan']) ?: null;
    $deskripsi = trim($_POST['deskripsi']);
    $kondisi = $_POST['kondisi_barang'] ?? 'Baik';
    $id_kategori = intval($_POST['id_kategori']) ?: null;
    $tanggal_input = $_POST['tanggal_input'] ?: date('Y-m-d');

    
    $foto_name = $row['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp'];
        if (!in_array($_FILES['foto']['type'], $allowed)) {
            $err = "Tipe file harus JPG/PNG/WEBP";
        } else {
            $foto_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/','',basename($_FILES['foto']['name']));
            $target = '../assets/uploads/' . $foto_name;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                $err = "Gagal upload foto.";
            } else {
                
                if ($row['foto'] && file_exists('../assets/uploads/'.$row['foto'])) {
                    @unlink('../assets/uploads/'.$row['foto']);
                }
            }
        }
    }

    if ($err === '') {
        $stmt = $mysqli->prepare("UPDATE koleksi_barang SET nama_barang=?, tahun_pembuatan=?, deskripsi=?, kondisi_barang=?, id_kategori=?, foto=?, tanggal_input=? WHERE id_barang=?");
        $stmt->bind_param('sisssisi', $nama, $tahun, $deskripsi, $kondisi, $id_kategori, $foto_name, $tanggal_input, $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Barang</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php include '../_top_nav.php' ?? null; ?>
<main class="container">
  <h2>Edit Barang</h2>
  <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="<?=htmlspecialchars($row['nama_barang'])?>" required>

    <label>Tahun Pembuatan</label>
    <input type="number" name="tahun_pembuatan" value="<?=htmlspecialchars($row['tahun_pembuatan'])?>">

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4"><?=htmlspecialchars($row['deskripsi'])?></textarea>

    <label>Kondisi</label>
    <div class="radios">
      <?php foreach(['Sangat Baik','Baik','Cukup','Buruk'] as $k): ?>
        <label><input type="radio" name="kondisi_barang" value="<?=$k?>" <?=($row['kondisi_barang']==$k)?'checked':''?>> <?=$k?></label>
      <?php endforeach; ?>
    </div>

    <label>Kategori</label>
    <select name="id_kategori" required>
      <option value="">-- Pilih Kategori --</option>
      <?php while($c = $cats->fetch_assoc()): ?>
        <option value="<?=$c['id_kategori']?>" <?=($c['id_kategori']==$row['id_kategori'])?'selected':''?>><?=htmlspecialchars($c['nama_kategori'])?></option>
      <?php endwhile; ?>
    </select>

    <label>Tanggal Input</label>
    <input type="date" name="tanggal_input" value="<?=htmlspecialchars($row['tanggal_input'])?>">

    <label>Foto (kosongkan jika tidak ingin mengganti)</label>
    <?php if($row['foto'] && file_exists('../assets/uploads/'.$row['foto'])): ?>
      <img src="../assets/uploads/<?=htmlspecialchars($row['foto'])?>" class="thumb">
    <?php endif; ?>
    <input type="file" name="foto" accept="image/*">

    <button class="btn">Update</button>
    <a href="index.php" class="btn muted">Batal</a>
  </form>
</main>
</body>
</html>
