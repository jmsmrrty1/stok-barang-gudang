<?php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

$data = null;
if (isset($_GET['id'])) {
  $id_user = (int)$_GET['id'];
  if ($id_user > 0) {
    $stmt = $mysqli->prepare("SELECT id_user, nama_user, username, hak_akses FROM tbl_user WHERE id_user = ? LIMIT 1");
    $stmt->bind_param('i', $id_user);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
  }
}
?>
  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-user mr-2"></i> Manajemen User</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a href="?module=user" class="text-white">User</a></li>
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
          <h4 class="text-danger">Data user tidak ditemukan.</h4>
          <a href="?module=user" class="btn btn-secondary btn-round mt-3">Kembali ke Manajemen User</a>
        </div>
      </div>
    <?php } else {
      $roles = ['Administrator', 'Admin Gudang', 'Kepala Gudang'];
    ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ubah Data User</div>
        </div>
        <form action="modules/user/proses_ubah.php" method="post" class="needs-validation" novalidate>
          <?php echo csrf_field(); ?>
          <div class="card-body">
            <input type="hidden" name="id_user" value="<?php echo (int)$data['id_user']; ?>">

            <div class="form-group col-lg-5">
              <label>Nama User <span class="text-danger">*</span></label>
              <input type="text" name="nama_user" class="form-control" maxlength="30" autocomplete="off" value="<?php echo e($data['nama_user']); ?>" required>
              <div class="invalid-feedback">Nama user tidak boleh kosong.</div>
            </div>

            <div class="form-group col-lg-5">
              <label>Username <span class="text-danger">*</span></label>
              <input type="text" name="username" class="form-control" maxlength="30" autocomplete="off" value="<?php echo e($data['username']); ?>" required>
              <div class="invalid-feedback">Username tidak boleh kosong.</div>
            </div>

            <div class="form-group col-lg-5">
              <label>Password</label>
              <input type="password" name="password" class="form-control" minlength="6" maxlength="128" placeholder="Kosongkan password jika tidak diubah" autocomplete="off">
            </div>

            <div class="form-group col-lg-5">
              <label>Hak Akses <span class="text-danger">*</span></label>
              <select name="hak_akses" class="form-control chosen-select" autocomplete="off" required>
                <option disabled value="">-- Pilih --</option>
                <?php foreach ($roles as $r) {
                  $selected = ($data['hak_akses'] === $r) ? ' selected' : '';
                  echo '<option value="' . e($r) . '"' . $selected . '>' . e($r) . '</option>';
                } ?>
              </select>
              <div class="invalid-feedback">Hak akses tidak boleh kosong.</div>
            </div>
          </div>
          <div class="card-action">
            <input type="submit" name="simpan" value="Simpan" class="btn btn-secondary btn-round pl-4 pr-4 mr-2">
            <a href="?module=user" class="btn btn-default btn-round pl-4 pr-4">Batal</a>
          </div>
        </form>
      </div>
    <?php } ?>
  </div>
