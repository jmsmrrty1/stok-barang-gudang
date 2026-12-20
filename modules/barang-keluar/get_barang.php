<?php
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest')) {
  require_once "../../config/database.php";
  require_once "../../config/security.php";

  start_secure_session();
  send_security_headers(true);
  require_ajax_roles(['Administrator', 'Admin Gudang']);

  if (isset($_GET['id_barang'])) {
    $id_barang = trim((string)$_GET['id_barang']);

    $stmt = $mysqli->prepare("SELECT a.stok, b.nama_satuan FROM tbl_barang AS a INNER JOIN tbl_satuan AS b ON a.satuan = b.id_satuan WHERE a.id_barang = ? LIMIT 1");
    $stmt->bind_param('s', $id_barang);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data ?: null);
    exit;
  }
} else {
  header('Location: ../../404.html');
  exit;
}
