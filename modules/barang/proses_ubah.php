<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_barang    = trim((string)($_POST['id_barang'] ?? ''));
  $nama_barang  = trim((string)($_POST['nama_barang'] ?? ''));
  $jenis        = (int)($_POST['jenis'] ?? 0);
  $stok_minimum = (int)($_POST['stok_minimum'] ?? 0);
  $satuan       = (int)($_POST['satuan'] ?? 0);

  if ($id_barang === '' || $nama_barang === '' || $jenis <= 0 || $satuan <= 0 || $stok_minimum < 0) {
    header('Location: ../../main.php?module=barang');
    exit;
  }

  $nama_file = $_FILES['foto']['name'] ?? '';
  $tmp_file  = $_FILES['foto']['tmp_name'] ?? '';

  if (empty($nama_file)) {
    $stmt = $mysqli->prepare("UPDATE tbl_barang SET nama_barang = ?, jenis = ?, stok_minimum = ?, satuan = ? WHERE id_barang = ?");
    $stmt->bind_param('siiis', $nama_barang, $jenis, $stok_minimum, $satuan, $id_barang);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
      header('Location: ../../main.php?module=barang&pesan=2');
      exit;
    }
    die('Ada kesalahan pada query update barang.');
  }

  // Validasi file gambar di server
  $validation = validate_uploaded_image($_FILES['foto']);
  if (!$validation['ok']) {
    $_SESSION['flash_error'] = $validation['error'];
    header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
    exit;
  }

  // Ambil nama foto lama untuk dihapus setelah foto baru berhasil disimpan
  $stmt_old = $mysqli->prepare("SELECT foto FROM tbl_barang WHERE id_barang = ? LIMIT 1");
  $stmt_old->bind_param('s', $id_barang);
  $stmt_old->execute();
  $old_data = $stmt_old->get_result()->fetch_assoc();
  $stmt_old->close();
  $foto_lama = $old_data['foto'] ?? '';

  $nama_file_enkripsi = bin2hex(random_bytes(20)) . '.' . $validation['ext'];
  $path = '../../images/' . $nama_file_enkripsi;

  if (move_uploaded_file($tmp_file, $path)) {
    $stmt = $mysqli->prepare("UPDATE tbl_barang SET nama_barang = ?, jenis = ?, stok_minimum = ?, satuan = ?, foto = ? WHERE id_barang = ?");
    $stmt->bind_param('siiiss', $nama_barang, $jenis, $stok_minimum, $satuan, $nama_file_enkripsi, $id_barang);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
      if (!empty($foto_lama) && $foto_lama !== 'no_image.png') {
        $old_path = '../../images/' . basename($foto_lama);
        if (is_file($old_path)) {
          @unlink($old_path);
        }
      }
      header('Location: ../../main.php?module=barang&pesan=2');
      exit;
    }
    @unlink($path);
    die('Ada kesalahan pada query update barang.');
  }

  $_SESSION['flash_error'] = 'Gagal menyimpan file gambar baru.';
  header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
  exit;
}

header('Location: ../../main.php?module=barang');
exit;
