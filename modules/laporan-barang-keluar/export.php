<?php
require_once "../../config/database.php";
require_once "../../config/security.php";
require_once "../../helper/fungsi_tanggal_indo.php";

start_secure_session();
require_login();

$tanggal_awal_sql  = parse_valid_date($_GET['tanggal_awal'] ?? '') ?? date('Y-m-d');
$tanggal_akhir_sql = parse_valid_date($_GET['tanggal_akhir'] ?? '') ?? date('Y-m-d');
if ($tanggal_awal_sql > $tanggal_akhir_sql) {
  [$tanggal_awal_sql, $tanggal_akhir_sql] = [$tanggal_akhir_sql, $tanggal_awal_sql];
}
$tanggal_awal_lbl  = date('d-m-Y', strtotime($tanggal_awal_sql));
$tanggal_akhir_lbl = date('d-m-Y', strtotime($tanggal_akhir_sql));

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header('Content-Disposition: attachment; filename="Laporan Data Barang Keluar.xls"');
?>
  <center>
    <h4>
      LAPORAN DATA BARANG KELUAR<br>
      Tanggal <?php echo e($tanggal_awal_lbl); ?> s.d <?php echo e($tanggal_akhir_lbl); ?>
    </h4>
  </center>
  <table border="1">
    <thead>
      <tr style="background-color:#6861ce;color:#fff">
        <th height="30" align="center" vertical="center">No.</th>
        <th height="30" align="center" vertical="center">ID Transaksi</th>
        <th height="30" align="center" vertical="center">Tanggal</th>
        <th height="30" align="center" vertical="center">Barang</th>
        <th height="30" align="center" vertical="center">Jumlah Keluar</th>
        <th height="30" align="center" vertical="center">Satuan</th>
      </tr>
    </thead>
    <tbody>
      <?php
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
      while ($data = $result->fetch_assoc()) { ?>
        <tr>
          <td width="70" align="center"><?php echo $no++; ?></td>
          <td width="150" align="center"><?php echo e_excel($data['id_transaksi']); ?></td>
          <td width="130" align="center"><?php echo e_excel(date('d-m-Y', strtotime($data['tanggal']))); ?></td>
          <td width="300"><?php echo e_excel($data['barang'] . ' - ' . $data['nama_barang']); ?></td>
          <td width="130" align="right"><?php echo number_format((int)$data['jumlah'], 0, '', '.'); ?></td>
          <td width="130"><?php echo e_excel($data['nama_satuan']); ?></td>
        </tr>
      <?php }
      $stmt->close(); ?>
    </tbody>
  </table>
  <br>
  <div style="text-align:right">............, <?php echo e(tanggal_indo(date('Y-m-d'))); ?></div>
