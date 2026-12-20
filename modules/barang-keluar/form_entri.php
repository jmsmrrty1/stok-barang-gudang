<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: ../../404.html');
  exit;
}

try {
  $id_transaksi = generate_next_code($mysqli, 'keluar', false);
} catch (Throwable $e) {
  $id_transaksi = 'AUTO';
}
?>
  <div id="pesan"></div>

  <div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-4">
      <div class="page-header text-white">
        <h4 class="page-title text-white"><i class="fas fa-sign-out-alt mr-2"></i> Barang Keluar</h4>
        <ul class="breadcrumbs">
          <li class="nav-home"><a href="?module=dashboard"><i class="flaticon-home text-white"></i></a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a href="?module=barang_keluar" class="text-white">Barang Keluar</a></li>
          <li class="separator"><i class="flaticon-right-arrow"></i></li>
          <li class="nav-item"><a>Entri</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="page-inner mt--5">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Entri Data Barang Keluar</div>
      </div>
      <form action="modules/barang-keluar/proses_entri.php" method="post" class="needs-validation" novalidate>
        <?php echo csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-md-7">
              <div class="form-group">
                <label>ID Transaksi <span class="text-danger">*</span></label>
                <input type="text" name="id_transaksi" class="form-control" value="<?php echo e($id_transaksi); ?>" readonly>
              </div>
            </div>

            <div class="col-md-5 ml-auto">
              <div class="form-group">
                <label>Tanggal <span class="text-danger">*</span></label>
                <input type="text" name="tanggal" class="form-control date-picker" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" required>
                <div class="invalid-feedback">Tanggal tidak boleh kosong.</div>
              </div>
            </div>
          </div>

          <hr class="mt-3 mb-4">

          <div class="row">
            <div class="col-md-7">
              <div class="form-group">
                <label>Barang <span class="text-danger">*</span></label>
                <select id="data_barang" name="barang" class="form-control chosen-select" autocomplete="off" required>
                  <option selected disabled value="">-- Pilih --</option>
                  <?php
                  $query_barang = $mysqli->query("SELECT id_barang, nama_barang FROM tbl_barang ORDER BY id_barang ASC");
                  while ($data_barang = $query_barang->fetch_assoc()) {
                    echo '<option value="' . e($data_barang['id_barang']) . '">' . e($data_barang['id_barang'] . ' - ' . $data_barang['nama_barang']) . '</option>';
                  }
                  ?>
                </select>
                <div class="invalid-feedback">Barang tidak boleh kosong.</div>
              </div>

              <div class="form-group">
                <label>Stok <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="text" id="data_stok" name="stok" class="form-control" readonly>
                  <div id="data_satuan" class="input-group-append"></div>
                </div>
              </div>
            </div>

            <div class="col-md-5 ml-auto">
              <div class="form-group">
                <label>Jumlah Keluar <span class="text-danger">*</span></label>
                <input type="text" id="jumlah" name="jumlah" class="form-control" autocomplete="off" onKeyPress="return goodchars(event,'0123456789',this)" required>
                <div class="invalid-feedback">Jumlah keluar tidak boleh kosong.</div>
              </div>

              <div class="form-group">
                <label>Sisa Stok <span class="text-danger">*</span></label>
                <input type="text" id="sisa" name="sisa" class="form-control" readonly>
              </div>
            </div>
          </div>
        </div>
        <div class="card-action">
          <input type="submit" name="simpan" value="Simpan" class="btn btn-secondary btn-round pl-4 pr-4 mr-2">
          <a href="?module=barang_keluar" class="btn btn-default btn-round pl-4 pr-4">Batal</a>
        </div>
      </form>
    </div>
  </div>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#data_barang').change(function() {
        var id_barang = $('#data_barang').val();

        $.ajax({
          type: "GET",
          url: "modules/barang-keluar/get_barang.php",
          data: {id_barang: id_barang},
          dataType: "JSON",
          success: function(result) {
            if (!result || typeof result.stok === 'undefined') return;
            $('#data_stok').val(result.stok);
            $('#data_satuan').empty().append($('<span class="input-group-text"></span>').text(result.nama_satuan));
            $('#jumlah').val('');
            $('#sisa').val('');
            $('#jumlah').focus();
          },
          error: function(xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Gagal memuat data stok barang.';
            $('#pesan').html('<div class="alert alert-notify alert-danger alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-times"></span><span data-notify="title" class="text-danger">Error!</span> <span data-notify="message"></span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            $('#pesan [data-notify="message"]').text(msg);
          }
        });
      });

      $('#jumlah').on('input keyup', function() {
        var stokStr = $('#data_stok').val();
        var jumlahStr = $('#jumlah').val().trim();
        var sisa_stok = "";

        if (stokStr === "") {
          $('#pesan').html('<div class="alert alert-notify alert-info alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-info"></span><span data-notify="title" class="text-info">Info!</span> <span data-notify="message">Silahkan isi data barang terlebih dahulu.</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
          $('#jumlah').val('');
        } else if (jumlahStr === "") {
          sisa_stok = "";
        } else if (!/^\d+$/.test(jumlahStr)) {
          $('#jumlah').val(jumlahStr.replace(/\D/g, ''));
          return;
        } else {
          var stok = parseInt(stokStr, 10);
          var jumlah = parseInt(jumlahStr, 10);
          if (jumlah <= 0) {
            $('#pesan').html('<div class="alert alert-notify alert-warning alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-exclamation"></span><span data-notify="title" class="text-warning">Peringatan!</span> <span data-notify="message">Jumlah keluar tidak boleh 0 (nol).</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            $('#jumlah').val('');
          } else if (jumlah > stok) {
            $('#pesan').html('<div class="alert alert-notify alert-warning alert-dismissible fade show" role="alert"><span data-notify="icon" class="fas fa-exclamation"></span><span data-notify="title" class="text-warning">Peringatan!</span> <span data-notify="message">Stok tidak memenuhi, kurangi jumlah keluar.</span><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            $('#jumlah').val('');
          } else {
            sisa_stok = stok - jumlah;
          }
        }

        $('#sisa').val(sisa_stok);
      });
    });
  </script>
