#!/usr/bin/env bash
# Backup otomatis harian PostgreSQL (via container meeting_db) — retensi 14 hari
# Pasang di crontab host VPS: 0 2 * * * /opt/maheerapps/meeting/scripts/backup_db.sh

set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
ENV_FILE="${APP_DIR}/.env"
BACKUP_DIR="${APP_DIR}/storage/backups"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "File .env tidak ditemukan di ${ENV_FILE}" >&2
  exit 1
fi

DB_NAME=$(grep -E '^DB_NAME=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')
DB_USER=$(grep -E '^DB_USER=' "$ENV_FILE" | head -n1 | cut -d'=' -f2- | tr -d '"'\''')

mkdir -p "$BACKUP_DIR"
chmod 750 "$BACKUP_DIR"

STAMP=$(date +"%Y%m%d_%H%M%S")
OUT_FILE="${BACKUP_DIR}/${DB_NAME:-maheer_meeting}_${STAMP}.sql.gz"

cd "$APP_DIR"
docker compose exec -T meeting_db pg_dump -U "${DB_USER:-meeting_app}" "${DB_NAME:-maheer_meeting}" | gzip -9 > "$OUT_FILE"
chmod 640 "$OUT_FILE"

find "$BACKUP_DIR" -name "*.sql.gz" -type f -mtime +14 -delete
echo "Backup PostgreSQL selesai: ${OUT_FILE}"
