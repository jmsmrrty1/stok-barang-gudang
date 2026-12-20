<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_login();
require_post_csrf();

if (isset($_POST['simpan'])) {
  $password_lama       = (string)($_POST['password_lama'] ?? '');
  $password_baru       = (string)($_POST['password_baru'] ?? '');
  $konfirmasi_password = (string)($_POST['konfirmasi_password'] ?? '');
  $id_user             = (int)$_SESSION['id_user'];

  $stmt = $mysqli->prepare("SELECT password FROM tbl_user WHERE id_user = ? LIMIT 1");
  $stmt->bind_param('i', $id_user);
  $stmt->execute();
  $data = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if (!$data || !password_verify($password_lama, $data['password'])) {
    header('Location: ../../main.php?module=form_ubah_password&pesan=1');
    exit;
  }

  if ($password_baru === '' || $password_baru !== $konfirmasi_password) {
    header('Location: ../../main.php?module=form_ubah_password&pesan=2');
    exit;
  }

  $pw_err = validate_password_policy($password_baru);
  if ($pw_err !== null) {
    $_SESSION['flash_error'] = $pw_err;
    header('Location: ../../main.php?module=form_ubah_password');
    exit;
  }

  $password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT, ['cost' => 12]);
  $stmt = $mysqli->prepare("UPDATE tbl_user SET password = ? WHERE id_user = ?");
  $stmt->bind_param('si', $password_baru_hash, $id_user);
  $stmt->execute();
  $stmt->close();

  session_regenerate_id(true);
  $_SESSION['pw_digest']  = hash('sha256', $password_baru_hash);
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  header('Location: ../../main.php?module=form_ubah_password&pesan=3');
  exit;
}

header('Location: ../../main.php?module=form_ubah_password');
exit;
