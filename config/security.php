<?php
// Helper keamanan terpusat untuk aplikasi Stok Barang Gudang (Versi Legacy Hardened)

if (!function_exists('e')) {
  function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('is_logged_in')) {
  function is_logged_in() {
    return !empty($_SESSION['id_user']) && !empty($_SESSION['username']) && !empty($_SESSION['hak_akses']);
  }
}

if (!function_exists('require_login')) {
  function require_login($redirect = '../../login.php?pesan=2') {
    if (!is_logged_in()) {
      header('Location: ' . $redirect);
      exit;
    }
  }
}

if (!function_exists('require_roles')) {
  function require_roles(array $allowed_roles, $redirect = '../../403.html') {
    require_login();
    if (!in_array($_SESSION['hak_akses'], $allowed_roles, true)) {
      header('Location: ' . $redirect);
      exit;
    }
  }
}

if (!function_exists('csrf_token')) {
  function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }
}

if (!function_exists('csrf_field')) {
  function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
  }
}

if (!function_exists('verify_csrf')) {
  function verify_csrf($token) {
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
      return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
  }
}

if (!function_exists('require_post_csrf')) {
  function require_post_csrf($redirect = '../../403.html') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
      header('Location: ' . $redirect);
      exit;
    }
  }
}

if (!function_exists('validate_uploaded_image')) {
  /**
   * Memvalidasi file foto barang di sisi server (ekstensi, MIME asli, dan ukuran maks 1 MB).
   * Mengembalikan array ['ok' => bool, 'ext' => string, 'error' => string].
   */
  function validate_uploaded_image(array $file) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
      return ['ok' => false, 'ext' => '', 'error' => 'Terjadi kesalahan saat mengunggah file.'];
    }

    if ($file['size'] > 1048576) {
      return ['ok' => false, 'ext' => '', 'error' => 'Ukuran file melebihi batas maksimal 1 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed_ext, true)) {
      return ['ok' => false, 'ext' => '', 'error' => 'Tipe file tidak valid. Hanya JPG, JPEG, atau PNG yang diperbolehkan.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed_mime = ['image/jpeg', 'image/png'];
    if (!in_array($mime, $allowed_mime, true)) {
      return ['ok' => false, 'ext' => '', 'error' => 'Konten file bukan gambar JPG/PNG yang valid.'];
    }

    return ['ok' => true, 'ext' => $ext, 'error' => ''];
  }
}

if (!function_exists('parse_report_date')) {
  function parse_report_date($input) {
    $input = trim((string)$input);
    $dt = DateTime::createFromFormat('d-m-Y', $input);
    if ($dt && $dt->format('d-m-Y') === $input) {
      return $dt->format('Y-m-d');
    }
    $dt = DateTime::createFromFormat('Y-m-d', $input);
    if ($dt && $dt->format('Y-m-d') === $input) {
      return $dt->format('Y-m-d');
    }
    return date('Y-m-d');
  }
}
