<?php
// Shared application bootstrap: secure session defaults, database and reusable helpers.
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true, 'secure'=>$https, 'samesite'=>'Lax']);
    session_start();
}
$cfg = dirname(__DIR__) . '/config.php';

if (!file_exists($cfg)) {
    $cfg = dirname(__DIR__) . '/config.example.php';
}

if (!file_exists($cfg)) {
    http_response_code(500);
    exit('Configuration file not found.');
}

require_once $cfg;


function db(): PDO {
    static $pdo;

    if (!$pdo) {
        $dsn = 'mysql:host=' . DB_HOST
             . ';port=' . DB_PORT
             . ';dbname=' . DB_NAME
             . ';charset=utf8mb4';

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // Enable certificate verification for TiDB Cloud.
        if (defined('DB_SSL_CA') && DB_SSL_CA !== '') {
            $options[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }

        if (defined('DB_SSL_CA') && DB_SSL_CA !== '') {
    error_log(
        'BlueCoat CA check: exists='
        . (file_exists(DB_SSL_CA) ? 'yes' : 'no')
        . ', readable='
        . (is_readable(DB_SSL_CA) ? 'yes' : 'no')
        . ', size='
        . (file_exists(DB_SSL_CA) ? filesize(DB_SSL_CA) : 0)
    );
}
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    return $pdo;
}


function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function check_token(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('This form expired. Please go back, refresh and try again.');
    }
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = [$message, $type];
}

function showflash(): void {
    if (!empty($_SESSION['flash'])) {
        [$message, $type] = $_SESSION['flash'];
        unset($_SESSION['flash']);

        echo '<div class="alert ' . e($type) . '">' . e($message) . '</div>';
    }
}

function customer(): bool {
    return !empty($_SESSION['customer_id']);
}

function admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

function require_customer(): void {
    if (!customer()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    if (!admin_logged_in()) {
        header('Location: ../login.php');
        exit;
    }
}

function photos(array $files): array {
    $saved = [];

    if (empty($files['name'][0])) {
        return $saved;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    foreach ($files['tmp_name'] as $i=>$tmp) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            continue;
        }

        if (($files['size'][$i] ?? PHP_INT_MAX) > MAX_UPLOAD_BYTES || !is_uploaded_file($tmp)) {
            continue;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);

        if (!isset($allowed[$mime]) || !getimagesize($tmp)) {
            continue;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        if (move_uploaded_file($tmp, UPLOAD_DIR . $filename)) {
            $saved[] = $filename;
        }

        if (count($saved) >= 5) {
            break;
        }
    }

    return $saved;
}

function status_label(string $status): string {
    return ucwords(str_replace('_', ' ', $status));
}
