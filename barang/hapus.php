<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $row = $mysqli->query("SELECT foto FROM koleksi_barang WHERE id_barang = $id")->fetch_assoc();
    if ($row && $row['foto'] && file_exists('../assets/uploads/'.$row['foto'])) {
        @unlink('../assets/uploads/'.$row['foto']);
    }
    $stmt = $mysqli->prepare("DELETE FROM koleksi_barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php');
exit;
