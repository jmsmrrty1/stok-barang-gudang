<?php
// panggil file "database.php" untuk koneksi ke database
require_once "config/database.php";
require_once "config/security.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

// sql statement dengan prepared statement
$stmt = $mysqli->prepare("SELECT id_user, nama_user, username, password, hak_akses FROM tbl_user WHERE username = ? LIMIT 1");
if (!$stmt) {
  die('Ada kesalahan pada query login.');
}
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

// cek hasil query dan verifikasi password
if ($data && password_verify($password, $data['password'])) {
  session_start();
  session_regenerate_id(true);

  // simpan hanya data session yang diperlukan (jangan simpan hash password)
  $_SESSION['id_user']   = $data['id_user'];
  $_SESSION['nama_user'] = $data['nama_user'];
  $_SESSION['username']  = $data['username'];
  $_SESSION['hak_akses'] = $data['hak_akses'];

  header('Location: main.php?module=dashboard&pesan=1');
  exit;
}

header('Location: login.php?pesan=1');
exit;
