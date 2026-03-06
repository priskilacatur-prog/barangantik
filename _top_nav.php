<?php
if (!isset($_SESSION)) session_start();


$project = 'barangantik_1503';


$base = '/' . $project;
?>
<nav class="nav">
  <div class="brand">
    <a href="<?= $base ?>/dashboard.php">Museum Mini</a>
  </div>

  <div class="nav-right">
    <a href="<?= $base ?>/dashboard.php">Dashboard</a>
    <a href="<?= $base ?>/kategori/index.php">Kategori</a>
    <a href="<?= $base ?>/barang/index.php">Koleksi</a>

    <span class="muted">|</span>

    <span>Halo, <?= htmlspecialchars($_SESSION['user'] ?? 'Guest') ?></span>

    <a href="<?= $base ?>/logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
