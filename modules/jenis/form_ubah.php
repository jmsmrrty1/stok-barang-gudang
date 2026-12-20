<?php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

$data = null;
if (isset($_GET['id'])) {
  $id_jenis = (int)$_GET['id'];
  if ($id_jenis > 0) {
    $stmt = $mysqli->prepare("SELECT id_jenis, nama_jenis FROM tbl_jenis WHERE id_jenis = ? LIMIT 1");
    $stmt->bind_param('i', $id_jenis);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
  }
}
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-clone mr-2"></i> Jenis Barang</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a href="?module=jenis" class="text-white">Jenis Barang</a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a>Ubah</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="page-inner mt--5">
    <?php if (!$data) { ?>
      <div class="card">
        <div class="card-body text-center py-5">
          <h4 class="text-danger">Data jenis barang tidak ditemukan.</h4>
          <a href="?module=jenis" class="btn btn-secondary btn-round mt-3">Kembali ke Data Jenis Barang</a>
        </div>
      </div>
    <?php } else { ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ubah Data Jenis Barang</div>
        </div>
        <form action="modules/jenis/proses_ubah.php" method="post" class="needs-validation" novalidate>
          <?php echo csrf_field(); ?>
          <div class="card-body">
            <input type="hidden" name="id_jenis" value="<?php echo (int)$data['id_jenis']; ?>">

            <div class="form-group">
              <label>Jenis Barang <span class="text-danger">*</span></label>
              <input type="text" name="nama_jenis" class="form-control col-lg-5" maxlength="50" autocomplete="off" value="<?php echo e($data['nama_jenis']); ?>" required>
              <div class="invalid-feedback">Jenis barang tidak boleh kosong.</div>
            </div>
          </div>
          <div class="card-action">
            <input type="submit" name="simpan" value="Simpan" class="btn btn-secondary btn-round pl-4 pr-4 mr-2">
            <a href="?module=jenis" class="btn btn-default btn-round pl-4 pr-4">Batal</a>
          </div>
        </form>
      </div>
    <?php } ?>
  </div>
