<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: 404.html');
  exit;
}

require_once "config/database.php";

$module = (string)($_GET['module'] ?? 'dashboard');
$role   = (string)($_SESSION['hak_akses'] ?? '');

$routes = [
  'dashboard'                => ['file' => 'modules/dashboard/tampil_data.php',            'roles' => ['Administrator', 'Admin Gudang', 'Kepala Gudang']],
  'barang'                   => ['file' => 'modules/barang/tampil_data.php',               'roles' => ['Administrator', 'Admin Gudang']],
  'form_entri_barang'        => ['file' => 'modules/barang/form_entri.php',                'roles' => ['Administrator', 'Admin Gudang']],
  'form_ubah_barang'         => ['file' => 'modules/barang/form_ubah.php',                 'roles' => ['Administrator', 'Admin Gudang']],
  'tampil_detail_barang'     => ['file' => 'modules/barang/tampil_detail.php',             'roles' => ['Administrator', 'Admin Gudang']],
  'jenis'                    => ['file' => 'modules/jenis/tampil_data.php',                'roles' => ['Administrator', 'Admin Gudang']],
  'form_entri_jenis'         => ['file' => 'modules/jenis/form_entri.php',                 'roles' => ['Administrator', 'Admin Gudang']],
  'form_ubah_jenis'          => ['file' => 'modules/jenis/form_ubah.php',                  'roles' => ['Administrator', 'Admin Gudang']],
  'satuan'                   => ['file' => 'modules/satuan/tampil_data.php',               'roles' => ['Administrator', 'Admin Gudang']],
  'form_entri_satuan'        => ['file' => 'modules/satuan/form_entri.php',                'roles' => ['Administrator', 'Admin Gudang']],
  'form_ubah_satuan'         => ['file' => 'modules/satuan/form_ubah.php',                 'roles' => ['Administrator', 'Admin Gudang']],
  'barang_masuk'             => ['file' => 'modules/barang-masuk/tampil_data.php',         'roles' => ['Administrator', 'Admin Gudang']],
  'form_entri_barang_masuk'  => ['file' => 'modules/barang-masuk/form_entri.php',          'roles' => ['Administrator', 'Admin Gudang']],
  'barang_keluar'            => ['file' => 'modules/barang-keluar/tampil_data.php',        'roles' => ['Administrator', 'Admin Gudang']],
  'form_entri_barang_keluar' => ['file' => 'modules/barang-keluar/form_entri.php',         'roles' => ['Administrator', 'Admin Gudang']],
  'laporan_stok'             => ['file' => 'modules/laporan-stok/tampil_data.php',         'roles' => ['Administrator', 'Admin Gudang', 'Kepala Gudang']],
  'laporan_barang_masuk'     => ['file' => 'modules/laporan-barang-masuk/tampil_data.php', 'roles' => ['Administrator', 'Admin Gudang', 'Kepala Gudang']],
  'laporan_barang_keluar'    => ['file' => 'modules/laporan-barang-keluar/tampil_data.php','roles' => ['Administrator', 'Admin Gudang', 'Kepala Gudang']],
  'user'                     => ['file' => 'modules/user/tampil_data.php',                 'roles' => ['Administrator']],
  'form_entri_user'          => ['file' => 'modules/user/form_entri.php',                  'roles' => ['Administrator']],
  'form_ubah_user'           => ['file' => 'modules/user/form_ubah.php',                   'roles' => ['Administrator']],
  'form_ubah_password'       => ['file' => 'modules/password/form_ubah.php',               'roles' => ['Administrator', 'Admin Gudang', 'Kepala Gudang']],
];

if (!isset($routes[$module])) {
  echo '<div class="page-inner"><div class="card"><div class="card-body text-center py-5">'
     . '<h2 class="text-danger">404 - Halaman Tidak Ditemukan</h2>'
     . '<p class="text-muted">Modul yang Anda minta tidak tersedia.</p>'
     . '<a href="?module=dashboard" class="btn btn-secondary btn-round">Kembali ke Dashboard</a>'
     . '</div></div></div>';
} elseif (!in_array($role, $routes[$module]['roles'], true)) {
  echo '<div class="page-inner"><div class="card"><div class="card-body text-center py-5">'
     . '<h2 class="text-danger">403 - Akses Ditolak</h2>'
     . '<p class="text-muted">Anda tidak memiliki hak akses untuk membuka halaman ini.</p>'
     . '<a href="?module=dashboard" class="btn btn-secondary btn-round">Kembali ke Dashboard</a>'
     . '</div></div></div>';
} else {
  include $routes[$module]['file'];
}
