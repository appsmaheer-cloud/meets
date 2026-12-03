#!/usr/bin/env bash
# Backup otomatis harian MariaDB — retensi 14 hari
# Pasang di crontab: 0 2 * * * /var/www/pns-portal/scripts/backup_db.sh

set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
ENV_FILE="${APP_DIR}/.env"
BACKUP_DIR="${APP_DIR}/storage/backups"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "File .env tidak ditemukan di ${ENV_FILE}" >&2
  exit 1
fi

# Baca variabel DB dari .env secara aman
DB_HOST=$(grep -E '^DB_HOST=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')
DB_NAME=$(grep -E '^DB_NAME=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')
DB_USER=$(grep -E '^DB_USER=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')
DB_PASS=$(grep -E '^DB_PASS=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')

mkdir -p "$BACKUP_DIR"
chmod 750 "$BACKUP_DIR"

STAMP=$(date +"%Y%m%d_%H%M%S")
OUT_FILE="${BACKUP_DIR}/${DB_NAME}_${STAMP}.sql.gz"

MYSQL_PWD="$DB_PASS" mysqldump -h "${DB_HOST:-127.0.0.1}" -u "$DB_USER" \
  --single-transaction --routines --triggers "$DB_NAME" | gzip -9 > "$OUT_FILE"

chmod 640 "$OUT_FILE"

# Hapus backup lebih dari 14 hari
find "$BACKUP_DIR" -name "${DB_NAME}_*.sql.gz" -type f -mtime +14 -delete
echo "Backup selesai: ${OUT_FILE}"
