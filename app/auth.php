<?php
declare(strict_types=1);

// Signing in to the CMS. Accounts are the users of the work_order database, found by NIK;
// only the NIKs listed under 'admins' in the settings are let in.

const LOGIN_MAX_FAILS = 5;
const LOGIN_LOCK_SECONDS = 600;

function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    // The cookie is only sent to the CMS folder. The other applications live on the same address
    // under their own folders, and never get to see it.
    $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php')), '/') . '/';
    session_name('ictportal');
    session_set_cookie_params(['lifetime' => 0, 'path' => $folder, 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

/** Every form post carries the session's token; a post without it is refused. */
function csrf_check(): void
{
    session_boot();
    $sent = (string) ($_POST['csrf'] ?? '');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('Permintaan tidak sah. Muat ulang halaman lalu coba lagi.');
    }
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/** A message for the next page shown, read once. */
function flash(string $text, string $kind = 'ok'): void
{
    session_boot();
    $_SESSION['flash'] = ['text' => $text, 'kind' => $kind];
}

function take_flash(): ?array
{
    session_boot();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function is_admin(int $nik): bool
{
    return in_array($nik, config()['admins'], true);
}

/** The signed-in admin, or null. A session left idle too long, or whose NIK lost access, ends. */
function current_user(): ?array
{
    session_boot();
    $user = $_SESSION['user'] ?? null;
    if (!$user) return null;

    $idle = time() - (int) ($_SESSION['seen'] ?? 0);
    if ($idle > config()['idle_minutes'] * 60 || !is_admin((int) $user['nik'])) {
        unset($_SESSION['user'], $_SESSION['seen']);
        if ($idle > config()['idle_minutes'] * 60) flash('Sesi berakhir karena tidak ada aktivitas. Silakan masuk kembali.', '');
        return null;
    }
    $_SESSION['seen'] = time();
    return $user;
}

function require_admin(): array
{
    $user = current_user();
    if (!$user) redirect('login.php');
    return $user;
}

function sign_out(): void
{
    session_boot();
    $_SESSION = [];
    session_regenerate_id(true);
}

/* Failed sign-ins are counted per address and NIK, in small files outside the web root. */
function throttle_file(string $nik): string
{
    $dir = sys_get_temp_dir() . '/ictportal-login';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    return $dir . '/' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $nik) . '.json';
}

function throttle_state(string $nik): array
{
    $state = json_decode((string) @file_get_contents(throttle_file($nik)), true);
    if (!is_array($state) || time() - (int) ($state['first'] ?? 0) > LOGIN_LOCK_SECONDS) return ['first' => time(), 'fails' => 0];
    return $state;
}

function throttle_wait(string $nik): int
{
    $state = throttle_state($nik);
    if ($state['fails'] < LOGIN_MAX_FAILS) return 0;
    return max(0, LOGIN_LOCK_SECONDS - (time() - $state['first']));
}

function throttle_fail(string $nik): void
{
    $state = throttle_state($nik);
    $state['fails']++;
    @file_put_contents(throttle_file($nik), json_encode($state), LOCK_EX);
}

function throttle_clear(string $nik): void
{
    @unlink(throttle_file($nik));
}

/**
 * Tries to sign in. Returns null when it worked, otherwise the message to show.
 * The password is the one of the work_order account (bcrypt, as Laravel stores it).
 */
function attempt_login(string $nik, string $password): ?string
{
    session_boot();
    $wrong = 'NIK atau password salah.';
    if (!preg_match('/^\d{1,9}$/', $nik) || $password === '') return $wrong;

    $wait = throttle_wait($nik);
    if ($wait > 0) return 'Terlalu banyak percobaan. Coba lagi dalam ' . (int) ceil($wait / 60) . ' menit.';

    try {
        $found = db()->prepare('SELECT id, name, nik, password, flg_aktif FROM users WHERE nik = ?');
        $found->execute([(int) $nik]);
        $rows = $found->fetchAll();
    } catch (Throwable $error) {
        error_log('ICT portal: sign-in could not reach the database: ' . $error->getMessage());
        return 'Tidak bisa terhubung ke database. Coba lagi sebentar lagi.';
    }

    // A NIK can sit on more than one row; the password decides which one it is.
    $user = null;
    foreach ($rows as $row) {
        if (password_verify($password, (string) $row['password'])) {
            $user = $row;
            break;
        }
    }
    // Same work whether or not the NIK exists, so the answer time does not tell them apart.
    if (!$rows) password_verify($password, '$2y$10$j4dNaSG4Kpp91k6J1aWQNe0bW7mwnFkMO3Ao55LQBy39g1QtqMRqi');

    if (!$user) {
        throttle_fail($nik);
        return $wrong;
    }
    if ((int) $user['flg_aktif'] !== 1) return 'Akun ini tidak aktif.';
    if (!is_admin((int) $user['nik'])) return 'Akun ini tidak punya akses ke CMS.';

    throttle_clear($nik);
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $user['id'], 'name' => (string) $user['name'], 'nik' => (int) $user['nik']];
    $_SESSION['seen'] = time();
    unset($_SESSION['csrf']);
    return null;
}
