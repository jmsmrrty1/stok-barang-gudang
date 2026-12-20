<?php
session_start();

require_once "../../config/security.php";
require_login();

require_once "../../assets/js/plugin/dompdf/autoload.inc.php";
use Dompdf\Dompdf;

require_once "../../config/database.php";
require_once "../../helper/fungsi_tanggal_indo.php";

$stok = (($_GET['stok'] ?? 'Seluruh') === 'Minimum') ? 'Minimum' : 'Seluruh';
$no = 1;

$dompdf = new Dompdf();
$options = $dompdf->getOptions();
$options->setIsRemoteEnabled(true);
$options->setChroot(realpath(__DIR__ . '/../../'));
$dompdf->setOptions($options);

if ($stok === 'Seluruh') {
  $title = 'Laporan Stok Seluruh Barang';
  $heading = 'LAPORAN STOK SELURUH BARANG';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          ORDER BY a.id_barang ASC";
} else {
  $title = 'Laporan Stok Barang Minimum';
  $heading = 'LAPORAN STOK BARANG YANG MENCAPAI BATAS MINIMUM';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          WHERE a.stok <= a.stok_minimum
          ORDER BY a.id_barang ASC";
}

$html = '<!DOCTYPE html>
<html>
<head>
  <title>' . e($title) . '</title>
  <link rel="stylesheet" href="../../assets/css/laporan.css">
</head>
<body class="text-dark">
  <div class="text-center mb-4">
    <h1>' . e($heading) . '</h1>
  </div>
  <hr>
  <div class="mt-4">
    <table class="table table-bordered" width="100%" cellspacing="0">
      <thead class="bg-secondary text-white text-center">
        <tr>
          <th>No.</th>
          <th>ID Barang</th>
          <th>Nama Barang</th>
          <th>Jenis Barang</th>
          <th>Stok</th>
          <th>Satuan</th>
        </tr>
      </thead>
      <tbody class="text-dark">';

$query = mysqli_query($mysqli, $sql) or die('Ada kesalahan pada query tampil data.');
while ($data = mysqli_fetch_assoc($query)) {
  $html .= '<tr>
              <td width="50" class="text-center">' . $no++ . '</td>
              <td width="80" class="text-center">' . e($data['id_barang']) . '</td>
              <td width="200">' . e($data['nama_barang']) . '</td>
              <td width="140">' . e($data['nama_jenis']) . '</td>';
  if ($stok === 'Seluruh' && (int)$data['stok'] <= (int)$data['stok_minimum']) {
    $html .= '<td width="70" class="text-right"><span class="badge badge-warning">' . (int)$data['stok'] . '</span></td>';
  } else {
    $html .= '<td width="70" class="text-right">' . (int)$data['stok'] . '</td>';
  }
  $html .= '  <td width="80">' . e($data['nama_satuan']) . '</td>
            </tr>';
}

$html .= '</tbody>
    </table>
  </div>
  <div class="text-right mt-5">............, ' . e(tanggal_indo(date('Y-m-d'))) . '</div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream($title . '.pdf', array('Attachment' => 0));
