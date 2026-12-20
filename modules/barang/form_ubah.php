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
  <div id="pesan"></div>

  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-clone mr-2"></i> Barang</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a href="?module=barang" class="text-white">Barang</a></li>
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
          <h4 class="text-danger">Data barang tidak ditemukan.</h4>
          <a href="?module=barang" class="btn btn-secondary btn-round mt-3">Kembali ke Data Barang</a>
        </div>
      </div>
    <?php } else {
      $foto_file = !empty($data['foto']) ? basename((string)$data['foto']) : '';
      $foto_src = ($foto_file !== '' && is_file(__DIR__ . '/../../images/' . $foto_file))
        ? 'images/' . $foto_file
        : 'images/no_image.png';
    ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ubah Data Barang</div>
        </div>
        <form action="modules/barang/proses_ubah.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
          <?php echo csrf_field(); ?>
          <div class="card-body">
            <div class="row">
              <div class="col-md-7">
                <div class="form-group">
                  <label>ID Barang <span class="text-danger">*</span></label>
                  <input type="text" name="id_barang" class="form-control" value="<?php echo e($data['id_barang']); ?>" readonly>
                </div>

                <div class="form-group">
                  <label>Nama Barang <span class="text-danger">*</span></label>
                  <input type="text" name="nama_barang" class="form-control" maxlength="100" autocomplete="off" value="<?php echo e($data['nama_barang']); ?>" required>
                  <div class="invalid-feedback">Nama barang tidak boleh kosong.</div>
                </div>

                <div class="form-group">
                  <label>Jenis Barang <span class="text-danger">*</span></label>
                  <select name="jenis" class="form-control chosen-select" autocomplete="off" required>
                    <option disabled value="">-- Pilih --</option>
                    <?php
                    $query_jenis = $mysqli->query("SELECT id_jenis, nama_jenis FROM tbl_jenis ORDER BY nama_jenis ASC");
                    while ($data_jenis = $query_jenis->fetch_assoc()) {
                      $selected = ((int)$data_jenis['id_jenis'] === (int)$data['jenis']) ? ' selected' : '';
                      echo '<option value="' . (int)$data_jenis['id_jenis'] . '"' . $selected . '>' . e($data_jenis['nama_jenis']) . '</option>';
                    }
                    ?>
                  </select>
                  <div class="invalid-feedback">Jenis Barang tidak boleh kosong.</div>
                </div>

                <div class="form-group">
                  <label>Stok Minimum <span class="text-danger">*</span></label>
                  <input type="text" name="stok_minimum" class="form-control" autocomplete="off" onKeyPress="return goodchars(event,'0123456789',this)" value="<?php echo (int)$data['stok_minimum']; ?>" required>
                  <div class="invalid-feedback">Stok minimum tidak boleh kosong.</div>
                </div>

                <div class="form-group">
                  <label>Satuan <span class="text-danger">*</span></label>
                  <select name="satuan" class="form-control chosen-select" autocomplete="off" required>
                    <option disabled value="">-- Pilih --</option>
                    <?php
                    $query_satuan = $mysqli->query("SELECT id_satuan, nama_satuan FROM tbl_satuan ORDER BY nama_satuan ASC");
                    while ($data_satuan = $query_satuan->fetch_assoc()) {
                      $selected = ((int)$data_satuan['id_satuan'] === (int)$data['satuan']) ? ' selected' : '';
                      echo '<option value="' . (int)$data_satuan['id_satuan'] . '"' . $selected . '>' . e($data_satuan['nama_satuan']) . '</option>';
                    }
                    ?>
                  </select>
                  <div class="invalid-feedback">Satuan tidak boleh kosong.</div>
                </div>
              </div>
              <div class="col-md-5 ml-auto">
                <div class="form-group">
                  <label>Foto Barang</label>
                  <input type="file" id="foto" name="foto" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png" autocomplete="off">
                  <div class="card mt-3 mb-3">
                    <div class="card-body text-center">
                      <img style="max-height:200px" src="<?php echo e($foto_src); ?>" class="img-fluid foto-preview" alt="Foto Barang">
                    </div>
                  </div>
                  <small class="form-text text-secondary">
                    Keterangan : <br>
                    - Tipe file yang bisa diunggah adalah *.jpg atau *.png. <br>
                    - Ukuran file yang bisa diunggah maksimal 1 Mb.
                  </small>
                </div>
              </div>
            </div>
          </div>
          <div class="card-action">
            <input type="submit" name="simpan" value="Simpan" class="btn btn-secondary btn-round pl-4 pr-4 mr-2">
            <a href="?module=barang" class="btn btn-default btn-round pl-4 pr-4">Batal</a>
          </div>
        </form>
      </div>

      <script type="text/javascript">
        $(document).ready(function() {
          var originalSrc = <?php echo json_encode($foto_src); ?>;
          $('#foto').change(function() {
            var fileInput = document.getElementById('foto');
            if (!fileInput.files || !fileInput.files[0]) {
              $('.foto-preview').attr('src', originalSrc);
              return;
            }

            var filePath = $('#foto').val();
            var fileSize = fileInput.files[0].size;
            var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

            if (!allowedExtensions.exec(filePath)) {
              $('#pesan').html('<div class="alert alert-notify alert-danger alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-times"></span><span data-notify="title" class="text-danger">Gagal!</span> <span data-notify="message">Tipe file tidak sesuai. Harap unggah file yang memiliki tipe *.jpg atau *.png.</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
              $('#foto').val('');
              $('.foto-preview').attr('src', originalSrc);
              return false;
            } else if (fileSize > 1048576) {
              $('#pesan').html('<div class="alert alert-notify alert-danger alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-times"></span><span data-notify="title" class="text-danger">Gagal!</span> <span data-notify="message">Ukuran file lebih dari 1 Mb. Harap unggah file yang memiliki ukuran maksimal 1 Mb.</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
              $('#foto').val('');
              $('.foto-preview').attr('src', originalSrc);
              return false;
            } else {
              var reader = new FileReader();
              reader.onload = function(e) {
                $('.foto-preview').attr('src', e.target.result);
              };
              reader.readAsDataURL(fileInput.files[0]);
            }
          });
        });
      </script>
    <?php } ?>
  </div>
