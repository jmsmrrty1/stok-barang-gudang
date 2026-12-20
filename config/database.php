<?php
// deklarasi parameter koneksi database
$host     = "localhost";            // server database, default "localhost" atau "127.0.0.1"
$username = "root";                 // username database, default "root"
$password = "";                     // password database, default kosong
$database = "gudang";               // memilih database yang akan digunakan

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
  $mysqli = mysqli_connect($host, $username, $password, $database);
  $mysqli->set_charset('utf8mb4');
} catch (Throwable $e) {
  error_log('Koneksi database gagal: ' . $e->getMessage());
  http_response_code(500);
  die('Koneksi database gagal. Silakan hubungi administrator.');
}
