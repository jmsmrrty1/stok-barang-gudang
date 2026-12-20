<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_jenis = trim((string)($_POST['nama_jenis'] ?? ''));
  if ($nama_jenis === '') {
    header('Location: ../../main.php?module=form_entri_jenis');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_jenis WHERE nama_jenis = ? LIMIT 1");
  $stmt->bind_param('s', $nama_jenis);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=jenis&pesan=4&jenis=' . rawurlencode($nama_jenis));
    exit;
  }

  $stmt = $mysqli->prepare("INSERT INTO tbl_jenis (nama_jenis) VALUES (?)");
  $stmt->bind_param('s', $nama_jenis);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=jenis&pesan=1');
    exit;
  }
  die('Ada kesalahan pada query insert jenis barang.');
}

header('Location: ../../main.php?module=jenis');
exit;
