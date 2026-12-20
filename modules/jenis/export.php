<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator', 'Admin Gudang']);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data-Jenis-Barang.xls");
?>
  <center>
    <h4>DATA JENIS BARANG</h4>
  </center>
  <table border="1">
    <thead>
      <tr style="background-color:#6861ce;color:#fff">
        <th height="30" align="center" vertical="center">No.</th>
        <th height="30" align="center" vertical="center">Jenis Barang</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = mysqli_query($mysqli, "SELECT nama_jenis FROM tbl_jenis ORDER BY nama_jenis ASC")
        or die('Ada kesalahan pada query tampil data.');
      while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
          <td width="70" align="center"><?php echo $no++; ?></td>
          <td width="500"><?php echo e($data['nama_jenis']); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
