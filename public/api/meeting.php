<?php
declare(strict_types=1);

/**
 * API Khusus Modul Ruang Meeting & Manajemen Pengguna
 * Endpoint: POST /api/meeting.php
 */

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
init_api_request();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_err('Metode HTTP harus POST.', 405);
}

$in = read_json_input();
$action = trim((string)($in['action'] ?? ''));
if ($action === '') {
    json_err('Parameter action wajib diisi.', 400);
}

$ROOM_MAP = [
    'Ruang Meeting Besar'   => 1,
    'Ruang Meeting Kecil'   => 2,
    'Ruang Meeting Virtual' => 3,
    'Ruang Virtual (Zoom)'  => 3,
];

function validate_meeting_slot(array $in, array $roomMap): array
{
    $room = trim((string)($in['room_name'] ?? ''));
    if (!isset($roomMap[$room])) {
        json_err('Ruangan tidak valid. Pilih Ruang Meeting Besar, Kecil, atau Virtual.', 400);
    }

    $date = trim((string)($in['date'] ?? ''));
    $startT = trim((string)($in['start_time'] ?? ''));
    $endT = trim((string)($in['end_time'] ?? ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        json_err('Format tanggal tidak valid (harus YYYY-MM-DD).', 400);
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $startT) || !preg_match('/^\d{2}:\d{2}$/', $endT)) {
        json_err('Format jam mulai/selesai tidak valid (harus HH:MM).', 400);
    }

    $startAt = "$date $startT:00";
    $endAt = "$date $endT:00";
    $tsStart = strtotime($startAt);
    $tsEnd = strtotime($endAt);
    if ($tsStart === false || $tsEnd === false || $tsEnd <= $tsStart) {
        json_err('Jam selesai harus lebih besar dari jam mulai.', 400);
    }

    $tujuan = trim((string)($in['tujuan'] ?? ''));
    if ($tujuan === '' || mb_strlen($tujuan) > 255) {
        json_err('Tujuan meeting wajib diisi (maks 255 karakter).', 400);
    }

    $pakaiZoom = !empty($in['pakai_zoom']) || stripos($room, 'Virtual') !== false ? 1 : 0;

    return [
        'room_id'    => $roomMap[$room],
        'room_name'  => $room,
        'start_at'   => $startAt,
        'end_at'     => $endAt,
        'tujuan'     => $tujuan,
        'pakai_zoom' => $pakaiZoom,
    ];
}

