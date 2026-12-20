<?php
// panggil file "database.php" untuk koneksi ke database
require_once "config/database.php";
require_once "config/security.php";

start_secure_session();
send_security_headers(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
  $_SESSION['login_error'] = 'Sesi formulir kedaluwarsa atau token keamanan tidak valid. Silakan coba lagi.';
  header('Location: login.php');
  exit;
}

// ambil data hasil submit dari form (jangan escape password mentah!)
$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
  header('Location: login.php?pesan=1');
  exit;
}

$blocked = login_rate_limit_blocked_seconds($username);
if ($blocked > 0) {
  $_SESSION['login_error'] = 'Terlalu banyak percobaan login gagal. Coba lagi dalam ' . $blocked . ' detik.';
  header('Location: login.php');
  exit;
}

// sql statement dengan prepared statement
$stmt = $mysqli->prepare("SELECT id_user, nama_user, username, password, hak_akses FROM tbl_user WHERE username = ? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

// cek hasil query dan verifikasi password
if ($data && password_verify($password, $data['password'])) {
  login_rate_limit_clear($username);
  session_regenerate_id(true);

  // simpan hanya data session yang diperlukan (jangan simpan hash password)
  $_SESSION['id_user']       = (int)$data['id_user'];
  $_SESSION['nama_user']     = $data['nama_user'];
  $_SESSION['username']      = $data['username'];
  $_SESSION['hak_akses']     = $data['hak_akses'];
  $_SESSION['pw_digest']     = hash('sha256', (string)$data['password']);
  $_SESSION['last_activity'] = time();
  $_SESSION['csrf_token']    = bin2hex(random_bytes(32));

  header('Location: main.php?module=dashboard&pesan=1');
  exit;
}

login_rate_limit_record_failure($username);
header('Location: login.php?pesan=1');
exit;
