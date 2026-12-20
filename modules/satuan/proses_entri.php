<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_satuan = trim((string)($_POST['nama_satuan'] ?? ''));
  if ($nama_satuan === '' || mb_strlen($nama_satuan) > 30) {
    $_SESSION['flash_error'] = 'Nama satuan wajib diisi (maksimal 30 karakter).';
    header('Location: ../../main.php?module=form_entri_satuan');
    exit;
  }

  try {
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
    $stmt->execute();
    $stmt->close();

    header('Location: ../../main.php?module=satuan&pesan=1');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=satuan&pesan=4&satuan=' . rawurlencode($nama_satuan));
      exit;
    }
    error_log('Insert satuan error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data satuan.';
    header('Location: ../../main.php?module=form_entri_satuan');
    exit;
  }
}

header('Location: ../../main.php?module=satuan');
exit;
