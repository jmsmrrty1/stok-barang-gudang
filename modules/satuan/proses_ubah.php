<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_satuan   = (int)($_POST['id_satuan'] ?? 0);
  $nama_satuan = trim((string)($_POST['nama_satuan'] ?? ''));

  if ($id_satuan <= 0 || $nama_satuan === '' || mb_strlen($nama_satuan) > 30) {
    $_SESSION['flash_error'] = 'Data satuan tidak valid (maksimal 30 karakter).';
    header('Location: ../../main.php?module=form_ubah_satuan&id=' . $id_satuan);
    exit;
  }

  if (!record_exists($mysqli, 'satuan', $id_satuan)) {
    $_SESSION['flash_error'] = 'Data satuan tidak ditemukan.';
    header('Location: ../../main.php?module=satuan');
    exit;
  }

  try {
    $stmt = $mysqli->prepare("SELECT 1 FROM tbl_satuan WHERE nama_satuan = ? AND id_satuan != ? LIMIT 1");
    $stmt->bind_param('si', $nama_satuan, $id_satuan);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($exists) {
      header('Location: ../../main.php?module=satuan&pesan=4&satuan=' . rawurlencode($nama_satuan));
      exit;
    }

    $stmt = $mysqli->prepare("UPDATE tbl_satuan SET nama_satuan = ? WHERE id_satuan = ?");
    $stmt->bind_param('si', $nama_satuan, $id_satuan);
    $stmt->execute();
    $stmt->close();

    header('Location: ../../main.php?module=satuan&pesan=2');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=satuan&pesan=4&satuan=' . rawurlencode($nama_satuan));
      exit;
    }
    error_log('Update satuan error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal mengubah data satuan.';
    header('Location: ../../main.php?module=satuan');
    exit;
  }
}

header('Location: ../../main.php?module=satuan');
exit;
