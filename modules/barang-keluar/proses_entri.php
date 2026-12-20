<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $tanggal_keluar = parse_valid_date($_POST['tanggal'] ?? '');
  $barang         = trim((string)($_POST['barang'] ?? ''));
  $jumlah         = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);

  if ($tanggal_keluar === null) {
    $_SESSION['flash_error'] = 'Format tanggal keluar tidak valid.';
    header('Location: ../../main.php?module=form_entri_barang_keluar');
    exit;
  }

  if ($barang === '' || $jumlah === false) {
    $_SESSION['flash_error'] = 'Jumlah keluar harus lebih dari 0.';
    header('Location: ../../main.php?module=form_entri_barang_keluar');
    exit;
  }

  // Validasi stok di sisi server dalam transaksi database agar stok tidak pernah negatif
  $mysqli->begin_transaction();
  try {
    $stmt_cek = $mysqli->prepare("SELECT stok FROM tbl_barang WHERE id_barang = ? FOR UPDATE");
    $stmt_cek->bind_param('s', $barang);
    $stmt_cek->execute();
    $row = $stmt_cek->get_result()->fetch_assoc();
    $stmt_cek->close();

    if (!$row) {
      $mysqli->rollback();
      $_SESSION['flash_error'] = 'Data barang tidak ditemukan.';
      header('Location: ../../main.php?module=form_entri_barang_keluar');
      exit;
    }

    if ($jumlah > (int)$row['stok']) {
      $mysqli->rollback();
      $_SESSION['flash_error'] = 'Stok tidak mencukupi. Sisa stok tersedia: ' . (int)$row['stok'] . '.';
      header('Location: ../../main.php?module=form_entri_barang_keluar');
      exit;
    }

    $id_transaksi = generate_next_code($mysqli, 'keluar', true);

    $stmt_ins = $mysqli->prepare("INSERT INTO tbl_barang_keluar (id_transaksi, tanggal, barang, jumlah) VALUES (?, ?, ?, ?)");
    $stmt_ins->bind_param('sssi', $id_transaksi, $tanggal_keluar, $barang, $jumlah);
    $stmt_ins->execute();
    $stmt_ins->close();

    $mysqli->commit();
    header('Location: ../../main.php?module=barang_keluar&pesan=1');
    exit;
  } catch (Throwable $e) {
    $mysqli->rollback();
    error_log('Insert barang keluar error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data barang keluar.';
    header('Location: ../../main.php?module=form_entri_barang_keluar');
    exit;
  }
}

header('Location: ../../main.php?module=barang_keluar');
exit;
