<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $tanggal_masuk = parse_valid_date($_POST['tanggal'] ?? '');
  $barang        = trim((string)($_POST['barang'] ?? ''));
  $jumlah        = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

  if ($tanggal_masuk === null) {
    $_SESSION['flash_error'] = 'Format tanggal masuk tidak valid.';
    header('Location: ../../main.php?module=form_entri_barang_masuk');
    exit;
  }

  if ($barang === '' || $jumlah === false) {
    $_SESSION['flash_error'] = 'Data barang masuk tidak valid. Jumlah harus lebih dari 0.';
    header('Location: ../../main.php?module=form_entri_barang_masuk');
    exit;
  }

  $mysqli->begin_transaction();
  try {
    $stmt_cek = $mysqli->prepare("SELECT 1 FROM tbl_barang WHERE id_barang = ? FOR UPDATE");
    $stmt_cek->bind_param('s', $barang);
    $stmt_cek->execute();
    $exists = $stmt_cek->get_result()->num_rows > 0;
    $stmt_cek->close();

    if (!$exists) {
      $mysqli->rollback();
      $_SESSION['flash_error'] = 'Data barang tidak ditemukan.';
      header('Location: ../../main.php?module=form_entri_barang_masuk');
      exit;
    }

    $id_transaksi = generate_next_code($mysqli, 'masuk', true);

    $stmt = $mysqli->prepare("INSERT INTO tbl_barang_masuk (id_transaksi, tanggal, barang, jumlah) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sssi', $id_transaksi, $tanggal_masuk, $barang, $jumlah);
    $stmt->execute();
    $stmt->close();

    $mysqli->commit();
    header('Location: ../../main.php?module=barang_masuk&pesan=1');
    exit;
  } catch (Throwable $e) {
    $mysqli->rollback();
    error_log('Insert barang masuk error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data barang masuk.';
    header('Location: ../../main.php?module=form_entri_barang_masuk');
    exit;
  }
}

header('Location: ../../main.php?module=barang_masuk');
exit;
