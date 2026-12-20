<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
send_security_headers(true);
require_login();

$stok = (($_GET['stok'] ?? 'Seluruh') === 'Minimum') ? 'Minimum' : 'Seluruh';
$no = 1;

if ($stok === 'Seluruh') {
  $filename = 'Laporan_Stok_Seluruh_Barang_' . date('Ymd') . '.csv';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          ORDER BY a.id_barang ASC";
} else {
  $filename = 'Laporan_Stok_Barang_Minimum_' . date('Ymd') . '.csv';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          WHERE a.stok <= a.stok_minimum
          ORDER BY a.id_barang ASC";
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['No', 'ID Barang', 'Nama Barang', 'Jenis Barang', 'Stok', 'Stok Minimum', 'Satuan', 'Status']);

$query = $mysqli->query($sql);
while ($data = $query->fetch_assoc()) {
  $cur = (int)$data['stok'];
  $min = (int)$data['stok_minimum'];
  $status = $cur <= 0 ? 'Habis' : ($cur <= $min ? 'Minimum' : 'Aman');
  fputcsv($out, [
    $no++,
    csv_safe($data['id_barang']),
    csv_safe($data['nama_barang']),
    csv_safe($data['nama_jenis']),
    $cur,
    $min,
    csv_safe($data['nama_satuan']),
    $status,
  ]);
}
fclose($out);
exit;
