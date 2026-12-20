<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_satuan   = (int)($_POST['id_satuan'] ?? 0);
  $nama_satuan = trim((string)($_POST['nama_satuan'] ?? ''));

  if ($id_satuan <= 0 || $nama_satuan === '') {
    header('Location: ../../main.php?module=satuan');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_satuan WHERE nama_satuan = ? AND id_satuan != ? LIMIT 1");
  $stmt->bind_param('si', $nama_satuan, $id_satuan);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=satuan&pesan=4&satuan=' . rawurlencode($nama_satuan));
    exit;
  }

  $stmt = $mysqli->prepare("UPDATE tbl_satuan SET nama_satuan = ? WHERE id_satuan = ?");
  $stmt->bind_param('si', $nama_satuan, $id_satuan);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=satuan&pesan=2');
    exit;
  }
  die('Ada kesalahan pada query update satuan.');
}

header('Location: ../../main.php?module=satuan');
exit;
