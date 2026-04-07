<?php
define('SITE_PASSWORD', 'your_password');
define('DB_HOST', 'localhost');
define('DB_NAME', 'photo_library');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('THUMB_DIR', __DIR__ . '/thumbnails/');
define('ENHANCED_DIR', __DIR__ . '/enhanced/');
define('STYLISED_DIR', __DIR__ . '/stylised/');
define('GALLERY_DIR', __DIR__ . '/gallery_files/');
define('GALLERY_THUMB_DIR', __DIR__ . '/gallery_thumbs/');
define('THUMB_WIDTH', 400);
define('CONVERT_BIN', '/usr/bin/convert');

session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function isLoggedIn(): bool {
    return isset($_SESSION['authed']) && $_SESSION['authed'] === true;
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}