try {
    $pdo = db();

    // Tangani action auth bersama (getMe, logout, getMasterOptions, verifyPin, changePin)
    handle_shared_action($pdo, $action, $in);

    if ($action === 'getDashboard') {
        $u = require_auth($pdo);
        $st = $pdo->query(
            "SELECT id, request_no, user_id, user_name, section, room_id, room_name,
                    tujuan, TO_CHAR(start_at, 'YYYY-MM-DD HH24:MI:SS') AS start_at,
                    TO_CHAR(end_at, 'YYYY-MM-DD HH24:MI:SS') AS end_at,
                    pakai_zoom, room_note, status, cancelled_by,
                    TO_CHAR(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
             FROM meeting_bookings
             ORDER BY start_at DESC
             LIMIT 2000"
        );
        json_ok(['recentRows' => $st->fetchAll()]);
    }

    if ($action === 'submitBooking') {
        $u = require_auth($pdo);
        require_csrf();
        $slot = validate_meeting_slot($in, $ROOM_MAP);

        $pdo->beginTransaction();
        try {
            $chk = $pdo->prepare(
                "SELECT request_no, user_name FROM meeting_bookings
                 WHERE room_name = ? AND status = 'Confirmed'
                   AND start_at < ? AND end_at > ?
                 LIMIT 1 FOR UPDATE"
            );
            $chk->execute([$slot['room_name'], $slot['end_at'], $slot['start_at']]);
            $conflict = $chk->fetch();
            if ($conflict) {
                $pdo->rollBack();
                json_err('Bentrok jadwal: ruangan sudah dipesan oleh ' . $conflict['user_name'] . ' pada jam tersebut.', 409);
            }

            $reqNo = 'MR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $ins = $pdo->prepare(
                "INSERT INTO meeting_bookings
                 (request_no, user_id, user_name, user_email, section, room_id, room_name,
                  tujuan, start_at, end_at, pakai_zoom, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')"
            );
            $ins->execute([
                $reqNo,
                $u['id'],
                $u['nama'],
                $u['email'] ?: null,
                $u['section'],
                $slot['room_id'],
                $slot['room_name'],
                $slot['tujuan'],
                $slot['start_at'],
                $slot['end_at'],
                $slot['pakai_zoom'],
            ]);
            $pdo->commit();

            audit_log($pdo, $u, 'create_booking', 'meeting', $reqNo, $slot['room_name'] . ' ' . $slot['start_at']);
            json_ok(['request_no' => $reqNo, 'message' => 'Booking berhasil disimpan.']);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    if ($action === 'rescheduleBooking') {
        $u = require_auth($pdo);
        require_csrf();
        $reqNo = trim((string)($in['request_no'] ?? ''));
        if ($reqNo === '') {
            json_err('Nomor booking tidak ditemukan.', 400);
        }
        $slot = validate_meeting_slot($in, $ROOM_MAP);

        $pdo->beginTransaction();
        try {
            $curSt = $pdo->prepare('SELECT * FROM meeting_bookings WHERE request_no = ? LIMIT 1 FOR UPDATE');
            $curSt->execute([$reqNo]);
            $cur = $curSt->fetch();
            if (!$cur) {
                $pdo->rollBack();
                json_err('Data booking tidak ditemukan.', 404);
            }
            $isOwner = ((int)$cur['user_id'] === $u['id'])
                || (strcasecmp((string)$cur['user_name'], $u['nama']) === 0);
            if (!$isOwner && !$u['isAdmin']) {
                $pdo->rollBack();
                json_err('Anda tidak memiliki izin mengubah jadwal milik karyawan lain.', 403);
            }

            $chk = $pdo->prepare(
                "SELECT request_no, user_name FROM meeting_bookings
                 WHERE room_name = ? AND status = 'Confirmed'
                   AND request_no <> ?
                   AND start_at < ? AND end_at > ?
                 LIMIT 1 FOR UPDATE"
            );
            $chk->execute([$slot['room_name'], $reqNo, $slot['end_at'], $slot['start_at']]);
            $conflict = $chk->fetch();
            if ($conflict) {
                $pdo->rollBack();
                json_err('Bentrok jadwal dengan ' . $conflict['user_name'] . ' pada jam tersebut.', 409);
            }

            $upd = $pdo->prepare(
                "UPDATE meeting_bookings
                 SET room_id = ?, room_name = ?, start_at = ?, end_at = ?, tujuan = ?, pakai_zoom = ?
                 WHERE request_no = ?"
            );
            $upd->execute([
                $slot['room_id'],
                $slot['room_name'],
                $slot['start_at'],
                $slot['end_at'],
                $slot['tujuan'],
                $slot['pakai_zoom'],
                $reqNo,
            ]);
            $pdo->commit();

            audit_log($pdo, $u, 'reschedule_booking', 'meeting', $reqNo, $slot['room_name'] . ' ' . $slot['start_at']);
            json_ok(['request_no' => $reqNo, 'message' => 'Jadwal meeting berhasil diperbarui.']);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    if ($action === 'cancelBooking') {
        $u = require_auth($pdo);
        require_csrf();
        $reqNo = trim((string)($in['request_no'] ?? ''));
        if ($reqNo === '') {
            json_err('Nomor booking wajib diisi.', 400);
        }

        $st = $pdo->prepare('SELECT id, user_id, user_name, status FROM meeting_bookings WHERE request_no = ? LIMIT 1');
        $st->execute([$reqNo]);
        $cur = $st->fetch();
        if (!$cur) {
            json_err('Data booking tidak ditemukan.', 404);
        }
        $isOwner = ((int)$cur['user_id'] === $u['id'])
            || (strcasecmp((string)$cur['user_name'], $u['nama']) === 0);
        if (!$isOwner && !$u['isAdmin']) {
            json_err('Anda tidak memiliki izin membatalkan jadwal milik karyawan lain.', 403);
        }

        $upd = $pdo->prepare(
            "UPDATE meeting_bookings
             SET status = 'Cancelled', cancelled_by = ?, cancelled_at = NOW()
             WHERE request_no = ?"
        );
        $upd->execute([$u['nama'], $reqNo]);

        audit_log($pdo, $u, 'cancel_booking', 'meeting', $reqNo, 'Pembatalan booking');
        json_ok(['message' => 'Booking berhasil dibatalkan.']);
    }

    if ($action === 'getAdminUsers') {
        require_admin($pdo);
        $rows = $pdo->query(
            'SELECT id, nik, nama, email, section, role, allowed_modules, is_active, is_default_pin
             FROM users ORDER BY nama ASC'
        )->fetchAll();
        $out = array_map(static function (array $r): array {
            $role = strtolower((string)$r['role']);
            return [
                'id'              => (int)$r['id'],
                'nik'             => (string)($r['nik'] ?? ''),
                'nama'            => (string)$r['nama'],
                'email'           => (string)($r['email'] ?? ''),
                'section'         => (string)$r['section'],
                'role'            => $role,
                'isAdmin'         => $role === 'admin',
                'isGs'            => $role === 'gs' || $role === 'admin',
                'allowed_modules' => (string)$r['allowed_modules'],
                'is_active'       => (int)$r['is_active'] === 1,
            ];
        }, $rows);
        json_ok($out);
    }

    if ($action === 'saveUser') {
        $admin = require_admin($pdo);
        require_csrf();

        $id = (int)($in['id'] ?? 0);
        $nik = trim((string)($in['nik'] ?? ''));
        $nama = trim((string)($in['nama'] ?? ''));
        $email = trim((string)($in['email'] ?? ''));
        $section = trim((string)($in['section'] ?? ''));
        $role = strtolower(trim((string)($in['role'] ?? 'user')));
        if (!in_array($role, ['user', 'gs', 'admin'], true)) {
            $role = 'user';
        }
        $mods = trim((string)($in['allowed_modules'] ?? 'meeting'));
        if ($nama === '' || mb_strlen($nama) > 120) {
            json_err('Nama karyawan wajib diisi (maks 120 karakter).', 400);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_err('Format email tidak valid.', 400);
        }

        // Cari user existing berdasarkan id > 0, lalu nik, lalu email, lalu nama
        $targetId = 0;
        if ($id > 0) {
            $targetId = $id;
        } elseif ($nik !== '') {
            $q = $pdo->prepare('SELECT id FROM users WHERE nik = ? LIMIT 1');
            $q->execute([$nik]);
            $targetId = (int)$q->fetchColumn();
        } elseif ($email !== '') {
            $q = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
            $q->execute([$email]);
            $targetId = (int)$q->fetchColumn();
        } else {
            $q = $pdo->prepare('SELECT id FROM users WHERE LOWER(nama) = LOWER(?) LIMIT 1');
            $q->execute([$nama]);
            $targetId = (int)$q->fetchColumn();
        }

        if ($targetId > 0) {
            if ($targetId === $admin['id'] && $role !== 'admin') {
                json_err('Tidak dapat menurunkan peran akun Admin yang sedang Anda gunakan sendiri.', 400);
            }
            $upd = $pdo->prepare(
                'UPDATE users SET nik = ?, nama = ?, email = ?, section = ?, role = ?, allowed_modules = ?, updated_at = NOW() WHERE id = ?'
            );
            $upd->execute([
                $nik !== '' ? $nik : null,
                $nama,
                $email !== '' ? $email : null,
                $section,
                $role,
                $mods,
                $targetId,
            ]);
            if (!empty($in['reset_pin'])) {
                $rSt = $pdo->prepare('UPDATE users SET pin_hash = ?, is_default_pin = 1 WHERE id = ?');
                $rSt->execute([password_hash('1234', PASSWORD_BCRYPT), $targetId]);
            }
            audit_log($pdo, $admin, 'update_user', 'user', (string)$targetId, "Role=$role; Mods=$mods");
            json_ok(['id' => $targetId, 'message' => 'Akses pengguna berhasil diperbarui.']);
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO users (nik, nama, email, section, role, allowed_modules, pin_hash, is_default_pin)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 1)
                 RETURNING id'
            );
            $ins->execute([
                $nik !== '' ? $nik : null,
                $nama,
                $email !== '' ? $email : null,
                $section,
                $role,
                $mods,
                password_hash('1234', PASSWORD_BCRYPT),
            ]);
            $newId = (int)$ins->fetchColumn();
            audit_log($pdo, $admin, 'create_user', 'user', (string)$newId, "Role=$role");
            json_ok(['id' => $newId, 'message' => 'Pengguna baru berhasil ditambahkan (PIN awal: 1234).']);
        }
    }

    if ($action === 'deleteUser') {
        $admin = require_admin($pdo);
        require_csrf();
        $targetId = (int)($in['id'] ?? 0);
        if ($targetId <= 0) {
            json_err('ID pengguna tidak valid.', 400);
        }
        if ($targetId === (int)$admin['id']) {
            json_err('Tidak dapat menghapus akun Anda sendiri yang sedang aktif.', 400);
        }
        $q = $pdo->prepare('SELECT nama FROM users WHERE id = ? LIMIT 1');
        $q->execute([$targetId]);
        $targetName = $q->fetchColumn();
        if (!$targetName) {
            json_err('Pengguna tidak ditemukan.', 404);
        }
        $del = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $del->execute([$targetId]);
        audit_log($pdo, $admin, 'delete_user', 'user', (string)$targetId, 'Hapus user: ' . (string)$targetName);
        json_ok(['id' => $targetId, 'message' => 'Pengguna "' . (string)$targetName . '" berhasil dihapus.']);
    }

    json_err('Action tidak dikenal pada API Meeting.', 404);
} catch (PDOException $e) {
    error_log('[meeting.php PDO] ' . $e->getMessage());
    json_err('Terjadi kesalahan database. Silakan coba lagi.', 500);
} catch (Throwable $e) {
    error_log('[meeting.php] ' . $e->getMessage());
    json_err('Terjadi kesalahan server.', 500);
}
