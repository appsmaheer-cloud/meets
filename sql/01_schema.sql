-- =====================================================================
-- Skema Database Aplikasi Meeting — Maheer Apps (MariaDB 11)
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+07:00';

-- 1. Tabel Pengguna & Hak Akses
CREATE TABLE IF NOT EXISTS users (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nik             VARCHAR(32)  NULL,
  nama            VARCHAR(120) NOT NULL,
  email           VARCHAR(160) NULL,
  section         VARCHAR(120) NOT NULL DEFAULT '',
  role            ENUM('user','gs','admin') NOT NULL DEFAULT 'user',
  allowed_modules VARCHAR(160) NOT NULL DEFAULT 'meeting',
  pin_hash        VARCHAR(255) NOT NULL,
  is_default_pin  TINYINT(1)   NOT NULL DEFAULT 1,
  is_active       TINYINT(1)   NOT NULL DEFAULT 1,
  created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_nik (nik),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_nama (nama),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Pemesanan Ruang Meeting
CREATE TABLE IF NOT EXISTS meeting_bookings (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_no   VARCHAR(40)  NOT NULL,
  user_id      INT UNSIGNED NULL,
  user_name    VARCHAR(120) NOT NULL,
  user_email   VARCHAR(160) NULL,
  section      VARCHAR(120) NOT NULL DEFAULT '',
  room_id      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  room_name    VARCHAR(80)  NOT NULL,
  tujuan       VARCHAR(255) NOT NULL DEFAULT '',
  start_at     DATETIME     NOT NULL,
  end_at       DATETIME     NOT NULL,
  pakai_zoom   TINYINT(1)   NOT NULL DEFAULT 0,
  room_note    VARCHAR(255) NOT NULL DEFAULT '',
  status       ENUM('Confirmed','Cancelled') NOT NULL DEFAULT 'Confirmed',
  cancelled_by VARCHAR(120) NULL,
  cancelled_at DATETIME     NULL,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_meeting_reqno (request_no),
  KEY idx_meeting_room_time (room_name, status, start_at, end_at),
  KEY idx_meeting_start (start_at),
  KEY idx_meeting_user (user_id, user_name),
  CONSTRAINT fk_meeting_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Rate-Limit Percobaan Login
CREATE TABLE IF NOT EXISTS login_attempts (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_address   VARCHAR(45)  NOT NULL,
  identifier   VARCHAR(160) NOT NULL,
  attempted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_login_ip_time (ip_address, attempted_at),
  KEY idx_login_id_time (identifier, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Jejak Audit Mutasi Data
CREATE TABLE IF NOT EXISTS audit_logs (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  actor_id    INT UNSIGNED NULL,
  actor_name  VARCHAR(120) NOT NULL DEFAULT '',
  action      VARCHAR(60)  NOT NULL,
  entity_type VARCHAR(40)  NOT NULL,
  entity_id   VARCHAR(64)  NOT NULL DEFAULT '',
  summary     VARCHAR(255) NOT NULL DEFAULT '',
  ip_address  VARCHAR(45)  NOT NULL DEFAULT '',
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_audit_time (created_at),
  KEY idx_audit_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
