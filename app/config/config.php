<?php
declare(strict_types=1);

define('APP_NAME', 'Visitor Photo Slideshow');
define('BASE_URL', '/visitor-photo-slideshow/public'); // Change if your folder/URL differs.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'visitor_slideshow');
define('DB_USER', 'root');
define('DB_PASS', '');
define('MAX_FILE_BYTES', 5 * 1024 * 1024);
define('MAX_FILES_PER_UPLOAD', 10);
define('CONSENT_VERSION', 'v1');

define('UPLOAD_DIR', dirname(__DIR__, 2) . '/storage/uploads');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $secure,
        'samesite' => 'Lax',
    ]);
    session_start();
}
