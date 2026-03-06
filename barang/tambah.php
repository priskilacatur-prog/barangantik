<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$cats = $mysqli->query("SELECT * FROM kategori_barang ORDER BY nama_kategori");
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_barang']);
    $tahun = intval($_POST['tahun_pembuatan']) ?: null;
    $deskripsi = trim($_POST['deskripsi']);
    $kondisi = $_POST['kondisi_barang'] ?? 'Baik';
    $id_kategori = intval($_POST['id_kategori']) ?: null;
    $tanggal_input = $_POST['date_input'] ?? date('Y-m-d');

    // upload foto
    $foto_name = '';
    if (!empty($_FILES['foto']['name'])) {

        $allowed = ['image/jpeg','image/png','image/webp'];

        if (!in_array($_FILES['foto']['type'], $allowed)) {

            $err = "Tipe file harus JPG/PNG/WEBP";

        } else {

        
            $cleanName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', basename($_FILES['foto']['name']));

        
            $foto_name = time() . '_' . $cleanName;

        
            $target = '../assets/uploads/' . $foto_name;

            
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                $err = "Gagal upload foto.";
            }
        }
    }

    
    if ($err === '') {

        $stmt = $mysqli->prepare(
            "INSERT INTO koleksi_barang 
            (nama_barang, tahun_pembuatan, deskripsi, kondisi_barang, id_kategori, foto, tanggal_input) 
            VALUES (?,?,?,?,?,?,?)"
        );

        
        $stmt->bind_param(
            'sississ',
            $nama,
            $tahun,
            $deskripsi,
            $kondisi,
            $id_kategori,
            $foto_name,
            $tanggal_input
        );

        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php include '../_top_nav.php' ?? null; ?>

<main class="container">
  <h2>Tambah Barang Antik</h2>

  <?php if($err): ?>
      <div class="alert"><?=$err?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">

    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>

    <label>Tahun Pembuatan (YYYY)</label>
    <input type="number" name="tahun_pembuatan" min="1000" max="<?=date('Y')?>" placeholder="1952">

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4"></textarea>

    <label>Kondisi</label>
    <div class="radios">
      <label><input type="radio" name="kondisi_barang" value="Sangat Baik"> Sangat Baik</label>
      <label><input type="radio" name="kondisi_barang" value="Baik" checked> Baik</label>
      <label><input type="radio" name="kondisi_barang" value="Cukup"> Cukup</label>
      <label><input type="radio" name="kondisi_barang" value="Buruk"> Buruk</label>
    </div>

    <label>Kategori</label>
    <select name="id_kategori" required>
      <option value="">-- Pilih Kategori --</option>
      <?php while($c = $cats->fetch_assoc()): ?>
        <option value="<?=$c['id_kategori']?>"><?=htmlspecialchars($c['nama_kategori'])?></option>
      <?php endwhile; ?>
    </select>

    <label>Tanggal Input</label>
    <input type="date" name="date_input" value="<?=date('Y-m-d')?>">

    <label>Foto (jpg/png/webp)</label>
    <input type="file" name="foto" accept="image/*">

    <button class="btn">Simpan</button>
    <a href="index.php" class="btn muted">Batal</a>
  </form>

</main>

</body>
</html>
