<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_jenis   = (int)($_POST['id_jenis'] ?? 0);
  $nama_jenis = trim((string)($_POST['nama_jenis'] ?? ''));

  if ($id_jenis <= 0 || $nama_jenis === '') {
    header('Location: ../../main.php?module=jenis');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_jenis WHERE nama_jenis = ? AND id_jenis != ? LIMIT 1");
  $stmt->bind_param('si', $nama_jenis, $id_jenis);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=jenis&pesan=4&jenis=' . rawurlencode($nama_jenis));
    exit;
  }

  $stmt = $mysqli->prepare("UPDATE tbl_jenis SET nama_jenis = ? WHERE id_jenis = ?");
  $stmt->bind_param('si', $nama_jenis, $id_jenis);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=jenis&pesan=2');
    exit;
  }
  die('Ada kesalahan pada query update jenis barang.');
}

header('Location: ../../main.php?module=jenis');
exit;
