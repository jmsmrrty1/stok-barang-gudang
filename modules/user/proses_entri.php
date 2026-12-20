<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $nama_user = trim((string)($_POST['nama_user'] ?? ''));
  $username  = trim((string)($_POST['username'] ?? ''));
  $password  = (string)($_POST['password'] ?? '');
  $hak_akses = trim((string)($_POST['hak_akses'] ?? ''));

  $allowed_roles = ['Administrator', 'Admin Gudang', 'Kepala Gudang'];
  if ($nama_user === '' || mb_strlen($nama_user) > 30 || $username === '' || mb_strlen($username) > 30 || !in_array($hak_akses, $allowed_roles, true)) {
    $_SESSION['flash_error'] = 'Data user tidak valid (nama/username maks 30 karakter).';
    header('Location: ../../main.php?module=form_entri_user');
    exit;
  }

  $pw_err = validate_password_policy($password);
  if ($pw_err !== null) {
    $_SESSION['flash_error'] = $pw_err;
    header('Location: ../../main.php?module=form_entri_user');
    exit;
  }

  try {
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
    $stmt->execute();
    $stmt->close();

    header('Location: ../../main.php?module=user&pesan=1');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=user&pesan=4&username=' . rawurlencode($username));
      exit;
    }
    error_log('Insert user error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal menyimpan data user.';
    header('Location: ../../main.php?module=form_entri_user');
    exit;
  }
}

header('Location: ../../main.php?module=user');
exit;
