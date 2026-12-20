<?php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

$data = null;
if (isset($_GET['id'])) {
  $id_satuan = (int)$_GET['id'];
  if ($id_satuan > 0) {
    $stmt = $mysqli->prepare("SELECT id_satuan, nama_satuan FROM tbl_satuan WHERE id_satuan = ? LIMIT 1");
    $stmt->bind_param('i', $id_satuan);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
  }
}
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-clone mr-2"></i> Satuan</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a href="?module=satuan" class="text-white">Satuan</a></li>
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
          <h4 class="text-danger">Data satuan tidak ditemukan.</h4>
          <a href="?module=satuan" class="btn btn-secondary btn-round mt-3">Kembali ke Data Satuan</a>
        </div>
      </div>
    <?php } else { ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ubah Data Satuan</div>
        </div>
        <form action="modules/satuan/proses_ubah.php" method="post" class="needs-validation" novalidate>
          <?php echo csrf_field(); ?>
          <div class="card-body">
            <input type="hidden" name="id_satuan" value="<?php echo (int)$data['id_satuan']; ?>">

            <div class="form-group">
              <label>Satuan <span class="text-danger">*</span></label>
              <input type="text" name="nama_satuan" class="form-control col-lg-5" maxlength="30" autocomplete="off" value="<?php echo e($data['nama_satuan']); ?>" required>
              <div class="invalid-feedback">Satuan tidak boleh kosong.</div>
            </div>
          </div>
          <div class="card-action">
            <input type="submit" name="simpan" value="Simpan" class="btn btn-secondary btn-round pl-4 pr-4 mr-2">
            <a href="?module=satuan" class="btn btn-default btn-round pl-4 pr-4">Batal</a>
          </div>
        </form>
      </div>
    <?php } ?>
  </div>
