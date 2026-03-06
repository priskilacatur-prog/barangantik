<?php

session_start();
require_once '../config/koneksi.php';
if (!isset($_SESSION['user'])) header('Location: ../index.php');

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM kategori_barang WHERE id_kategori = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php');
exit;
