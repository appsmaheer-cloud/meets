<?php
declare(strict_types=1);

/**
 * Bootstrap keamanan, konfigurasi .env, sesi HttpOnly, CSRF,
 * rate-limiting login, RBAC server-side, dan audit log.
 */

define('APP_ROOT', dirname(__DIR__));

// 1. Load .env (tanpa dependensi eksternal)
function load_env(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $val = trim(substr($line, $pos + 1));
        if ($key === '') {
            continue;
        }
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            $val = substr($val, 1, -1);
        }
        if (getenv($key) === false) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

function env_get(string $key, string $default = ''): string
{
    $v = getenv($key);
    return ($v === false) ? $default : (string)$v;
}

load_env(APP_ROOT . DIRECTORY_SEPARATOR . '.env');
date_default_timezone_set(env_get('APP_TIMEZONE', 'Asia/Jakarta'));

// Error handling aman: jangan pernah bocorkan stack trace ke pengguna
ini_set('display_errors', '0');
ini_set('log_errors', '1');
$logDir = APP_ROOT . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}
if (is_dir($logDir) && is_writable($logDir)) {
    ini_set('error_log', $logDir . DIRECTORY_SEPARATOR . 'php_error.log');
}

require_once __DIR__ . '/db.php';

// 2. Init API HTTP headers & Session (hanya untuk request web, bukan CLI)
function init_api_request(): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    // CORS ketat hanya jika APP_URL dikonfigurasi dan cocok
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $appUrl = rtrim(env_get('APP_URL', ''), '/');
    if ($origin !== '' && $appUrl !== '' && strcasecmp($origin, $appUrl) === 0) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
    }

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || ((int)($_SERVER['SERVER_PORT'] ?? 80) === 443);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name('PNS_GS_SID');
        session_set_cookie_params([
            'lifetime' => 60 * 60 * 12, // 12 jam
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function client_ip(): string
{
    // Hanya percaya REMOTE_ADDR untuk rate limit agar tidak bisa di-spoof header
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function json_ok(mixed $data = null, int $status = 200): never
{
    http_response_code($status);
    echo json_encode(['ok' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_err(string $message, int $status = 400): never
{
    http_response_code($status);
    echo json_encode(['ok' => false, 'error' => $message], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_input(): array
{
    $raw = file_get_contents('php://input', false, null, 0, 262144);
    if ($raw === false || trim($raw) === '') {
        return $_POST ?: [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        json_err('Format payload JSON tidak valid.', 400);
    }
    return $decoded;
}

function require_csrf(): void
{
    $header = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
    if ($sessionToken === '' || $header === '' || !hash_equals($sessionToken, $header)) {
        json_err('Token keamanan sesi tidak valid. Silakan muat ulang halaman.', 403);
    }
}

// 3. Autentikasi & RBAC Server-Side
function format_user_session(array $row): array
{
    $role = strtolower((string)($row['role'] ?? 'user'));
    $isAdmin = ($role === 'admin');
    $isGs = ($role === 'gs' || $isAdmin);
    $mods = trim((string)($row['allowed_modules'] ?? ''));
    if ($mods === '') {
        $mods = $isAdmin ? 'meeting,edoc-out,edoc-in,admin' : ($isGs ? 'meeting,edoc-out,edoc-in' : 'meeting');
    }
    return [
        'id'              => (int)$row['id'],
        'nik'             => (string)($row['nik'] ?? ''),
        'nama'            => (string)($row['nama'] ?? ''),
        'email'           => (string)($row['email'] ?? ''),
        'section'         => (string)($row['section'] ?? ''),
        'role'            => $role,
        'isAdmin'         => $isAdmin,
        'isGs'            => $isGs,
        'allowed_modules' => $mods,
        'isDefaultPin'    => ((int)($row['is_default_pin'] ?? 0) === 1),
        'csrfToken'       => (string)($_SESSION['csrf_token'] ?? ''),
    ];
}

function current_user(PDO $pdo): ?array
{
    $uid = (int)($_SESSION['pns_uid'] ?? 0);
    if ($uid <= 0) {
        return null;
    }
    $st = $pdo->prepare('SELECT * FROM users WHERE id = ? AND is_active = 1 LIMIT 1');
    $st->execute([$uid]);
    $row = $st->fetch();
    if (!$row) {
        unset($_SESSION['pns_uid']);
        return null;
    }
    return format_user_session($row);
}

function require_auth(PDO $pdo): array
{
    $u = current_user($pdo);
    if (!$u) {
        json_err('Sesi Anda telah berakhir. Silakan login kembali.', 401);
    }
    return $u;
}

function require_admin(PDO $pdo): array
{
    $u = require_auth($pdo);
    if (!$u['isAdmin']) {
        json_err('Akses ditolak: fitur ini khusus Admin GS.', 403);
    }
    return $u;
}

function require_gs(PDO $pdo): array
{
    $u = require_auth($pdo);
    if (!$u['isGs']) {
        json_err('Akses ditolak: fitur ini khusus Admin / Petugas GS.', 403);
    }
    return $u;
}

function user_can_module(array $u, string $module): bool
{
    if ($u['isAdmin'] || $u['isGs']) {
        return true;
    }
    $mods = array_map('trim', explode(',', strtolower((string)$u['allowed_modules'])));
    return in_array(strtolower($module), $mods, true);
}

// 4. Rate Limiting Login (maks 10 gagal / 15 menit)
function check_login_rate_limit(PDO $pdo, string $identifier): void
{
    $ip = client_ip();
    $st = $pdo->prepare(
        "SELECT COUNT(*) FROM login_attempts
         WHERE (ip_address = ? OR identifier = ?)
           AND attempted_at >= (NOW() - INTERVAL '15 minutes')"
    );
    $st->execute([$ip, strtolower($identifier)]);
    if ((int)$st->fetchColumn() >= 10) {
        json_err('Terlalu banyak percobaan login gagal. Coba lagi dalam 15 menit.', 429);
    }
}

function record_login_failure(PDO $pdo, string $identifier): void
{
    $st = $pdo->prepare('INSERT INTO login_attempts (ip_address, identifier, attempted_at) VALUES (?, ?, NOW())');
    $st->execute([client_ip(), substr(strtolower($identifier), 0, 160)]);
    // Bersihkan record lama > 1 hari secara ringan
    $pdo->exec("DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL '1 day')");
}

function clear_login_failures(PDO $pdo, string $identifier): void
{
    $st = $pdo->prepare('DELETE FROM login_attempts WHERE ip_address = ? AND identifier = ?');
    $st->execute([client_ip(), substr(strtolower($identifier), 0, 160)]);
}

// 5. Audit Trail (tanpa data sensitif)
function audit_log(PDO $pdo, ?array $actor, string $action, string $entityType, string $entityId, string $summary): void
{
    try {
        $st = $pdo->prepare(
            'INSERT INTO audit_logs (actor_id, actor_name, action, entity_type, entity_id, summary, ip_address)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $actor ? (int)$actor['id'] : null,
            $actor ? substr((string)$actor['nama'], 0, 120) : 'system',
            substr($action, 0, 60),
            substr($entityType, 0, 40),
            substr($entityId, 0, 64),
            substr($summary, 0, 255),
            client_ip(),
        ]);
    } catch (Throwable $e) {
        error_log('[audit_log] ' . $e->getMessage());
    }
}

// 6. Handler Auth Bersama untuk meeting.php & edoc.php
function handle_shared_action(PDO $pdo, string $action, array $in): bool
{
    if ($action === 'getMe') {
        $u = current_user($pdo);
        json_ok([
            'authenticated' => $u !== null,
            'user'          => $u,
            'csrfToken'     => (string)($_SESSION['csrf_token'] ?? ''),
        ]);
    }

    if ($action === 'logout') {
        $u = current_user($pdo);
        if ($u) {
            audit_log($pdo, $u, 'logout', 'user', (string)$u['id'], 'Logout sesi');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        json_ok(['loggedOut' => true]);
    }

    if ($action === 'getMasterOptions') {
        // Hanya kirim kolom minimal untuk dropdown pilih nama (tanpa email/pin_hash/NIK penuh)
        $rows = $pdo->query(
            'SELECT nama, section, role FROM users WHERE is_active = 1 ORDER BY nama ASC'
        )->fetchAll();
        $users = array_map(static function (array $r): array {
            $role = strtolower((string)$r['role']);
            return [
                'nama'    => (string)$r['nama'],
                'section' => (string)$r['section'],
                'role'    => $role,
                'isAdmin' => $role === 'admin',
                'isGs'    => $role === 'gs' || $role === 'admin',
            ];
        }, $rows);
        json_ok(['users' => $users]);
    }

    if ($action === 'verifyPin') {
        $ident = trim((string)($in['email'] ?? $in['nik'] ?? $in['nama'] ?? ''));
        $pin = trim((string)($in['pin'] ?? ''));
        if ($ident === '' || $pin === '') {
            json_err('Nama/NIK dan PIN wajib diisi.', 400);
        }

        check_login_rate_limit($pdo, $ident);

        $st = $pdo->prepare(
            'SELECT * FROM users
             WHERE is_active = 1
               AND (LOWER(nama) = LOWER(?) OR LOWER(email) = LOWER(?) OR nik = ?)
             LIMIT 1'
        );
        $st->execute([$ident, $ident, $ident]);
        $row = $st->fetch();

        if (!$row || !password_verify($pin, (string)$row['pin_hash'])) {
            record_login_failure($pdo, $ident);
            json_err('Nama/NIK atau PIN salah.', 401);
        }

        clear_login_failures($pdo, $ident);
        session_regenerate_id(true);
        $_SESSION['pns_uid'] = (int)$row['id'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $user = format_user_session($row);
        audit_log($pdo, $user, 'login', 'user', (string)$user['id'], 'Login berhasil');
        json_ok($user);
    }

    if ($action === 'changePin') {
        $u = require_auth($pdo);
        require_csrf();

        $oldPin = trim((string)($in['oldPin'] ?? ''));
        $newPin = trim((string)($in['newPin'] ?? ''));
        if ($oldPin === '' || strlen($newPin) < 4 || strlen($newPin) > 12) {
            json_err('PIN baru harus 4–12 karakter.', 400);
        }
        if ($newPin === '1234') {
            json_err('PIN baru tidak boleh sama dengan PIN default (1234).', 400);
        }

        $st = $pdo->prepare('SELECT pin_hash FROM users WHERE id = ? LIMIT 1');
        $st->execute([$u['id']]);
        $curHash = (string)$st->fetchColumn();
        if (!password_verify($oldPin, $curHash)) {
            json_err('PIN lama yang Anda masukkan salah!', 400);
        }

        $newHash = password_hash($newPin, PASSWORD_BCRYPT);
        $upd = $pdo->prepare('UPDATE users SET pin_hash = ?, is_default_pin = 0 WHERE id = ?');
        $upd->execute([$newHash, $u['id']]);

        audit_log($pdo, $u, 'change_pin', 'user', (string)$u['id'], 'Perubahan PIN mandiri');
        json_ok(['message' => 'PIN berhasil diperbarui.']);
    }

    return false;
}
