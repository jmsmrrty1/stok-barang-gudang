<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";
require_once "../../helper/fungsi_tanggal_indo.php";

require_login();

$stok = (($_GET['stok'] ?? 'Seluruh') === 'Minimum') ? 'Minimum' : 'Seluruh';
$no = 1;

if ($stok === 'Seluruh') {
  $filename = 'Laporan Stok Seluruh Barang.xls';
  $heading = 'LAPORAN STOK SELURUH BARANG';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          ORDER BY a.id_barang ASC";
} else {
  $filename = 'Laporan Stok Barang Minimum.xls';
  $heading = 'LAPORAN STOK BARANG YANG MENCAPAI BATAS MINIMUM';
  $sql = "SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
          FROM tbl_barang AS a
          INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
          INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
          WHERE a.stok <= a.stok_minimum
          ORDER BY a.id_barang ASC";
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=" . $filename);
?>
  <center>
    <h4><?php echo e($heading); ?></h4>
  </center>
  <table border="1">
    <thead>
      <tr style="background-color:#6861ce;color:#fff">
        <th height="30" align="center" vertical="center">No.</th>
        <th height="30" align="center" vertical="center">ID Barang</th>
        <th height="30" align="center" vertical="center">Nama Barang</th>
        <th height="30" align="center" vertical="center">Jenis Barang</th>
        <th height="30" align="center" vertical="center">Stok</th>
        <th height="30" align="center" vertical="center">Satuan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $query = mysqli_query($mysqli, $sql) or die('Ada kesalahan pada query tampil data.');
      while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
          <td width="70" align="center"><?php echo $no++; ?></td>
          <td width="120" align="center"><?php echo e($data['id_barang']); ?></td>
          <td width="300"><?php echo e($data['nama_barang']); ?></td>
          <td width="200"><?php echo e($data['nama_jenis']); ?></td>
          <?php if ($stok === 'Seluruh' && (int)$data['stok'] <= (int)$data['stok_minimum']) { ?>
            <td style="background-color:#ffad46;color:#fff" width="100" align="right"><?php echo (int)$data['stok']; ?></td>
          <?php } else { ?>
            <td width="100" align="right"><?php echo (int)$data['stok']; ?></td>
          <?php } ?>
          <td width="150"><?php echo e($data['nama_satuan']); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <br>
  <div style="text-align:right">............, <?php echo e(tanggal_indo(date('Y-m-d'))); ?></div>
