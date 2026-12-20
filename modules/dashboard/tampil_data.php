<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

if (isset($_GET['pesan']) && $_GET['pesan'] == 1) {
  echo '<div class="alert alert-notify alert-secondary alert-dismissible fade show" role="alert">
          <span data-notify="icon" class="fas fa-user-alt"></span> 
          <span data-notify="title" class="text-secondary">Hi! ' . e($_SESSION['nama_user']) . '</span> 
          <span data-notify="message">Selamat Datang di Aplikasi Persediaan Barang Gudang Material.</span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>';
}

function count_table_rows(mysqli $mysqli, $table) {
  $allowed = ['tbl_barang', 'tbl_barang_masuk', 'tbl_barang_keluar', 'tbl_jenis', 'tbl_satuan', 'tbl_user'];
  if (!in_array($table, $allowed, true)) {
    return 0;
  }
  $res = $mysqli->query("SELECT COUNT(*) AS total FROM {$table}");
  $row = $res->fetch_assoc();
  return (int)($row['total'] ?? 0);
}

$jumlah_barang       = count_table_rows($mysqli, 'tbl_barang');
$jumlah_barang_masuk = count_table_rows($mysqli, 'tbl_barang_masuk');
$jumlah_barang_keluar = count_table_rows($mysqli, 'tbl_barang_keluar');
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-top flex-column flex-md-row">
        <div class="page-header text-white">
          <h4 class="page-title text-white"><i class="fas fa-home mr-2"></i> Dashboard</h4>
        </div>
      </div>
    </div>
  </div>
  <div class="page-inner mt--5">
    <div class="row row-card-no-pd mt--2">
      <!-- menampilkan informasi jumlah data barang -->
      <div class="col-sm-12 col-md-4">
        <div class="card card-stats card-round">
          <div class="card-body ">
            <div class="row">
              <div class="col-5">
                <div class="icon-big2 text-center">
                  <i class="flaticon-box-2 text-secondary"></i>
                </div>
              </div>
              <div class="col-7 col-stats">
                <div class="numbers">
                  <p class="card-category">Data Barang</p>
                  <h4 class="card-title"><?php echo number_format($jumlah_barang, 0, '', '.'); ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- menampilkan informasi jumlah data barang masuk -->
      <div class="col-sm-12 col-md-4">
        <div class="card card-stats card-round">
          <div class="card-body ">
            <div class="row">
              <div class="col-5">
                <div class="icon-big2 text-center">
                  <i class="flaticon-inbox text-success"></i>
                </div>
              </div>
              <div class="col-7 col-stats">
                <div class="numbers">
                  <p class="card-category">Data Barang Masuk</p>
                  <h4 class="card-title"><?php echo number_format($jumlah_barang_masuk, 0, '', '.'); ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- menampilkan informasi jumlah data barang keluar -->
      <div class="col-sm-12 col-md-4">
        <div class="card card-stats card-round">
          <div class="card-body">
            <div class="row">
              <div class="col-5">
                <div class="icon-big2 text-center">
                  <i class="flaticon-archive text-warning"></i>
                </div>
              </div>
              <div class="col-7 col-stats">
                <div class="numbers">
                  <p class="card-category">Data Barang Keluar</p>
                  <h4 class="card-title"><?php echo number_format($jumlah_barang_keluar, 0, '', '.'); ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
    if ($_SESSION['hak_akses'] != 'Kepala Gudang') {
      $is_admin_role       = ($_SESSION['hak_akses'] === 'Administrator');
      $col_cls             = $is_admin_role ? 'col-md-4' : 'col-md-6';
      $jumlah_jenis_barang = count_table_rows($mysqli, 'tbl_jenis');
      $jumlah_satuan       = count_table_rows($mysqli, 'tbl_satuan');
      $jumlah_user         = $is_admin_role ? count_table_rows($mysqli, 'tbl_user') : 0;
    ?>
      <!-- tampilkan informasi jumlah data jenis barang, satuan, dan user -->
      <div class="row">
        <div class="col-sm-12 <?php echo $col_cls; ?>">
          <div class="card card-stats card-round">
            <div class="card-body ">
              <div class="row align-items-center">
                <div class="col-icon">
                  <div class="icon-big text-center icon-warning bubble-shadow-small">
                    <i class="fas fa-clone"></i>
                  </div>
                </div>
                <div class="col col-stats ml-3 ml-sm-0">
                  <div class="numbers">
                    <p class="card-category">Data Jenis Barang</p>
                    <h4 class="card-title"><?php echo number_format($jumlah_jenis_barang, 0, '', '.'); ?></h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 <?php echo $col_cls; ?>">
          <div class="card card-stats card-round">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-icon">
                  <div class="icon-big text-center icon-info bubble-shadow-small">
                    <i class="fas fa-folder-open"></i>
                  </div>
                </div>
                <div class="col col-stats ml-3 ml-sm-0">
                  <div class="numbers">
                    <p class="card-category">Data Satuan</p>
                    <h4 class="card-title"><?php echo number_format($jumlah_satuan, 0, '', '.'); ?></h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php if ($is_admin_role) { ?>
          <div class="col-sm-12 col-md-4">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-success bubble-shadow-small">
                      <i class="fas fa-user-circle"></i>
                    </div>
                  </div>
                  <div class="col col-stats ml-3 ml-sm-0">
                    <div class="numbers">
                      <p class="card-category">Data User</p>
                      <h4 class="card-title"><?php echo number_format($jumlah_user, 0, '', '.'); ?></h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>

      <hr class="mt-1 pb-2">
    <?php } ?>
    
    <!-- menampilkan informasi stok barang yang telah mencapai batas minimum -->
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-info-circle mr-2"></i> Stok barang telah mencapai batas minimum</div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="basic-datatables" class="display table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">ID Barang</th>
                <th class="text-center">Nama Barang</th>
                <th class="text-center">Jenis Barang</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Satuan</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $query = $mysqli->query("SELECT a.id_barang, a.nama_barang, a.stok_minimum, a.stok, b.nama_jenis, c.nama_satuan
                                       FROM tbl_barang AS a
                                       INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
                                       INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
                                       WHERE a.stok <= a.stok_minimum
                                       ORDER BY a.id_barang ASC");
              while ($data = $query->fetch_assoc()) { ?>
                <tr>
                  <td width="50" class="text-center"><?php echo $no++; ?></td>
                  <td width="80" class="text-center"><?php echo e($data['id_barang']); ?></td>
                  <td width="200"><?php echo e($data['nama_barang']); ?></td>
                  <td width="150"><?php echo e($data['nama_jenis']); ?></td>
                  <td width="70" class="text-right"><span class="badge badge-warning"><?php echo (int)$data['stok']; ?></span></td>
                  <td width="70"><?php echo e($data['nama_satuan']); ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

