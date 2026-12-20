<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

$data = null;
if (isset($_GET['id'])) {
  $id_barang = trim((string)$_GET['id']);
  if ($id_barang !== '') {
    $stmt = $mysqli->prepare("SELECT a.id_barang, a.nama_barang, a.jenis, a.stok_minimum, a.stok, a.satuan, a.foto, b.nama_jenis, c.nama_satuan
                              FROM tbl_barang AS a
                              INNER JOIN tbl_jenis AS b ON a.jenis = b.id_jenis
                              INNER JOIN tbl_satuan AS c ON a.satuan = c.id_satuan
                              WHERE a.id_barang = ? LIMIT 1");
    $stmt->bind_param('s', $id_barang);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
  }
}
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-45">
      <div class="d-flex align-items-left align-items-md-top flex-column flex-md-row">
        <div class="page-header text-white">
          <h4 class="page-title text-white"><i class="fas fa-clone mr-2"></i> Barang</h4>
          <ul class="breadcrumbs">
            <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item"><a href="?module=barang" class="text-white">Barang</a></li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item"><a>Detail</a></li>
          </ul>
        </div>
        <div class="ml-md-auto py-2 py-md-0">
          <a href="?module=barang" class="btn btn-secondary btn-round">
            <span class="btn-label"><i class="far fa-arrow-alt-circle-left mr-2"></i></span> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="page-inner mt--5">
    <?php if (!$data) { ?>
      <div class="card">
        <div class="card-body text-center py-5">
          <h4 class="text-danger">Data barang tidak ditemukan.</h4>
          <a href="?module=barang" class="btn btn-secondary btn-round mt-3">Kembali ke Data Barang</a>
        </div>
      </div>
    <?php } else { ?>
      <div class="row">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <div class="card-title">Detail Data Barang</div>
            </div>
            <div class="card-body">
              <table class="table table-striped">
                <tr>
                  <td width="120">ID Barang</td>
                  <td width="10">:</td>
                  <td><?php echo e($data['id_barang']); ?></td>
                </tr>
                <tr>
                  <td>Nama Barang</td>
                  <td>:</td>
                  <td><?php echo e($data['nama_barang']); ?></td>
                </tr>
                <tr>
                  <td>Jenis Barang</td>
                  <td>:</td>
                  <td><?php echo e($data['nama_jenis']); ?></td>
                </tr>
                <tr>
                  <td>Stok Minimum</td>
                  <td>:</td>
                  <td><?php echo (int)$data['stok_minimum']; ?></td>
                </tr>
                <tr>
                  <td>Stok</td>
                  <td>:</td>
                  <td><?php echo (int)$data['stok']; ?></td>
                </tr>
                <tr>
                  <td>Satuan</td>
                  <td>:</td>
                  <td><?php echo e($data['nama_satuan']); ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body text-center">
              <?php
              $foto_file = !empty($data['foto']) ? basename((string)$data['foto']) : '';
              if ($foto_file === '' || !is_file(__DIR__ . '/../../images/' . $foto_file)) { ?>
                <img style="max-height:375px" src="images/no_image.png" class="img-fluid" alt="Foto Barang">
              <?php } else { ?>
                <img style="max-height:375px" src="images/<?php echo e($foto_file); ?>" class="img-fluid" alt="Foto Barang">
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
