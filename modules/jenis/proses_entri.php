<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_jenis = trim((string)($_POST['nama_jenis'] ?? ''));
  if ($nama_jenis === '' || mb_strlen($nama_jenis) > 50) {
    $_SESSION['flash_error'] = 'Nama jenis barang wajib diisi (maksimal 50 karakter).';
    header('Location: ../../main.php?module=form_entri_jenis');
    exit;
  }

  try {
    $stmt = $mysqli->prepare("SELECT 1 FROM tbl_jenis WHERE nama_jenis = ? LIMIT 1");
    $stmt->bind_param('s', $nama_jenis);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($exists) {
      header('Location: ../../main.php?module=jenis&pesan=4&jenis=' . rawurlencode($nama_jenis));
      exit;
    }

    $stmt = $mysqli->prepare("INSERT INTO tbl_jenis (nama_jenis) VALUES (?)");
    $stmt->bind_param('s', $nama_jenis);
    $stmt->execute();
    $stmt->close();

    header('Location: ../../main.php?module=jenis&pesan=1');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=jenis&pesan=4&jenis=' . rawurlencode($nama_jenis));
      exit;
    }
    error_log('Insert jenis error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data jenis barang.';
    header('Location: ../../main.php?module=form_entri_jenis');
    exit;
  }
}

header('Location: ../../main.php?module=jenis');
exit;
