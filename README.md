# Maheer Apps — Ruang Meeting (PHP 8.3 + Docker + MariaDB)

Aplikasi reservasi Ruang Meeting berbasis **PHP 8.3** dan **MariaDB 11** yang dijalankan melalui **Docker Compose** di balik **Nginx Proxy Manager (NPM)** pada `https://meeting.maheerapps.my.id`.

## Struktur Proyek
```text
├── Dockerfile              # PHP 8.3 + Apache (DocumentRoot: /var/www/html/public, Port: 80)
├── docker-compose.yml      # Service meeting_app + meeting_db (internal) + koneksi ke NPM
├── .env.example            # Template environment variables
├── core/
│   ├── bootstrap.php       # Sesi HttpOnly, CSRF, Rate Limit Login, RBAC, Audit Log
│   └── db.php              # Koneksi PDO (prepared statements)
├── public/
│   ├── index.php           # Halaman utama Ruang Meeting
│   ├── admin.php           # Portal Admin (Pengguna & Akses)
│   └── api/meeting.php     # API JSON Meeting & Users (port internal 80)
├── sql/
│   └── 01_schema.sql       # Otomatis dijalankan MariaDB saat volume pertama dibuat
└── scripts/
    ├── sync_from_gas.php   # Migrasi data dari Google Sheets (CLI)
    └── backup_db.sh        # Backup database harian
```

## Ringkasan Alur Deploy di VPS (`/opt/maheerapps/meeting`)
1. Clone repository ke `/opt/maheerapps/meeting/`
2. Salin `.env.example` menjadi `.env`, isi `NPM_NETWORK`, `DB_PASS`, dan `DB_ROOT_PASS`
3. Jalankan `docker compose up -d --build`
4. Di Nginx Proxy Manager, arahkan `meeting.maheerapps.my.id` ke `http://meeting_app:80` lalu aktifkan SSL Let's Encrypt.
