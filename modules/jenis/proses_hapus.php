<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_jenis = (int)($_POST['id'] ?? 0);
if ($id_jenis <= 0) {
  header('Location: ../../main.php?module=jenis');
  exit;
}

try {
  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_barang WHERE jenis = ? LIMIT 1");
  $stmt->bind_param('i', $id_jenis);
  $stmt->execute();
  $used = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($used) {
    header('Location: ../../main.php?module=jenis&pesan=5');
    exit;
  }

  $stmt = $mysqli->prepare("DELETE FROM tbl_jenis WHERE id_jenis = ?");
  $stmt->bind_param('i', $id_jenis);
  $stmt->execute();
  $stmt->close();

  header('Location: ../../main.php?module=jenis&pesan=3');
  exit;
} catch (Throwable $e) {
  error_log('Delete jenis error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data jenis barang.';
  header('Location: ../../main.php?module=jenis');
  exit;
}
