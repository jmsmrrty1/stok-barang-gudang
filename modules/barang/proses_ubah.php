<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_barang    = trim((string)($_POST['id_barang'] ?? ''));
  $nama_barang  = trim((string)($_POST['nama_barang'] ?? ''));
  $jenis        = (int)($_POST['jenis'] ?? 0);
  $stok_minimum = filter_var($_POST['stok_minimum'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
  $satuan       = (int)($_POST['satuan'] ?? 0);

  if ($id_barang === '' || $nama_barang === '' || mb_strlen($nama_barang) > 100 || $jenis <= 0 || $satuan <= 0 || $stok_minimum === false) {
    $_SESSION['flash_error'] = 'Data barang tidak valid. Pastikan semua field wajib diisi dengan benar.';
    header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
    exit;
  }

  if (!record_exists($mysqli, 'barang', $id_barang)) {
    $_SESSION['flash_error'] = 'Data barang tidak ditemukan.';
    header('Location: ../../main.php?module=barang');
    exit;
  }

  if (!record_exists($mysqli, 'jenis', $jenis) || !record_exists($mysqli, 'satuan', $satuan)) {
    $_SESSION['flash_error'] = 'Jenis barang atau satuan yang dipilih tidak ditemukan.';
    header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
    exit;
  }

  $nama_file = $_FILES['foto']['name'] ?? '';
  $tmp_file  = $_FILES['foto']['tmp_name'] ?? '';

  if ($nama_file === '') {
    try {
      $stmt = $mysqli->prepare("UPDATE tbl_barang SET nama_barang = ?, jenis = ?, stok_minimum = ?, satuan = ? WHERE id_barang = ?");
      $stmt->bind_param('siiis', $nama_barang, $jenis, $stok_minimum, $satuan, $id_barang);
      $stmt->execute();
      $stmt->close();

      header('Location: ../../main.php?module=barang&pesan=2');
      exit;
    } catch (Throwable $e) {
      error_log('Update barang error: ' . $e->getMessage());
      $_SESSION['flash_error'] = 'Gagal mengubah data barang.';
      header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
      exit;
    }
  }

  $validation = validate_uploaded_image($_FILES['foto']);
  if (!$validation['ok']) {
    $_SESSION['flash_error'] = $validation['error'];
    header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
    exit;
  }

  $nama_file_enkripsi = bin2hex(random_bytes(20)) . '.' . $validation['ext'];
  $mysqli->begin_transaction();
  $path = '../../images/' . $nama_file_enkripsi;
  $moved = false;
  try {
    $stmt_old = $mysqli->prepare("SELECT foto FROM tbl_barang WHERE id_barang = ? FOR UPDATE");
    $stmt_old->bind_param('s', $id_barang);
    $stmt_old->execute();
    $old_data = $stmt_old->get_result()->fetch_assoc();
    $stmt_old->close();

    if (!$old_data) {
      $mysqli->rollback();
      $_SESSION['flash_error'] = 'Data barang tidak ditemukan.';
      header('Location: ../../main.php?module=barang');
      exit;
    }
    $foto_lama = $old_data['foto'] ?? '';

    if (!move_uploaded_file($tmp_file, $path)) {
      $mysqli->rollback();
      $_SESSION['flash_error'] = 'Gagal menyimpan file gambar baru.';
      header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
      exit;
    }
    $moved = true;

    $stmt = $mysqli->prepare("UPDATE tbl_barang SET nama_barang = ?, jenis = ?, stok_minimum = ?, satuan = ?, foto = ? WHERE id_barang = ?");
    $stmt->bind_param('siiiss', $nama_barang, $jenis, $stok_minimum, $satuan, $nama_file_enkripsi, $id_barang);
    $stmt->execute();
    $stmt->close();
    $mysqli->commit();

    if (!empty($foto_lama) && $foto_lama !== 'no_image.png') {
      $old_path = '../../images/' . basename($foto_lama);
      if (is_file($old_path)) {
        @unlink($old_path);
      }
    }
    header('Location: ../../main.php?module=barang&pesan=2');
    exit;
  } catch (Throwable $e) {
    $mysqli->rollback();
    if ($moved && is_file($path)) {
      @unlink($path);
    }
    error_log('Update barang+foto error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal mengubah data barang.';
    header('Location: ../../main.php?module=form_ubah_barang&id=' . rawurlencode($id_barang));
    exit;
  }
}

header('Location: ../../main.php?module=barang');
exit;
