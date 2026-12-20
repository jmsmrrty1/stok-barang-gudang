<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_jenis   = (int)($_POST['id_jenis'] ?? 0);
  $nama_jenis = trim((string)($_POST['nama_jenis'] ?? ''));

  if ($id_jenis <= 0 || $nama_jenis === '' || mb_strlen($nama_jenis) > 50) {
    $_SESSION['flash_error'] = 'Data jenis barang tidak valid (maksimal 50 karakter).';
    header('Location: ../../main.php?module=form_ubah_jenis&id=' . $id_jenis);
    exit;
  }

  if (!record_exists($mysqli, 'jenis', $id_jenis)) {
    $_SESSION['flash_error'] = 'Data jenis barang tidak ditemukan.';
    header('Location: ../../main.php?module=jenis');
    exit;
  }

  try {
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
    $stmt->execute();
    $stmt->close();

    header('Location: ../../main.php?module=jenis&pesan=2');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=jenis&pesan=4&jenis=' . rawurlencode($nama_jenis));
      exit;
    }
    error_log('Update jenis error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal mengubah data jenis barang.';
    header('Location: ../../main.php?module=jenis');
    exit;
  }
}

header('Location: ../../main.php?module=jenis');
exit;
