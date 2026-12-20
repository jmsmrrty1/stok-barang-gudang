<?php
// Mencegah direct access file PHP agar hanya dijalankan lewat main.php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('Location: 404.html');
  exit;
}

$current_module = (string)($_GET['module'] ?? 'dashboard');
$role = (string)($_SESSION['hak_akses'] ?? '');
$canManageMaster = in_array($role, ['Administrator', 'Admin Gudang'], true);
$isAdmin = ($role === 'Administrator');

$masterChildren = [
  ['label' => 'Data Barang',  'module' => 'barang', 'matches' => ['barang', 'tampil_detail_barang', 'form_entri_barang', 'form_ubah_barang']],
  ['label' => 'Jenis Barang', 'module' => 'jenis',  'matches' => ['jenis', 'form_entri_jenis', 'form_ubah_jenis']],
  ['label' => 'Satuan',       'module' => 'satuan', 'matches' => ['satuan', 'form_entri_satuan', 'form_ubah_satuan']],
];
$masterActive = false;
foreach ($masterChildren as $child) {
  if (in_array($current_module, $child['matches'], true)) {
    $masterActive = true;
    break;
  }
}

$renderSection = function ($label) { ?>
  <li class="nav-section">
    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
    <h4 class="text-section"><?php echo e($label); ?></h4>
  </li>
<?php };

$renderNavItem = function ($label, $module, $icon, array $matches) use ($current_module) {
  $isActive = in_array($current_module, $matches, true); ?>
  <li class="nav-item<?php echo $isActive ? ' active' : ''; ?>">
    <a href="?module=<?php echo e($module); ?>">
      <i class="<?php echo e($icon); ?>"></i>
      <p><?php echo e($label); ?></p>
    </a>
  </li>
<?php };

$renderNavItem('Dashboard', 'dashboard', 'fas fa-home', ['dashboard']);

if ($canManageMaster) {
  $renderSection('Master'); ?>
  <li class="nav-item<?php echo $masterActive ? ' active submenu' : ''; ?>">
    <a data-toggle="collapse" href="#barang" aria-expanded="<?php echo $masterActive ? 'true' : 'false'; ?>">
      <i class="fas fa-clone"></i>
      <p>Barang</p>
      <span class="caret"></span>
    </a>
    <div class="collapse<?php echo $masterActive ? ' show' : ''; ?>" id="barang">
      <ul class="nav nav-collapse">
        <?php foreach ($masterChildren as $child):
          $childActive = in_array($current_module, $child['matches'], true); ?>
          <li<?php echo $childActive ? ' class="active"' : ''; ?>>
            <a href="?module=<?php echo e($child['module']); ?>">
              <span class="sub-item"><?php echo e($child['label']); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </li>
  <?php
  $renderSection('Transaksi');
  $renderNavItem('Barang Masuk', 'barang_masuk', 'fas fa-sign-in-alt', ['barang_masuk', 'form_entri_barang_masuk']);
  $renderNavItem('Barang Keluar', 'barang_keluar', 'fas fa-sign-out-alt', ['barang_keluar', 'form_entri_barang_keluar']);
}

$renderSection('Laporan');
$renderNavItem('Laporan Stok', 'laporan_stok', 'fas fa-file-signature', ['laporan_stok']);
$renderNavItem('Laporan Barang Masuk', 'laporan_barang_masuk', 'fas fa-file-import', ['laporan_barang_masuk']);
$renderNavItem('Laporan Barang Keluar', 'laporan_barang_keluar', 'fas fa-file-export', ['laporan_barang_keluar']);

if ($isAdmin) {
  $renderSection('Pengaturan');
  $renderNavItem('Manajemen User', 'user', 'fas fa-user', ['user', 'form_entri_user', 'form_ubah_user']);
}
