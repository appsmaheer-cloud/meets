<?php
declare(strict_types=1);

/**
 * Migrasi 8 jadwal meeting Desember 2026 (idempotent).
 * Jalankan: php /var/www/html/scripts/seed_dec_2026.php
 */
require_once __DIR__ . '/../core/db.php';

$pdo = db();

$rows = [
    [
        'request_no' => 'REQ-DEC26-01',
        'email'      => 'mohamadronangwibowo@gmail.com',
        'section'    => 'Budget',
        'user_name'  => 'Mohamad Ronang Wibowo (Budget)',
        'room_id'    => 1,
        'room_name'  => 'Ruang Meeting Besar',
        'tujuan'     => 'Closing Audit Internal',
        'start_at'   => '2026-12-01 13:00:00',
        'end_at'     => '2026-12-01 17:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-963',
        'email'      => 'fahrizalrinaldi01@gmail.com',
        'section'    => 'PROC',
        'user_name'  => 'Fahrizal',
        'room_id'    => 1,
        'room_name'  => 'Ruang Meeting Besar',
        'tujuan'     => 'Meeting',
        'start_at'   => '2026-12-02 10:00:00',
        'end_at'     => '2026-12-02 12:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-958',
        'email'      => 'handayani.catur1202@gmail.com',
        'section'    => 'TAM',
        'user_name'  => 'Catur Handayani',
        'room_id'    => 2,
        'room_name'  => 'Ruang Meeting Kecil',
        'tujuan'     => 'Meeting',
        'start_at'   => '2026-12-01 14:00:00',
        'end_at'     => '2026-12-01 16:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-DEC26-02',
        'email'      => 'veronicalouisashirly@gmail.com',
        'section'    => 'Finance',
        'user_name'  => 'Defiandra Pratiwi (Finance), Shirly (Finance), Effendi',
        'room_id'    => 2,
        'room_name'  => 'Ruang Meeting Kecil',
        'tujuan'     => 'Meeting dengan OCBC',
        'start_at'   => '2026-12-02 10:00:00',
        'end_at'     => '2026-12-02 11:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-958-2',
        'email'      => 'handayani.catur1202@gmail.com',
        'section'    => 'TAM',
        'user_name'  => 'Catur Handayani',
        'room_id'    => 2,
        'room_name'  => 'Ruang Meeting Kecil',
        'tujuan'     => 'Meeting',
        'start_at'   => '2026-12-02 16:00:00',
        'end_at'     => '2026-12-02 17:00:00',
        'pakai_zoom' => 1,
    ],
    [
        'request_no' => 'REQ-DEC26-03',
        'email'      => 'mohamadronangwibowo@gmail.com',
        'section'    => 'Budget',
        'user_name'  => 'Mohamad Ronang Wibowo (Budget)',
        'room_id'    => 2,
        'room_name'  => 'Ruang Meeting Kecil',
        'tujuan'     => 'Pembahan Realisasi Budget capex',
        'start_at'   => '2026-12-03 13:00:00',
        'end_at'     => '2026-12-03 17:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-963-2',
        'email'      => 'fahrizalrinaldi01@gmail.com',
        'section'    => 'PROC',
        'user_name'  => 'Fahrizal',
        'room_id'    => 1,
        'room_name'  => 'Ruang Meeting Besar',
        'tujuan'     => 'Meeting',
        'start_at'   => '2026-12-03 14:00:00',
        'end_at'     => '2026-12-03 15:00:00',
        'pakai_zoom' => 0,
    ],
    [
        'request_no' => 'REQ-966',
        'email'      => 'ekawidhyasmara1@gmail.com',
        'section'    => 'PROC',
        'user_name'  => 'Eka Widi',
        'room_id'    => 1,
        'room_name'  => 'Ruang Meeting Besar',
        'tujuan'     => 'Meeting',
        'start_at'   => '2026-12-03 16:00:00',
        'end_at'     => '2026-12-03 17:00:00',
        'pakai_zoom' => 0,
    ],
];

$findUser = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
$ins = $pdo->prepare(
    'INSERT INTO meeting_bookings
      (request_no, user_id, user_name, user_email, section, room_id, room_name, tujuan, start_at, end_at, pakai_zoom, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'Confirmed\')
     ON CONFLICT (request_no) DO NOTHING'
);

$inserted = 0;
foreach ($rows as $r) {
    $findUser->execute([$r['email']]);
    $uid = $findUser->fetchColumn();
    $ins->execute([
        $r['request_no'],
        $uid ? (int)$uid : null,
        $r['user_name'],
        $r['email'],
        $r['section'],
        $r['room_id'],
        $r['room_name'],
        $r['tujuan'],
        $r['start_at'],
        $r['end_at'],
        $r['pakai_zoom'],
    ]);
    if ($ins->rowCount() > 0) {
        $inserted++;
    }
}

echo "Migrasi selesai: {$inserted} jadwal baru ditambahkan (dari " . count($rows) . " data).\n";
