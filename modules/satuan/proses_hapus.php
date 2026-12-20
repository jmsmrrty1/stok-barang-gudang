<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_satuan = (int)($_POST['id'] ?? 0);
if ($id_satuan <= 0) {
  header('Location: ../../main.php?module=satuan');
  exit;
}

try {
  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_barang WHERE satuan = ? LIMIT 1");
  $stmt->bind_param('i', $id_satuan);
  $stmt->execute();
  $used = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($used) {
    header('Location: ../../main.php?module=satuan&pesan=5');
    exit;
  }

  $stmt = $mysqli->prepare("DELETE FROM tbl_satuan WHERE id_satuan = ?");
  $stmt->bind_param('i', $id_satuan);
  $stmt->execute();
  $affected = $stmt->affected_rows;
  $stmt->close();

  if ($affected === 0) {
    $_SESSION['flash_error'] = 'Data satuan tidak ditemukan.';
    header('Location: ../../main.php?module=satuan');
    exit;
  }

  header('Location: ../../main.php?module=satuan&pesan=3');
  exit;
} catch (Throwable $e) {
  error_log('Delete satuan error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data satuan.';
  header('Location: ../../main.php?module=satuan');
  exit;
}
