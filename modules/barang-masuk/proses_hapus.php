<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_transaksi = trim((string)($_POST['id'] ?? ''));
if ($id_transaksi === '') {
  header('Location: ../../main.php?module=barang_masuk');
  exit;
}

// Gunakan transaksi agar pengecekan stok aman sebelum trigger hapus_stok_masuk berjalan
$mysqli->begin_transaction();
try {
  $stmt = $mysqli->prepare("SELECT bm.barang, bm.jumlah, b.stok FROM tbl_barang_masuk bm INNER JOIN tbl_barang b ON bm.barang = b.id_barang WHERE bm.id_transaksi = ? FOR UPDATE");
  $stmt->bind_param('s', $id_transaksi);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if (!$row) {
    $mysqli->rollback();
    $_SESSION['flash_error'] = 'Data transaksi masuk tidak ditemukan.';
    header('Location: ../../main.php?module=barang_masuk');
    exit;
  }

  if (((int)$row['stok'] - (int)$row['jumlah']) < 0) {
    $mysqli->rollback();
    $_SESSION['flash_error'] = 'Transaksi masuk tidak dapat dihapus karena stok barang sudah terpakai (akan membuat stok negatif).';
    header('Location: ../../main.php?module=barang_masuk');
    exit;
  }

  $stmt_del = $mysqli->prepare("DELETE FROM tbl_barang_masuk WHERE id_transaksi = ?");
  $stmt_del->bind_param('s', $id_transaksi);
  $stmt_del->execute();
  $stmt_del->close();

  $mysqli->commit();
  header('Location: ../../main.php?module=barang_masuk&pesan=2');
  exit;
} catch (Throwable $e) {
  $mysqli->rollback();
  error_log('Delete barang masuk error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data barang masuk.';
  header('Location: ../../main.php?module=barang_masuk');
  exit;
}
