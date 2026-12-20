<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_transaksi  = trim((string)($_POST['id_transaksi'] ?? ''));
  $tanggal_masuk = parse_report_date($_POST['tanggal'] ?? '');
  $barang        = trim((string)($_POST['barang'] ?? ''));
  $jumlah        = (int)($_POST['jumlah'] ?? 0);

  if ($id_transaksi === '' || $barang === '' || $jumlah <= 0) {
    $_SESSION['flash_error'] = 'Data barang masuk tidak valid. Jumlah harus lebih dari 0.';
    header('Location: ../../main.php?module=form_entri_barang_masuk');
    exit;
  }

  $stmt = $mysqli->prepare("INSERT INTO tbl_barang_masuk (id_transaksi, tanggal, barang, jumlah) VALUES (?, ?, ?, ?)");
  $stmt->bind_param('sssi', $id_transaksi, $tanggal_masuk, $barang, $jumlah);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=barang_masuk&pesan=1');
    exit;
  }

  die('Ada kesalahan pada query insert barang masuk.');
}

header('Location: ../../main.php?module=barang_masuk');
exit;
