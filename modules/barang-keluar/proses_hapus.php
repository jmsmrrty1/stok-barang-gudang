<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_transaksi = trim((string)($_POST['id'] ?? ''));
if ($id_transaksi === '') {
  header('Location: ../../main.php?module=barang_keluar');
  exit;
}

$stmt = $mysqli->prepare("DELETE FROM tbl_barang_keluar WHERE id_transaksi = ?");
$stmt->bind_param('s', $id_transaksi);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
  header('Location: ../../main.php?module=barang_keluar&pesan=2');
  exit;
}

die('Ada kesalahan pada query delete barang keluar.');
