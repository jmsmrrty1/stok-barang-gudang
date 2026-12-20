<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_satuan = trim((string)($_POST['nama_satuan'] ?? ''));
  if ($nama_satuan === '') {
    header('Location: ../../main.php?module=form_entri_satuan');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_satuan WHERE nama_satuan = ? LIMIT 1");
  $stmt->bind_param('s', $nama_satuan);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=satuan&pesan=4&satuan=' . rawurlencode($nama_satuan));
    exit;
  }

  $stmt = $mysqli->prepare("INSERT INTO tbl_satuan (nama_satuan) VALUES (?)");
  $stmt->bind_param('s', $nama_satuan);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=satuan&pesan=1');
    exit;
  }
  die('Ada kesalahan pada query insert satuan.');
}

header('Location: ../../main.php?module=satuan');
exit;
