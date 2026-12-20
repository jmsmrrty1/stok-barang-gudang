<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator', 'Admin Gudang']);

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header('Content-Disposition: attachment; filename="Data-Satuan.xls"');
?>
  <center>
    <h4>DATA SATUAN</h4>
  </center>
  <table border="1">
    <thead>
      <tr style="background-color:#6861ce;color:#fff">
        <th height="30" align="center" vertical="center">No.</th>
        <th height="30" align="center" vertical="center">Satuan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = $mysqli->query("SELECT nama_satuan FROM tbl_satuan ORDER BY nama_satuan ASC");
      while ($data = $query->fetch_assoc()) { ?>
        <tr>
          <td width="70" align="center"><?php echo $no++; ?></td>
          <td width="500"><?php echo e_excel($data['nama_satuan']); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
