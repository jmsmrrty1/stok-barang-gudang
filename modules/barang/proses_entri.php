<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_barang  = trim((string)($_POST['nama_barang'] ?? ''));
  $jenis        = (int)($_POST['jenis'] ?? 0);
  $stok_minimum = filter_var($_POST['stok_minimum'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
  $satuan       = (int)($_POST['satuan'] ?? 0);

  if ($nama_barang === '' || mb_strlen($nama_barang) > 100 || $jenis <= 0 || $satuan <= 0 || $stok_minimum === false) {
    $_SESSION['flash_error'] = 'Data barang tidak valid. Pastikan semua field wajib diisi dengan benar.';
    header('Location: ../../main.php?module=form_entri_barang');
    exit;
  }

  if (!record_exists($mysqli, 'jenis', $jenis) || !record_exists($mysqli, 'satuan', $satuan)) {
    $_SESSION['flash_error'] = 'Jenis barang atau satuan yang dipilih tidak ditemukan.';
    header('Location: ../../main.php?module=form_entri_barang');
    exit;
  }

  $nama_file = $_FILES['foto']['name'] ?? '';
  $tmp_file  = $_FILES['foto']['tmp_name'] ?? '';
  $nama_file_enkripsi = null;
  $uploaded_path = null;

  if ($nama_file !== '') {
    $validation = validate_uploaded_image($_FILES['foto']);
    if (!$validation['ok']) {
      $_SESSION['flash_error'] = $validation['error'];
      header('Location: ../../main.php?module=form_entri_barang');
      exit;
    }

    $nama_file_enkripsi = bin2hex(random_bytes(20)) . '.' . $validation['ext'];
    $uploaded_path = '../../images/' . $nama_file_enkripsi;
    if (!move_uploaded_file($tmp_file, $uploaded_path)) {
      $_SESSION['flash_error'] = 'Gagal menyimpan file gambar yang diunggah.';
      header('Location: ../../main.php?module=form_entri_barang');
      exit;
    }
  }

  $mysqli->begin_transaction();
  try {
    $id_barang = generate_next_code($mysqli, 'barang', true);

    if ($nama_file_enkripsi === null) {
      $stmt = $mysqli->prepare("INSERT INTO tbl_barang (id_barang, nama_barang, jenis, stok_minimum, satuan) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param('ssiii', $id_barang, $nama_barang, $jenis, $stok_minimum, $satuan);
    } else {
      $stmt = $mysqli->prepare("INSERT INTO tbl_barang (id_barang, nama_barang, jenis, stok_minimum, satuan, foto) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->bind_param('ssiiis', $id_barang, $nama_barang, $jenis, $stok_minimum, $satuan, $nama_file_enkripsi);
    }
    $stmt->execute();
    $stmt->close();
    $mysqli->commit();

    header('Location: ../../main.php?module=barang&pesan=1');
    exit;
  } catch (Throwable $e) {
    $mysqli->rollback();
    if ($uploaded_path !== null && is_file($uploaded_path)) {
      @unlink($uploaded_path);
    }
    error_log('Insert barang error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data barang. Silakan coba lagi.';
    header('Location: ../../main.php?module=form_entri_barang');
    exit;
  }
}

header('Location: ../../main.php?module=barang');
exit;
