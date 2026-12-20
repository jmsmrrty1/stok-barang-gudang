<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_barang = trim((string)($_POST['id'] ?? ''));
if ($id_barang === '') {
  header('Location: ../../main.php?module=barang');
  exit;
}

$mysqli->begin_transaction();
try {
  $stmt_in = $mysqli->prepare("SELECT 1 FROM tbl_barang_masuk WHERE barang = ? LIMIT 1");
  $stmt_in->bind_param('s', $id_barang);
  $stmt_in->execute();
  $used_in = $stmt_in->get_result()->num_rows > 0;
  $stmt_in->close();

  $stmt_out = $mysqli->prepare("SELECT 1 FROM tbl_barang_keluar WHERE barang = ? LIMIT 1");
  $stmt_out->bind_param('s', $id_barang);
  $stmt_out->execute();
  $used_out = $stmt_out->get_result()->num_rows > 0;
  $stmt_out->close();

  if ($used_in || $used_out) {
    $mysqli->rollback();
    header('Location: ../../main.php?module=barang&pesan=4');
    exit;
  }

  $stmt_foto = $mysqli->prepare("SELECT foto FROM tbl_barang WHERE id_barang = ? FOR UPDATE");
  $stmt_foto->bind_param('s', $id_barang);
  $stmt_foto->execute();
  $data = $stmt_foto->get_result()->fetch_assoc();
  $stmt_foto->close();

  if (!$data) {
    $mysqli->rollback();
    $_SESSION['flash_error'] = 'Data barang tidak ditemukan.';
    header('Location: ../../main.php?module=barang');
    exit;
  }

  $stmt_del = $mysqli->prepare("DELETE FROM tbl_barang WHERE id_barang = ?");
  $stmt_del->bind_param('s', $id_barang);
  $stmt_del->execute();
  $stmt_del->close();

  $mysqli->commit();

  $foto = $data['foto'] ?? '';
  if (!empty($foto) && $foto !== 'no_image.png') {
    $foto_path = '../../images/' . basename($foto);
    if (is_file($foto_path)) {
      @unlink($foto_path);
    }
  }
  header('Location: ../../main.php?module=barang&pesan=3');
  exit;
} catch (Throwable $e) {
  $mysqli->rollback();
  error_log('Delete barang error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data barang.';
  header('Location: ../../main.php?module=barang');
  exit;
}
