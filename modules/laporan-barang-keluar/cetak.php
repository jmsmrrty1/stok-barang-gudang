<?php
require_once "../../config/database.php";
require_once "../../config/security.php";
require_once "../../helper/fungsi_tanggal_indo.php";

start_secure_session();
send_security_headers(true);
require_login();

require_once "../../vendor/dompdf/autoload.inc.php";
use Dompdf\Dompdf;

$tanggal_awal_sql  = parse_valid_date($_GET['tanggal_awal'] ?? '');
$tanggal_akhir_sql = parse_valid_date($_GET['tanggal_akhir'] ?? '');
if ($tanggal_awal_sql === null || $tanggal_akhir_sql === null || $tanggal_awal_sql > $tanggal_akhir_sql) {
  http_response_code(400);
  exit('Parameter rentang tanggal laporan tidak valid.');
}
$tanggal_awal_lbl  = date('d-m-Y', strtotime($tanggal_awal_sql));
$tanggal_akhir_lbl = date('d-m-Y', strtotime($tanggal_akhir_sql));

$dompdf = new Dompdf();
$options = $dompdf->getOptions();
$options->setIsRemoteEnabled(false);
$options->setChroot(realpath(__DIR__ . '/../../'));
$dompdf->setOptions($options);

$html = '<!DOCTYPE html>
<html>
<head>
  <title>Laporan Data Barang Keluar</title>
  <link href="../../assets/css/laporan.css" rel="stylesheet">
</head>
<body class="text-dark">
  <div class="text-center">
    <h2>LAPORAN DATA BARANG KELUAR</h2>
    <span>Tanggal ' . e($tanggal_awal_lbl) . ' s.d. ' . e($tanggal_akhir_lbl) . '</span>
  </div>
  <hr>
  <div class="mt-4">
    <table class="table table-bordered" width="100%" cellspacing="0">
      <thead class="bg-secondary text-white text-center">
        <tr>
          <th>No.</th>
          <th>ID Transaksi</th>
          <th>Tanggal</th>
          <th>Barang</th>
          <th>Jumlah Keluar</th>
          <th>Satuan</th>
        </tr>
      </thead>
      <tbody class="text-dark">';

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
  $html .= '<tr>
              <td width="50" class="text-center">' . $no++ . '</td>
              <td width="90" class="text-center">' . e($data['id_transaksi']) . '</td>
              <td width="70" class="text-center">' . e(date('d-m-Y', strtotime($data['tanggal']))) . '</td>
              <td width="220">' . e($data['barang'] . ' - ' . $data['nama_barang']) . '</td>
              <td width="70" class="text-right">' . number_format((int)$data['jumlah'], 0, '', '.') . '</td>
              <td width="70">' . e($data['nama_satuan']) . '</td>
            </tr>';
}
$stmt->close();

$html .= '</tbody>
    </table>
  </div>
  <div class="text-right mt-5">............, ' . e(tanggal_indo(date('Y-m-d'))) . '</div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('Laporan Data Barang Keluar.pdf', array('Attachment' => 0));
