<?php
require_once __DIR__ . '/config.php';

/**
 * The SQLite file must live outside the web root.
 * Order of resolution: MENU_DB env var, one level above the app folder,
 * two levels above, then a local fallback used for development only.
 */
function db_path()
{
    if (getenv('MENU_DB')) {
        return getenv('MENU_DB');
    }
    // Two levels above the app folder is always outside the web root:
    // locally C:\xampp\menu.db, on the host ~/menu.db (one level above public_html).
    $candidates = [
        dirname(__DIR__, 3) . '/menu.db',   // host: home dir, outside public_html; local: C:\xampp
        dirname(__DIR__, 2) . '/menu.db',
        dirname(__DIR__) . '/menu.db',
        __DIR__ . '/menu.db',
    ];
    foreach ($candidates as $file) {
        if (is_file($file)) {
            return $file;
        }
    }
    return $candidates[0];
}

function db()
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . db_path());
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
    return $pdo;
}

/** Escape for HTML output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($value)
{
    return CURRENCY . number_format((float) $value, 2);
}

/** One URL per page, e.g. index.php?page=menu */
function url($page = 'home', array $params = [])
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

function redirect($page = 'home', array $params = [])
{
    header('Location: ' . url($page, $params));
    exit;
}

function post($key, $default = '')
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function query_param($key, $default = null)
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
}

/**
 * Start the session with hardened cookie flags.
 * HttpOnly blocks JavaScript access; SameSite=Lax blocks cross-site POSTs;
 * Secure is enabled automatically on HTTPS (including the host port 4040).
 */
function start_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 4040;
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** CSRF token bound to the current session. */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input for every POST form. */
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Verify the submitted token; reject mismatches with 403. */
function csrf_check()
{
    $sent = (string) ($_POST['csrf_token'] ?? '');
    $expected = (string) ($_SESSION['csrf_token'] ?? '');
    if ($expected === '' || !hash_equals($expected, $sent)) {
        http_response_code(403);
        redirect('home');
    }
}

/** Remember that this session is allowed to view the given order. */
function grant_order($id)
{
    $id = (int) $id;
    if (empty($_SESSION['granted_orders']) || !is_array($_SESSION['granted_orders'])) {
        $_SESSION['granted_orders'] = [];
    }
    if (!in_array($id, $_SESSION['granted_orders'], true)) {
        $_SESSION['granted_orders'][] = $id;
    }
}

/**
 * Whether the current session may view an order.
 * Staff are exempt; a customer may see orders granted after checkout/lookup,
 * or an order whose email matches the logged-in customer.
 */
function order_accessible($order)
{
    if (empty($order)) {
        return false;
    }
    if (!empty($_SESSION['staff'])) {
        return true;
    }
    $id = (int) $order['id'];
    if (!empty($_SESSION['granted_orders']) && in_array($id, $_SESSION['granted_orders'], true)) {
        return true;
    }
    $customer = $_SESSION['customer'] ?? null;
    if (!empty($customer['email']) && $customer['email'] === ($order['customer_email'] ?? '')) {
        return true;
    }
    return false;
}
