<?php
// Helper keamanan terpusat untuk aplikasi Stok Barang Gudang

if (!function_exists('e')) {
  function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('e_excel')) {
  /**
   * Menetralkan potensi CSV/Excel Formula Injection sebelum escape HTML.
   */
  function e_excel($value) {
    $str = (string)$value;
    if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
      $str = "'" . $str;
    }
    return e($str);
  }
}

if (!function_exists('start_secure_session')) {
  function start_secure_session() {
    if (session_status() === PHP_SESSION_ACTIVE) {
      return;
    }
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
      'lifetime' => 0,
      'path'     => '/',
      'secure'   => $is_https,
      'httponly' => true,
      'samesite' => 'Lax',
    ]);
    session_start();
  }
}

if (!function_exists('destroy_session_and_cookie')) {
  function destroy_session_and_cookie() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
      );
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
      session_destroy();
    }
  }
}

if (!function_exists('sync_session_user')) {
  /**
   * Memastikan user masih ada di database dan menyinkronkan role/profil terbaru.
   */
  function sync_session_user($mysqli) {
    static $synced = false;
    static $valid = false;

    if ($synced) {
      return $valid;
    }
    $synced = true;

    if (empty($_SESSION['id_user']) || !($mysqli instanceof mysqli)) {
      $valid = false;
      return false;
    }

    $id_user = (int)$_SESSION['id_user'];
    try {
      $stmt = $mysqli->prepare("SELECT id_user, nama_user, username, hak_akses FROM tbl_user WHERE id_user = ? LIMIT 1");
      $stmt->bind_param('i', $id_user);
      $stmt->execute();
      $user = $stmt->get_result()->fetch_assoc();
      $stmt->close();
    } catch (Throwable $e) {
      $valid = false;
      return false;
    }

    if (!$user) {
      destroy_session_and_cookie();
      $valid = false;
      return false;
    }

    $_SESSION['id_user']   = (int)$user['id_user'];
    $_SESSION['nama_user'] = $user['nama_user'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['hak_akses'] = $user['hak_akses'];
    $valid = true;
    return true;
  }
}

if (!function_exists('is_logged_in')) {
  function is_logged_in() {
    if (empty($_SESSION['id_user']) || empty($_SESSION['username']) || empty($_SESSION['hak_akses'])) {
      return false;
    }
    global $mysqli;
    if (isset($mysqli) && $mysqli instanceof mysqli) {
      return sync_session_user($mysqli);
    }
    return true;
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

if (!function_exists('parse_valid_date')) {
  /**
   * Mem-parsing tanggal format d-m-Y atau Y-m-d dan mengembalikan Y-m-d atau null jika tidak valid.
   */
  function parse_valid_date($input) {
    $input = trim((string)$input);
    if ($input === '') {
      return null;
    }
    $dt = DateTime::createFromFormat('d-m-Y', $input);
    if ($dt && $dt->format('d-m-Y') === $input) {
      return $dt->format('Y-m-d');
    }
    $dt = DateTime::createFromFormat('Y-m-d', $input);
    if ($dt && $dt->format('Y-m-d') === $input) {
      return $dt->format('Y-m-d');
    }
    return null;
  }
}

if (!function_exists('parse_report_date')) {
  function parse_report_date($input) {
    return parse_valid_date($input) ?? date('Y-m-d');
  }
}

if (!function_exists('validate_password_policy')) {
  function validate_password_policy($password) {
    $len = strlen((string)$password);
    if ($len < 6) {
      return 'Password minimal 6 karakter.';
    }
    if ($len > 128) {
      return 'Password maksimal 128 karakter.';
    }
    return null;
  }
}

if (!function_exists('generate_next_code')) {
  /**
   * Menghasilkan ID berurutan secara aman dengan penguncian baris (FOR UPDATE).
   */
  function generate_next_code(mysqli $mysqli, $type, $for_update = true) {
    $configs = [
      'barang' => ['table' => 'tbl_barang', 'col' => 'id_barang', 'prefix' => 'B', 'digits' => 4, 'start' => 2],
      'masuk'  => ['table' => 'tbl_barang_masuk', 'col' => 'id_transaksi', 'prefix' => 'TM-', 'digits' => 7, 'start' => 4],
      'keluar' => ['table' => 'tbl_barang_keluar', 'col' => 'id_transaksi', 'prefix' => 'TK-', 'digits' => 7, 'start' => 4],
    ];
    if (!isset($configs[$type])) {
      throw new InvalidArgumentException('Tipe kode tidak dikenal.');
    }
    $cfg = $configs[$type];
    $lock = $for_update ? ' FOR UPDATE' : '';
    $sql = "SELECT COALESCE(MAX(CAST(SUBSTRING({$cfg['col']}, {$cfg['start']}) AS UNSIGNED)), 0) AS max_num
            FROM {$cfg['table']}
            WHERE {$cfg['col']} LIKE CONCAT(?, '%'){$lock}";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('s', $cfg['prefix']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $next = ((int)($row['max_num'] ?? 0)) + 1;
    $max_allowed = (int)str_repeat('9', $cfg['digits']);
    if ($next > $max_allowed) {
      throw new RuntimeException('Kapasitas nomor ID sudah penuh.');
    }
    return $cfg['prefix'] . str_pad((string)$next, $cfg['digits'], '0', STR_PAD_LEFT);
  }
}

if (!function_exists('record_exists')) {
  function record_exists(mysqli $mysqli, $type, $value) {
    $map = [
      'barang' => ['table' => 'tbl_barang', 'col' => 'id_barang', 'bind' => 's'],
      'jenis'  => ['table' => 'tbl_jenis', 'col' => 'id_jenis', 'bind' => 'i'],
      'satuan' => ['table' => 'tbl_satuan', 'col' => 'id_satuan', 'bind' => 'i'],
    ];
    if (!isset($map[$type])) {
      return false;
    }
    $cfg = $map[$type];
    $stmt = $mysqli->prepare("SELECT 1 FROM {$cfg['table']} WHERE {$cfg['col']} = ? LIMIT 1");
    $stmt->bind_param($cfg['bind'], $value);
    $stmt->execute();
    $found = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return $found;
  }
}

if (!function_exists('login_rate_limit_file')) {
  function login_rate_limit_file($username) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'gudang_rl_' . hash('sha256', $ip . '|' . strtolower((string)$username)) . '.json';
  }
}

if (!function_exists('login_rate_limit_blocked_seconds')) {
  function login_rate_limit_blocked_seconds($username) {
    $file = login_rate_limit_file($username);
    if (!is_file($file)) {
      return 0;
    }
    $data = json_decode((string)@file_get_contents($file), true);
    if (!is_array($data)) {
      return 0;
    }
    $now = time();
    if (!empty($data['blocked_until']) && $data['blocked_until'] > $now) {
      return (int)($data['blocked_until'] - $now);
    }
    return 0;
  }
}

if (!function_exists('login_rate_limit_record_failure')) {
  function login_rate_limit_record_failure($username) {
    $file = login_rate_limit_file($username);
    $now = time();
    $window = 300; // 5 menit
    $max_attempts = 5;
    $block_duration = 60; // 60 detik

    $data = ['attempts' => [], 'blocked_until' => 0];
    if (is_file($file)) {
      $decoded = json_decode((string)@file_get_contents($file), true);
      if (is_array($decoded)) {
        $data = array_merge($data, $decoded);
      }
    }

    $attempts = array_values(array_filter((array)$data['attempts'], function ($ts) use ($now, $window) {
      return is_int($ts) && ($now - $ts) <= $window;
    }));
    $attempts[] = $now;

    $blocked_until = (count($attempts) >= $max_attempts) ? ($now + $block_duration) : 0;
    @file_put_contents($file, json_encode(['attempts' => $attempts, 'blocked_until' => $blocked_until]), LOCK_EX);
  }
}

if (!function_exists('login_rate_limit_clear')) {
  function login_rate_limit_clear($username) {
    $file = login_rate_limit_file($username);
    if (is_file($file)) {
      @unlink($file);
    }
  }
}
