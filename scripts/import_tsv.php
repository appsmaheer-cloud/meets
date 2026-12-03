<?php
declare(strict_types=1);

/**
 * Skrip Impor Data Historis Meeting dari TSV (Copy-Paste Google Sheets / Forms)
 * Jalankan di VPS:
 *   sudo docker compose exec meeting_app php /var/www/html/scripts/import_tsv.php /var/www/html/scripts/bookings.tsv
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Skrip ini hanya boleh dijalankan lewat CLI.');
}

require_once dirname(__DIR__) . '/core/bootstrap.php';

$file = (string)($argv[1] ?? '');
if ($file === '' || !is_file($file)) {
    fwrite(STDERR, "Pemakaian: php import_tsv.php <path_ke_file.tsv>\n");
    exit(1);
}

function parse_id_datetime(string $s): ?string
{
    $s = trim($s);
    if ($s === '') {
        return null;
    }
    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})\s+(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $s, $m)) {
        $dt = sprintf('%04d-%02d-%02d %02d:%02d:%02d', (int)$m[3], (int)$m[2], (int)$m[1], (int)$m[4], (int)$m[5], (int)($m[6] ?? 0));
        return strtotime($dt) !== false ? $dt : null;
    }
    $ts = strtotime($s);
    return $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
}

$pdo = db();
$emailToUser = [];
foreach ($pdo->query('SELECT id, LOWER(email) AS em, nama FROM users') as $r) {
    if ($r['em'] !== '') {
        $emailToUser[(string)$r['em']] = $r;
    }
}

$raw = file_get_contents($file);
// Parse TSV multiline quotes safely via SplFileObject / fgetcsv
$fh = fopen($file, 'rb');
$header = fgetcsv($fh, 0, "\t");

$sql = $pdo->prepare(
    "INSERT INTO meeting_bookings
     (request_no, user_id, user_name, user_email, section, room_id, room_name, tujuan,
      start_at, end_at, pakai_zoom, room_note, status, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON CONFLICT (request_no) DO UPDATE SET
       room_name = EXCLUDED.room_name,
       tujuan = EXCLUDED.tujuan,
       start_at = EXCLUDED.start_at,
       end_at = EXCLUDED.end_at,
       status = EXCLUDED.status,
       updated_at = NOW()"
);

$ok = 0;
$skip = 0;
$idx = 0;
while (($cols = fgetcsv($fh, 0, "\t")) !== false) {
    $idx++;
    if (count($cols) < 8) {
        $skip++;
        continue;
    }
    $created = parse_id_datetime((string)($cols[0] ?? '')) ?? date('Y-m-d H:i:s');
    $email = strtolower(trim((string)($cols[1] ?? '')));
    $section = substr(trim((string)($cols[2] ?? '')), 0, 120);
    $person = substr(trim((string)($cols[3] ?? '')), 0, 120);
    $support = trim((string)($cols[4] ?? ''));
    $tujuan = substr(trim((string)($cols[5] ?? '')), 0, 255);
    $startAt = parse_id_datetime((string)($cols[6] ?? ''));
    $endAt = parse_id_datetime((string)($cols[7] ?? ''));
    $note = substr(trim((string)($cols[8] ?? '')), 0, 255);
    $reqRaw = trim((string)($cols[11] ?? ''));
    $uniqRaw = trim((string)($cols[12] ?? ''));
    $finalSt = strtolower(trim((string)($cols[13] ?? 'Approved')));

    if (!$startAt || !$endAt) {
        $skip++;
        continue;
    }
    if (strtotime($endAt) <= strtotime($startAt)) {
        $endAt = date('Y-m-d H:i:s', strtotime($startAt) + 3600);
    }

    $roomName = 'Ruang Meeting Besar';
    $roomId = 1;
    if (stripos($support, 'kecil') !== false) {
        $roomName = 'Ruang Meeting Kecil';
        $roomId = 2;
    } elseif (stripos($support, 'virtual') !== false || (stripos($support, 'zoom') !== false && stripos($support, 'besar') === false && stripos($support, 'kecil') === false)) {
        $roomName = 'Ruang Meeting Virtual';
        $roomId = 3;
    }

    $pakaiZoom = (stripos($support, 'zoom') !== false || stripos($note, 'zoom') !== false) ? 1 : 0;
    $status = preg_match('/reject|cancel/i', $finalSt) ? 'Cancelled' : 'Confirmed';

    $uRow = $emailToUser[$email] ?? null;
    $uid = $uRow ? (int)$uRow['id'] : null;
    $uName = $uRow ? (string)$uRow['nama'] : ($person !== '' ? explode(',', $person)[0] : 'Karyawan');
    $reqNo = 'MR-TSV-' . ($uniqRaw !== '' ? $uniqRaw : ($reqRaw !== '' ? $reqRaw : $idx)) . '-' . $idx;

    $sql->execute([
        substr($reqNo, 0, 40),
        $uid,
        substr(trim($uName), 0, 120),
        $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
        $section,
        $roomId,
        $roomName,
        $tujuan,
        $startAt,
        $endAt,
        $pakaiZoom,
        $note,
        $status,
        $created,
    ]);
    $ok++;
}
fclose($fh);
echo "Impor TSV selesai: {$ok} jadwal disimpan, {$skip} baris dilewati.\n";
