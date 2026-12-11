<?php
declare(strict_types=1);

// Loaded first by every page: settings, the database connection and the other app files.

const APP_DIR = __DIR__;

function config(): array
{
    static $config = null;
    if ($config !== null) return $config;

    $defaults = [
        'db' => ['host' => '127.0.0.1', 'port' => 3306, 'name' => 'work_order', 'user' => '', 'pass' => ''],
        'admins' => [],
        'idle_minutes' => 30,
    ];
    // ICTPORTAL_CONFIG points at another settings file, for a test database.
    $file = getenv('ICTPORTAL_CONFIG') ?: APP_DIR . '/config.local.php';
    $local = is_file($file) ? require $file : [];
    $config = array_replace_recursive($defaults, is_array($local) ? $local : []);
    if (isset($local['admins'])) $config['admins'] = array_map('intval', (array) $local['admins']);
    return $config;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $db = config()['db'];
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['name']);
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    return $pdo;
}

require APP_DIR . '/view.php';
require APP_DIR . '/apps.php';
require APP_DIR . '/auth.php';
