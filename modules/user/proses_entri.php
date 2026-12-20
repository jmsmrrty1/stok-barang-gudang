<?php
session_start();

require_once "../../config/database.php";
require_once "../../config/security.php";

require_roles(['Administrator']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_user = trim((string)($_POST['nama_user'] ?? ''));
  $username  = trim((string)($_POST['username'] ?? ''));
  $password  = (string)($_POST['password'] ?? '');
  $hak_akses = trim((string)($_POST['hak_akses'] ?? ''));

  $allowed_roles = ['Administrator', 'Admin Gudang', 'Kepala Gudang'];
  if ($nama_user === '' || $username === '' || $password === '' || !in_array($hak_akses, $allowed_roles, true)) {
    header('Location: ../../main.php?module=form_entri_user');
    exit;
  }

  $stmt = $mysqli->prepare("SELECT 1 FROM tbl_user WHERE username = ? LIMIT 1");
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $exists = $stmt->get_result()->num_rows > 0;
  $stmt->close();

  if ($exists) {
    header('Location: ../../main.php?module=user&pesan=4&username=' . rawurlencode($username));
    exit;
  }

  $password_hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
  $stmt = $mysqli->prepare("INSERT INTO tbl_user (nama_user, username, password, hak_akses) VALUES (?, ?, ?, ?)");
  $stmt->bind_param('ssss', $nama_user, $username, $password_hash, $hak_akses);
  $ok = $stmt->execute();
  $stmt->close();

  if ($ok) {
    header('Location: ../../main.php?module=user&pesan=1');
    exit;
  }
  die('Ada kesalahan pada query insert user.');
}

header('Location: ../../main.php?module=user');
exit;
