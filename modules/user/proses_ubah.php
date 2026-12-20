<?php
require_once "../../config/database.php";
require_once "../../config/security.php";

start_secure_session();
require_roles(['Administrator']);
require_post_csrf();

if (isset($_POST['simpan'])) {
  $id_user   = (int)($_POST['id_user'] ?? 0);
  $nama_user = trim((string)($_POST['nama_user'] ?? ''));
  $username  = trim((string)($_POST['username'] ?? ''));
  $password  = (string)($_POST['password'] ?? '');
  $hak_akses = trim((string)($_POST['hak_akses'] ?? ''));

  $allowed_roles = ['Administrator', 'Admin Gudang', 'Kepala Gudang'];
  if ($id_user <= 0 || $nama_user === '' || mb_strlen($nama_user) > 30 || $username === '' || mb_strlen($username) > 30 || !in_array($hak_akses, $allowed_roles, true)) {
    $_SESSION['flash_error'] = 'Data user tidak valid (nama/username maks 30 karakter).';
    header('Location: ../../main.php?module=form_ubah_user&id=' . $id_user);
    exit;
  }

  if ($password !== '') {
    $pw_err = validate_password_policy($password);
    if ($pw_err !== null) {
      $_SESSION['flash_error'] = $pw_err;
      header('Location: ../../main.php?module=form_ubah_user&id=' . $id_user);
      exit;
    }
  }

  try {
    $stmt_chk = $mysqli->prepare("SELECT 1 FROM tbl_user WHERE id_user = ? LIMIT 1");
    $stmt_chk->bind_param('i', $id_user);
    $stmt_chk->execute();
    $user_exists = $stmt_chk->get_result()->num_rows > 0;
    $stmt_chk->close();
    if (!$user_exists) {
      $_SESSION['flash_error'] = 'Data user tidak ditemukan.';
      header('Location: ../../main.php?module=user');
      exit;
    }

    // Cegah sistem kehilangan satu-satunya Administrator
    if ($hak_akses !== 'Administrator') {
      $stmt_adm = $mysqli->prepare("SELECT COUNT(*) AS total FROM tbl_user WHERE hak_akses = 'Administrator' AND id_user != ?");
      $stmt_adm->bind_param('i', $id_user);
      $stmt_adm->execute();
      $other_admins = (int)$stmt_adm->get_result()->fetch_assoc()['total'];
      $stmt_adm->close();

      if ($other_admins === 0) {
        $_SESSION['flash_error'] = 'Minimal harus ada satu Administrator aktif dalam sistem.';
        header('Location: ../../main.php?module=form_ubah_user&id=' . $id_user);
        exit;
      }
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

    $stmt->execute();
    $stmt->close();

    if ($id_user === (int)$_SESSION['id_user']) {
      $_SESSION['nama_user'] = $nama_user;
      $_SESSION['username']  = $username;
      $_SESSION['hak_akses'] = $hak_akses;
      if ($password !== '') {
        $_SESSION['pw_digest'] = hash('sha256', $password_hash);
      }
    }

    header('Location: ../../main.php?module=user&pesan=2');
    exit;
  } catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
      header('Location: ../../main.php?module=user&pesan=4&username=' . rawurlencode($username));
      exit;
    }
    error_log('Update user error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Gagal mengubah data user.';
    header('Location: ../../main.php?module=user');
    exit;
  }
}

header('Location: ../../main.php?module=user');
exit;
