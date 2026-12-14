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
