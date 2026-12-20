<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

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

$stmt = $mysqli->prepare("DELETE FROM tbl_user WHERE id_user = ?");
$stmt->bind_param('i', $id_user);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
  header('Location: ../../main.php?module=user&pesan=3');
  exit;
}
die('Ada kesalahan pada query delete user.');
