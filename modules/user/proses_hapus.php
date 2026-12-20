<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator']);
require_post_csrf();

$id_user = (int)($_POST['id'] ?? 0);
if ($id_user <= 0) {
  header('Location: ../../main.php?module=user');
  exit;
}

// Cegah admin menghapus akunnya sendiri yang sedang aktif
if ($id_user === (int)$_SESSION['id_user']) {
  $_SESSION['flash_error'] = 'Tidak dapat menghapus akun yang sedang login.';
  header('Location: ../../main.php?module=user');
  exit;
}

try {
  $stmt_adm = $mysqli->prepare("SELECT COUNT(*) AS total FROM tbl_user WHERE hak_akses = 'Administrator' AND id_user != ?");
  $stmt_adm->bind_param('i', $id_user);
  $stmt_adm->execute();
  $other_admins = (int)$stmt_adm->get_result()->fetch_assoc()['total'];
  $stmt_adm->close();

  if ($other_admins === 0) {
    $_SESSION['flash_error'] = 'Tidak dapat menghapus Administrator terakhir.';
    header('Location: ../../main.php?module=user');
    exit;
  }

  $stmt = $mysqli->prepare("DELETE FROM tbl_user WHERE id_user = ?");
  $stmt->bind_param('i', $id_user);
  $stmt->execute();
  $affected = $stmt->affected_rows;
  $stmt->close();

  if ($affected === 0) {
    $_SESSION['flash_error'] = 'Data user tidak ditemukan.';
    header('Location: ../../main.php?module=user');
    exit;
  }

  header('Location: ../../main.php?module=user&pesan=3');
  exit;
} catch (Throwable $e) {
  error_log('Delete user error: ' . $e->getMessage());
  $_SESSION['flash_error'] = 'Gagal menghapus data user.';
  header('Location: ../../main.php?module=user');
  exit;
}
