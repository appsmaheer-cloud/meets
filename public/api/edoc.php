<?php
declare(strict_types=1);

/**
 * API Khusus Modul E-DOC (Dokumen Keluar, Dokumen Masuk, Kode GS & Handover)
 * PostgreSQL 16 + PDO + RBAC + CSRF
 * Endpoint: POST /api/edoc.php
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

$ALLOWED_STATUS = ['Diajukan', 'Diterima GS', 'Dalam Pengiriman', 'Terkirim', 'Dibatalkan'];

try {
    $pdo = db();

    handle_shared_action($pdo, $action, $in);

    if ($action === 'getEdocList') {
        $u = require_auth($pdo);
        if (!$u['isGs'] && !user_can_module($u, 'edoc-out') && !user_can_module($u, 'edoc-in')) {
            json_err('Akun Anda belum memiliki akses ke modul E-DOC. Hubungi Admin GS.', 403);
        }

        if ($u['isGs']) {
            $st = $pdo->query(
                "SELECT id, doc_no, direction, user_id, sender_name, section, doc_title, doc_type,
                        urgency, recipient_name, recipient_company, recipient_address, recipient_phone,
                        destination_city, delivery_type, courier_type, courier_name, tracking_no,
                        storage_loc, status, notes, received_by,
                        TO_CHAR(received_at, 'YYYY-MM-DD HH24:MI:SS') AS received_at,
                        TO_CHAR(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
                 FROM edoc_requests
                 ORDER BY id DESC
                 LIMIT 1000"
            );
            json_ok($st->fetchAll());
        } else {
            $st = $pdo->prepare(
                "SELECT id, doc_no, direction, user_id, sender_name, section, doc_title, doc_type,
                        urgency, recipient_name, recipient_company, recipient_address, recipient_phone,
                        destination_city, delivery_type, courier_type, courier_name, tracking_no,
                        storage_loc, status, notes, received_by,
                        TO_CHAR(received_at, 'YYYY-MM-DD HH24:MI:SS') AS received_at,
                        TO_CHAR(created_at, 'YYYY-MM-DD HH24:MI:SS') AS created_at
                 FROM edoc_requests
                 WHERE (direction = 'outbound' AND (user_id = ? OR LOWER(sender_name) = LOWER(?)))
                    OR (direction = 'inbound'  AND LOWER(recipient_name) LIKE LOWER(?))
                 ORDER BY id DESC
                 LIMIT 500"
            );
            $st->execute([$u['id'], $u['nama'], '%' . $u['nama'] . '%']);
            json_ok($st->fetchAll());
        }
    }

    if ($action === 'submitEdoc') {
        $u = require_auth($pdo);
        require_csrf();
        if (!$u['isGs'] && !user_can_module($u, 'edoc-out')) {
            json_err('Akun Anda belum memiliki akses untuk mengirim dokumen keluar.', 403);
        }

        $title = trim((string)($in['doc_title'] ?? ''));
        $recName = trim((string)($in['recipient_name'] ?? ''));
        if ($title === '' || mb_strlen($title) > 255) {
            json_err('Perihal dokumen wajib diisi (maks 255 karakter).', 400);
        }
        if ($recName === '' || mb_strlen($recName) > 120) {
            json_err('Nama penerima wajib diisi.', 400);
        }

        $deliveryType = trim((string)($in['delivery_type'] ?? 'Ekspedisi / Paket'));
        $isOb = ($deliveryType === 'OB / Messenger GS');
        $prefix = $isOb ? 'GS-EDOC-OB-' : 'GS-EDOC-';
        $docNo = $prefix . date('Ymd') . '-' . random_int(100, 999);

        $ins = $pdo->prepare(
            "INSERT INTO edoc_requests
             (doc_no, direction, user_id, sender_name, section, doc_title, doc_type, urgency,
              recipient_name, recipient_company, recipient_address, recipient_phone,
              destination_city, delivery_type, courier_type, status)
             VALUES (?, 'outbound', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Diajukan')
             RETURNING id"
        );
        $ins->execute([
            $docNo,
            $u['id'],
            $u['nama'],
            $u['section'],
            $title,
            substr(trim((string)($in['doc_type'] ?? 'Dokumen / Berkas')), 0, 80),
            substr(trim((string)($in['urgency'] ?? 'Biasa')), 0, 40),
            $recName,
            substr(trim((string)($in['recipient_company'] ?? '')), 0, 160),
            trim((string)($in['recipient_address'] ?? '')),
            substr(trim((string)($in['recipient_phone'] ?? '')), 0, 40),
            substr(trim((string)($in['destination_city'] ?? '')), 0, 100),
            substr($deliveryType, 0, 60),
            substr(trim((string)($in['courier_type'] ?? '')), 0, 80),
        ]);
        $newId = (int)$ins->fetchColumn();

        audit_log($pdo, $u, 'create_edoc_out', 'edoc', $docNo, $deliveryType);
        json_ok(['id' => $newId, 'doc_no' => $docNo, 'message' => 'Dokumen keluar berhasil didaftarkan.']);
    }

    if ($action === 'submitEdocInbound' || $action === 'submitBatchEdocInbound') {
        $gs = require_gs($pdo);
        require_csrf();

        $items = (isset($in['items']) && is_array($in['items'])) ? $in['items'] : [$in];
        if (count($items) === 0 || count($items) > 30) {
            json_err('Jumlah item paket masuk harus antara 1 sampai 30.', 400);
        }

        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare(
                "INSERT INTO edoc_requests
                 (doc_no, direction, user_id, sender_name, section, doc_title, recipient_name,
                  tracking_no, storage_loc, status)
                 VALUES (?, 'inbound', ?, ?, ?, ?, ?, ?, ?, 'Tiba di GS')"
            );
            $created = [];
            foreach ($items as $it) {
                if (!is_array($it)) {
                    continue;
                }
                $rec = trim((string)($it['recipient_name'] ?? ''));
                $title = trim((string)($it['doc_title'] ?? ''));
                if ($rec === '' || $title === '') {
                    $pdo->rollBack();
                    json_err('Penerima dan perihal paket masuk wajib diisi.', 400);
                }
                $docNo = 'EDOC-IN-' . date('Ymd') . '-' . random_int(1000, 9999);
                $ins->execute([
                    $docNo,
                    $gs['id'],
                    substr(trim((string)($it['sender_name'] ?? 'Kurir / Ekspedisi')), 0, 120),
                    $gs['section'],
                    substr($title, 0, 255),
                    substr($rec, 0, 120),
                    substr(trim((string)($it['tracking_no'] ?? '')), 0, 80),
                    substr(trim((string)($it['storage_loc'] ?? 'Meja GS')), 0, 80),
                ]);
                $created[] = $docNo;
            }
            $pdo->commit();

            audit_log($pdo, $gs, 'create_edoc_in', 'edoc', implode(',', array_slice($created, 0, 3)), count($created) . ' paket masuk');
            json_ok(['created' => $created, 'message' => count($created) . ' paket masuk berhasil dicatat.']);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    if ($action === 'submitEdocHandover') {
        $gs = require_gs($pdo);
        require_csrf();

        $id = (int)($in['id'] ?? 0);
        $receivedBy = trim((string)($in['received_by'] ?? ''));
        if ($id <= 0 || $receivedBy === '') {
            json_err('ID dokumen dan nama pengambil wajib diisi.', 400);
        }

        $upd = $pdo->prepare(
            "UPDATE edoc_requests
             SET status = 'Sudah Diserahkan', received_by = ?, received_at = NOW(), updated_at = NOW()
             WHERE id = ? AND direction = 'inbound'"
        );
        $upd->execute([substr($receivedBy, 0, 120), $id]);
        if ($upd->rowCount() === 0) {
            json_err('Dokumen masuk tidak ditemukan.', 404);
        }

        audit_log($pdo, $gs, 'handover_edoc_in', 'edoc', (string)$id, 'Diserahkan ke ' . $receivedBy);
        json_ok(['message' => 'Serah terima paket berhasil dicatat.']);
    }

    if ($action === 'updateEdocStatus') {
        $gs = require_gs($pdo);
        require_csrf();

        $id = (int)($in['id'] ?? 0);
        $status = trim((string)($in['status'] ?? ''));
        if ($id <= 0 || !in_array($status, $ALLOWED_STATUS, true)) {
            json_err('ID dokumen atau status pengiriman tidak valid.', 400);
        }

        $upd = $pdo->prepare(
            "UPDATE edoc_requests
             SET status = ?, tracking_no = ?, courier_name = ?, notes = ?, updated_at = NOW()
             WHERE id = ?"
        );
        $upd->execute([
            $status,
            substr(trim((string)($in['tracking_no'] ?? '')), 0, 80),
            substr(trim((string)($in['courier_name'] ?? '')), 0, 120),
            substr(trim((string)($in['notes'] ?? '')), 0, 255),
            $id,
        ]);
        if ($upd->rowCount() === 0) {
            json_err('Dokumen tidak ditemukan.', 404);
        }

        audit_log($pdo, $gs, 'update_edoc_status', 'edoc', (string)$id, "Status=$status");
        json_ok(['message' => 'Status dokumen berhasil diperbarui.']);
    }

    json_err('Action tidak dikenal pada API E-DOC.', 404);
} catch (PDOException $e) {
    error_log('[edoc.php PDO] ' . $e->getMessage());
    json_err('Terjadi kesalahan database. Silakan coba lagi.', 500);
} catch (Throwable $e) {
    error_log('[edoc.php] ' . $e->getMessage());
    json_err('Terjadi kesalahan server.', 500);
}
