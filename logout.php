<?php
require_once "config/security.php";

start_secure_session();
require_post_csrf('main.php?module=dashboard');

destroy_session_and_cookie();

// alihkan ke halaman login dan tampilkan pesan berhasil logout
header('Location: login.php?pesan=3');
exit;
