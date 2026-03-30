<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lightnovel_db');

define('UPLOADS_PATH', __DIR__ . '/../uploads/');
define('UPLOADS_URL', '/lightnovel/uploads/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
