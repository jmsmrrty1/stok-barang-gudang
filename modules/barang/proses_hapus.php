<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

$id_barang = trim((string)($_POST['id'] ?? ''));
if ($id_barang === '') {
  header('Location: ../../main.php?module=barang');
  exit;
}

// Cek apakah barang sudah dipakai di tbl_barang_masuk ATAU tbl_barang_keluar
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
  header('Location: ../../main.php?module=barang&pesan=4');
  exit;
}

// Ambil foto barang
$stmt_foto = $mysqli->prepare("SELECT foto FROM tbl_barang WHERE id_barang = ? LIMIT 1");
$stmt_foto->bind_param('s', $id_barang);
$stmt_foto->execute();
$data = $stmt_foto->get_result()->fetch_assoc();
$stmt_foto->close();

$stmt_del = $mysqli->prepare("DELETE FROM tbl_barang WHERE id_barang = ?");
$stmt_del->bind_param('s', $id_barang);
$ok = $stmt_del->execute();
$stmt_del->close();

if ($ok) {
  $foto = $data['foto'] ?? '';
  if (!empty($foto) && $foto !== 'no_image.png') {
    $foto_path = '../../images/' . basename($foto);
    if (is_file($foto_path)) {
      @unlink($foto_path);
    }
  }
  header('Location: ../../main.php?module=barang&pesan=3');
  exit;
}

die('Ada kesalahan pada query delete barang.');
