<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_transaksi = trim((string)($_POST['id'] ?? ''));
if ($id_transaksi === '') {
  header('Location: ../../main.php?module=barang_keluar');
  exit;
}

try {
  $stmt = $mysqli->prepare("DELETE FROM tbl_barang_keluar WHERE id_transaksi = ?");
  $stmt->bind_param('s', $id_transaksi);
  $stmt->execute();
  $affected = $stmt->affected_rows;
  $stmt->close();

  if ($affected === 0) {
    $_SESSION['flash_error'] = 'Data transaksi keluar tidak ditemukan.';
    header('Location: ../../main.php?module=barang_keluar');
    exit;
  }

  header('Location: ../../main.php?module=barang_keluar&pesan=2');
  exit;
} catch (Throwable $e) {
  error_log('Delete barang keluar error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data barang keluar.';
  header('Location: ../../main.php?module=barang_keluar');
  exit;
}
