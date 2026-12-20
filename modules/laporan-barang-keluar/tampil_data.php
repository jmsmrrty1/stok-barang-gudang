<?php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-file-export mr-2"></i> Laporan Barang Keluar</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a>Laporan</a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a>Barang Keluar</a></li>
        </ul>
      </div>
    </div>
  </div>

  <?php
  $csrf_invalid = isset($_POST['tampil']) && !verify_csrf($_POST['csrf_token'] ?? '');
  $is_tampil    = isset($_POST['tampil']) && !$csrf_invalid;
  if (!$is_tampil) { ?>
    <div class="page-inner mt--5">
      <?php if ($csrf_invalid) { ?>
        <div class="alert alert-danger" role="alert">
          <i class="fas fa-exclamation-triangle mr-2"></i>Token keamanan formulir tidak valid atau kedaluwarsa. Silakan ulangi.
        </div>
      <?php } ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Filter Data Barang Keluar</div>
        </div>
        <div class="card-body">
          <form action="?module=laporan_barang_keluar" method="post" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label>Tanggal Awal <span class="text-danger">*</span></label>
                  <input type="text" name="tanggal_awal" class="form-control date-picker" autocomplete="off" required>
                  <div class="invalid-feedback">Tanggal awal tidak boleh kosong.</div>
                </div>
              </div>

              <div class="col-lg-3">
                <div class="form-group">
                  <label>Tanggal Akhir <span class="text-danger">*</span></label>
                  <input type="text" name="tanggal_akhir" class="form-control date-picker" autocomplete="off" required>
                  <div class="invalid-feedback">Tanggal akhir tidak boleh kosong.</div>
                </div>
              </div>

              <div class="col-lg-2 pr-0">
                <div class="form-group pt-3">
                  <input type="submit" name="tampil" value="Tampilkan" class="btn btn-secondary btn-round btn-block mt-4">
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php
  } else {
    $tanggal_awal_raw  = trim((string)($_POST['tanggal_awal'] ?? ''));
    $tanggal_akhir_raw = trim((string)($_POST['tanggal_akhir'] ?? ''));
    $tanggal_awal_sql  = parse_valid_date($tanggal_awal_raw);
    $tanggal_akhir_sql = parse_valid_date($tanggal_akhir_raw);

    $date_error = null;
    if ($tanggal_awal_sql === null || $tanggal_akhir_sql === null) {
      $date_error = 'Format tanggal tidak valid. Gunakan format dd-mm-yyyy.';
    } elseif ($tanggal_awal_sql > $tanggal_akhir_sql) {
      $date_error = 'Tanggal awal tidak boleh lebih besar daripada tanggal akhir.';
    }

    $tanggal_awal_lbl  = $tanggal_awal_sql ? date('d-m-Y', strtotime($tanggal_awal_sql)) : $tanggal_awal_raw;
    $tanggal_akhir_lbl = $tanggal_akhir_sql ? date('d-m-Y', strtotime($tanggal_akhir_sql)) : $tanggal_akhir_raw;
  ?>
    <div class="page-inner mt--5">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Filter Data Barang Keluar</div>
        </div>
        <div class="card-body">
          <form action="?module=laporan_barang_keluar" method="post" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label>Tanggal Awal <span class="text-danger">*</span></label>
                  <input type="text" name="tanggal_awal" class="form-control date-picker" autocomplete="off" value="<?php echo e($tanggal_awal_lbl); ?>" required>
                  <div class="invalid-feedback">Tanggal awal tidak boleh kosong.</div>
                </div>
              </div>

              <div class="col-lg-3">
                <div class="form-group">
                  <label>Tanggal Akhir <span class="text-danger">*</span></label>
                  <input type="text" name="tanggal_akhir" class="form-control date-picker" autocomplete="off" value="<?php echo e($tanggal_akhir_lbl); ?>" required>
                  <div class="invalid-feedback">Tanggal akhir tidak boleh kosong.</div>
                </div>
              </div>

              <div class="col-lg-2 pr-0">
                <div class="form-group pt-3">
                  <input type="submit" name="tampil" value="Tampilkan" class="btn btn-secondary btn-round btn-block mt-4">
                </div>
              </div>

              <?php if ($date_error === null) { ?>
                <div class="col-lg-2 pr-0">
                  <div class="form-group pt-3">
                    <a href="modules/laporan-barang-keluar/cetak.php?tanggal_awal=<?php echo rawurlencode($tanggal_awal_lbl); ?>&tanggal_akhir=<?php echo rawurlencode($tanggal_akhir_lbl); ?>" target="_blank" class="btn btn-warning btn-round btn-block mt-4">
                      <span class="btn-label"><i class="fa fa-print mr-2"></i></span> Cetak
                    </a>
                  </div>
                </div>

                <div class="col-lg-2 pl-0">
                  <div class="form-group pt-3">
                    <a href="modules/laporan-barang-keluar/export.php?tanggal_awal=<?php echo rawurlencode($tanggal_awal_lbl); ?>&tanggal_akhir=<?php echo rawurlencode($tanggal_akhir_lbl); ?>" target="_blank" class="btn btn-success btn-round btn-block mt-4">
                      <span class="btn-label"><i class="fa fa-file-excel mr-2"></i></span> Export
                    </a>
                  </div>
                </div>
              <?php } ?>
            </div>
          </form>
        </div>
      </div>

      <?php if ($date_error !== null) { ?>
        <div class="alert alert-danger" role="alert">
          <i class="fas fa-exclamation-triangle mr-2"></i><?php echo e($date_error); ?>
        </div>
      <?php } else { ?>
        <div class="card">
          <div class="card-header">
            <div class="card-title">
              <i class="fas fa-file-alt mr-2"></i> Laporan Data Barang Keluar Tanggal <strong><?php echo e($tanggal_awal_lbl); ?></strong> s.d. <strong><?php echo e($tanggal_akhir_lbl); ?></strong>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="basic-datatables" class="display table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th class="text-center">No.</th>
                    <th class="text-center">ID Transaksi</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Barang</th>
                    <th class="text-center">Jumlah Keluar</th>
                    <th class="text-center">Satuan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  $stmt = $mysqli->prepare("SELECT a.id_transaksi, a.tanggal, a.barang, a.jumlah, b.nama_barang, c.nama_satuan
                                            FROM tbl_barang_keluar AS a
                                            INNER JOIN tbl_barang AS b ON a.barang = b.id_barang
                                            INNER JOIN tbl_satuan AS c ON b.satuan = c.id_satuan
                                            WHERE a.tanggal BETWEEN ? AND ?
                                            ORDER BY a.id_transaksi ASC");
                  $stmt->bind_param('ss', $tanggal_awal_sql, $tanggal_akhir_sql);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  while ($data = $result->fetch_assoc()) { ?>
                    <tr>
                      <td width="50" class="text-center"><?php echo $no++; ?></td>
                      <td width="90" class="text-center"><?php echo e($data['id_transaksi']); ?></td>
                      <td width="70" class="text-center"><?php echo e(date('d-m-Y', strtotime($data['tanggal']))); ?></td>
                      <td width="220"><?php echo e($data['barang'] . ' - ' . $data['nama_barang']); ?></td>
                      <td width="100" class="text-right"><?php echo number_format((int)$data['jumlah'], 0, '', '.'); ?></td>
                      <td width="60"><?php echo e($data['nama_satuan']); ?></td>
                    </tr>
                  <?php }
                  $stmt->close(); ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } ?>
