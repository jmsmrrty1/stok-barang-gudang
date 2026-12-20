<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
send_security_headers(true);
require_login();

$tanggal_awal_sql  = parse_valid_date($_GET['tanggal_awal'] ?? '');
$tanggal_akhir_sql = parse_valid_date($_GET['tanggal_akhir'] ?? '');
if ($tanggal_awal_sql === null || $tanggal_akhir_sql === null || $tanggal_awal_sql > $tanggal_akhir_sql) {
  http_response_code(400);
  exit('Parameter rentang tanggal laporan tidak valid.');
}

$filename = 'Laporan_Barang_Keluar_' . str_replace('-', '', $tanggal_awal_sql) . '_' . str_replace('-', '', $tanggal_akhir_sql) . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['No', 'ID Transaksi', 'Tanggal', 'ID Barang', 'Nama Barang', 'Jumlah Keluar', 'Satuan']);

$stmt = $mysqli->prepare("SELECT a.id_transaksi, a.tanggal, a.barang, a.jumlah, b.nama_barang, c.nama_satuan
                          FROM tbl_barang_keluar AS a
                          INNER JOIN tbl_barang AS b ON a.barang = b.id_barang
                          INNER JOIN tbl_satuan AS c ON b.satuan = c.id_satuan
                          WHERE a.tanggal BETWEEN ? AND ?
                          ORDER BY a.id_transaksi ASC");
$stmt->bind_param('ss', $tanggal_awal_sql, $tanggal_akhir_sql);
$stmt->execute();
$result = $stmt->get_result();

$no = 1;
while ($data = $result->fetch_assoc()) {
  fputcsv($out, [
    $no++,
    csv_safe($data['id_transaksi']),
    csv_safe(date('d-m-Y', strtotime($data['tanggal']))),
    csv_safe($data['barang']),
    csv_safe($data['nama_barang']),
    (int)$data['jumlah'],
    csv_safe($data['nama_satuan']),
  ]);
}
$stmt->close();
fclose($out);
exit;
