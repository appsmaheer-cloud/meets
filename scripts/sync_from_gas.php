<?php
declare(strict_types=1);

/**
 * Skrip Migrasi CLI: Google Sheets (via GAS) -> PostgreSQL Meeting VPS
 * Jalankan di dalam container app:
 *   docker compose exec meeting_app php /var/www/html/scripts/sync_from_gas.php "URL_GAS"
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Skrip ini hanya boleh dijalankan lewat CLI.');
}

require_once dirname(__DIR__) . '/core/bootstrap.php';

$gasUrl = trim((string)($argv[1] ?? env_get('GAS_MIGRATION_URL', '')));
if ($gasUrl === '' || !str_starts_with($gasUrl, 'https://')) {
    fwrite(STDERR, "ERROR: Isi GAS_MIGRATION_URL di .env atau kirim URL sebagai argumen CLI.\n");
    exit(1);
}

function gas_post(string $url, array $payload): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_HTTPHEADER     => ['Content-Type: text/plain;charset=utf-8'],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($raw === false) {
        throw new RuntimeException('Gagal menghubungi GAS: ' . $err);
    }
    $j = json_decode($raw, true);
    if (!is_array($j) || ($j['ok'] ?? true) === false) {
        throw new RuntimeException('Respon GAS error: ' . (string)($j['error'] ?? 'format tidak dikenal'));
    }
    return $j;
}

function norm_dt(?string $s): ?string
{
    $s = trim((string)$s);
    if ($s === '') {
        return null;
    }
    $ts = strtotime($s);
    return $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
}

$pdo = db();
$defaultPinHash = password_hash('1234', PASSWORD_BCRYPT);

echo "[1/2] Menarik daftar pengguna dari Google Sheets...\n";
$uRes = gas_post($gasUrl, ['action' => 'getMasterOptions']);
$users = $uRes['data']['users'] ?? [];
$userCount = 0;

$findByNik = $pdo->prepare('SELECT id FROM users WHERE nik = ? LIMIT 1');
$findByEmail = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
$findByNama = $pdo->prepare('SELECT id FROM users WHERE LOWER(nama) = LOWER(?) LIMIT 1');

$updUser = $pdo->prepare(
    'UPDATE users SET nik = ?, nama = ?, email = ?, section = ?, role = ?, allowed_modules = ?, updated_at = NOW() WHERE id = ?'
);
$insUser = $pdo->prepare(
    'INSERT INTO users (nik, nama, email, section, role, allowed_modules, pin_hash, is_default_pin)
     VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
);

foreach ($users as $u) {
    $nama = trim((string)($u['nama'] ?? ''));
    if ($nama === '') {
        continue;
    }
    $nik = trim((string)($u['nik'] ?? ''));
    $email = trim((string)($u['email'] ?? ''));
    $section = trim((string)($u['section'] ?? ''));
    $role = !empty($u['isAdmin']) ? 'admin' : (!empty($u['isGs']) ? 'gs' : 'user');
    $mods = trim((string)($u['allowed_modules'] ?? ''));
    if ($mods === '') {
        $mods = $role === 'admin' ? 'meeting,admin' : 'meeting';
    }

    $uid = 0;
    if ($nik !== '') {
        $findByNik->execute([$nik]);
        $uid = (int)$findByNik->fetchColumn();
    }
    if ($uid <= 0 && $email !== '') {
        $findByEmail->execute([$email]);
        $uid = (int)$findByEmail->fetchColumn();
    }
    if ($uid <= 0) {
        $findByNama->execute([$nama]);
        $uid = (int)$findByNama->fetchColumn();
    }

    if ($uid > 0) {
        $updUser->execute([
            $nik !== '' ? $nik : null,
            substr($nama, 0, 120),
            $email !== '' ? substr($email, 0, 160) : null,
            substr($section, 0, 120),
            $role,
            substr($mods, 0, 160),
            $uid,
        ]);
    } else {
        $insUser->execute([
            $nik !== '' ? $nik : null,
            substr($nama, 0, 120),
            $email !== '' ? substr($email, 0, 160) : null,
            substr($section, 0, 120),
            $role,
            substr($mods, 0, 160),
            $defaultPinHash,
        ]);
    }
    $userCount++;
}
echo "      -> {$userCount} pengguna disinkronkan.\n";

$nameToId = [];
foreach ($pdo->query('SELECT id, LOWER(nama) AS nm FROM users') as $row) {
    $nameToId[(string)$row['nm']] = (int)$row['id'];
}

echo "[2/2] Menarik riwayat booking Ruang Meeting...\n";
$bRes = gas_post($gasUrl, ['action' => 'getDashboard', 'userId' => 1]);
$bookings = $bRes['data']['recentRows'] ?? [];
$bkCount = 0;
$bkSkip = 0;

$bSql = $pdo->prepare(
    "INSERT INTO meeting_bookings
     (request_no, user_id, user_name, section, room_id, room_name, tujuan,
      start_at, end_at, pakai_zoom, room_note, status, cancelled_by, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON CONFLICT (request_no) DO UPDATE SET
       room_name = EXCLUDED.room_name,
       tujuan = EXCLUDED.tujuan,
       start_at = EXCLUDED.start_at,
       end_at = EXCLUDED.end_at,
       status = EXCLUDED.status,
       updated_at = NOW()"
);

foreach ($bookings as $idx => $b) {
    $startAt = norm_dt((string)($b['start_at'] ?? ''));
    $endAt = norm_dt((string)($b['end_at'] ?? ''));
    if (!$startAt || !$endAt) {
        $bkSkip++;
        continue;
    }
    $reqNo = trim((string)($b['request_no'] ?? ''));
    if ($reqNo === '') {
        $reqNo = 'MR-MIG-' . str_pad((string)($idx + 1), 5, '0', STR_PAD_LEFT);
    }
    $uName = trim((string)($b['user_name'] ?? 'Karyawan'));
    $uid = $nameToId[strtolower($uName)] ?? null;
    $rName = trim((string)($b['room_name'] ?? 'Ruang Meeting Besar'));
    $rId = stripos($rName, 'kecil') !== false ? 2 : (stripos($rName, 'virtual') !== false || stripos($rName, 'zoom') !== false ? 3 : 1);
    $status = stripos((string)($b['status'] ?? ''), 'cancel') !== false ? 'Cancelled' : 'Confirmed';

    $bSql->execute([
        substr($reqNo, 0, 40),
        $uid,
        substr($uName, 0, 120),
        substr(trim((string)($b['section'] ?? '')), 0, 120),
        $rId,
        substr($rName, 0, 80),
        substr(trim((string)($b['tujuan'] ?? '')), 0, 255),
        $startAt,
        $endAt,
        !empty($b['pakai_zoom']) ? 1 : 0,
        substr(trim((string)($b['room_note'] ?? '')), 0, 255),
        $status,
        substr(trim((string)($b['cancelled_by'] ?? '')), 0, 120) ?: null,
        norm_dt((string)($b['created_at'] ?? '')) ?? date('Y-m-d H:i:s'),
    ]);
    $bkCount++;
}
echo "      -> {$bkCount} jadwal meeting disinkronkan ({$bkSkip} baris tanggal kosong dilewati).\n";
echo "SELESAI!\n";
