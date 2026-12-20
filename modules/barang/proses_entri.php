<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

// Pastikan hanya user login dengan role yang berhak yang bisa menambah barang
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_barang    = trim((string)($_POST['id_barang'] ?? ''));
  $nama_barang  = trim((string)($_POST['nama_barang'] ?? ''));
  $jenis        = (int)($_POST['jenis'] ?? 0);
  $stok_minimum = (int)($_POST['stok_minimum'] ?? 0);
  $satuan       = (int)($_POST['satuan'] ?? 0);

  if ($id_barang === '' || $nama_barang === '' || $jenis <= 0 || $satuan <= 0 || $stok_minimum < 0) {
    header('Location: ../../main.php?module=form_entri_barang&pesan=0');
    exit;
  }

  $nama_file = $_FILES['foto']['name'] ?? '';
  $tmp_file  = $_FILES['foto']['tmp_name'] ?? '';

  if (empty($nama_file)) {
    $stmt = $mysqli->prepare("INSERT INTO tbl_barang (id_barang, nama_barang, jenis, stok_minimum, satuan) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('ssiii', $id_barang, $nama_barang, $jenis, $stok_minimum, $satuan);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
      header('Location: ../../main.php?module=barang&pesan=1');
      exit;
    }
    die('Ada kesalahan pada query insert barang.');
  }

  // Validasi file gambar di server (ekstensi, MIME, dan ukuran maks 1 MB)
  $validation = validate_uploaded_image($_FILES['foto']);
  if (!$validation['ok']) {
    $_SESSION['flash_error'] = $validation['error'];
    header('Location: ../../main.php?module=form_entri_barang');
    exit;
  }

  $nama_file_enkripsi = bin2hex(random_bytes(20)) . '.' . $validation['ext'];
  $path = '../../images/' . $nama_file_enkripsi;

  if (move_uploaded_file($tmp_file, $path)) {
    $stmt = $mysqli->prepare("INSERT INTO tbl_barang (id_barang, nama_barang, jenis, stok_minimum, satuan, foto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssiiis', $id_barang, $nama_barang, $jenis, $stok_minimum, $satuan, $nama_file_enkripsi);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
      header('Location: ../../main.php?module=barang&pesan=1');
      exit;
    }
    @unlink($path);
    die('Ada kesalahan pada query insert barang.');
  }

  $_SESSION['flash_error'] = 'Gagal menyimpan file gambar yang diunggah.';
  header('Location: ../../main.php?module=form_entri_barang');
  exit;
}

header('Location: ../../main.php?module=barang');
exit;
