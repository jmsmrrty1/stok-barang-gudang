<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_user   = (int)($_POST['id_user'] ?? 0);
  $nama_user = trim((string)($_POST['nama_user'] ?? ''));
  $username  = trim((string)($_POST['username'] ?? ''));
  $password  = (string)($_POST['password'] ?? '');
  $hak_akses = trim((string)($_POST['hak_akses'] ?? ''));

  $allowed_roles = ['Administrator', 'Admin Gudang', 'Kepala Gudang'];
  if ($id_user <= 0 || $nama_user === '' || $username === '' || !in_array($hak_akses, $allowed_roles, true)) {
    header('Location: ../../main.php?module=user');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_user WHERE username = ? AND id_user != ? LIMIT 1");
  $stmt->bind_param('si', $username, $id_user);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=user&pesan=4&username=' . rawurlencode($username));
    exit;
  }

  if ($password === '') {
    $stmt = $mysqli->prepare("UPDATE tbl_user SET nama_user = ?, username = ?, hak_akses = ? WHERE id_user = ?");
    $stmt->bind_param('sssi', $nama_user, $username, $hak_akses, $id_user);
  } else {
    $password_hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    $stmt = $mysqli->prepare("UPDATE tbl_user SET nama_user = ?, username = ?, password = ?, hak_akses = ? WHERE id_user = ?");
    $stmt->bind_param('ssssi', $nama_user, $username, $password_hash, $hak_akses, $id_user);
  }

  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=user&pesan=2');
    exit;
  }
  die('Ada kesalahan pada query update user.');
}

header('Location: ../../main.php?module=user');
exit;
