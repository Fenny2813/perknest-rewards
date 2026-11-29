<?php
declare(strict_types=1);

function envv(string $key, string $default = ''): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

define('DB_HOST', envv('DB_HOST', '127.0.0.1'));
define('DB_PORT', envv('DB_PORT', '3307')); // WAMP MariaDB commonly uses 3307; change to your active DB port.
define('DB_NAME', envv('DB_NAME', 'perknest'));
define('DB_USER', envv('DB_USER', 'root'));
define('DB_PASS', envv('DB_PASS', ''));
define('ADMIN_EMAIL', envv('ADMIN_EMAIL', 'owner@example.com'));
define('ADMIN_PASSWORD_HASH', envv('ADMIN_PASSWORD_HASH', '$2y$12$mptk.R91cq3WmDsOBXLVfu24/xhYRUDVzSJwPFrrkwiUOek6zmkay'));
define('APP_TIMEZONE', envv('APP_TIMEZONE', 'Asia/Kolkata'));

date_default_timezone_set(APP_TIMEZONE);

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function start_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']), 'samesite'=>'Lax']);
        session_start();
    }
}

function csrf(): string {
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    start_session();
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(403); exit('Security token invalid. Refresh and try again.');
    }
}

function e($value): string {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function require_customer(): void {
    start_session();
    if (empty($_SESSION['customer_id'])) { header('Location: login.php'); exit; }
}

function require_admin(): void {
    start_session();
    if (empty($_SESSION['admin'])) { header('Location: admin/login.php'); exit; }
}

function points_balance(PDO $pdo, int $customerId): int {
    $s = $pdo->prepare('SELECT COALESCE(SUM(points_delta),0) FROM points_ledger WHERE customer_id=?');
    $s->execute([$customerId]);
    return (int)$s->fetchColumn();
}
