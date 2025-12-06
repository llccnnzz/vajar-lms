#!/bin/bash
#
# Vajar LMS - Backup Script
# Creates a full backup of database and uploaded files
#

set -e

APP_DIR="/opt/lms-app"
BACKUP_DIR="/opt/lms-backups"
RETENTION_DAYS=7

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if running as root or with docker access
if ! docker ps &> /dev/null; then
    log_error "Cannot access Docker. Run as root or add user to docker group."
    exit 1
fi

cd "$APP_DIR"

# Load environment variables
if [ -f .env ]; then
    export $(grep -E '^DB_|^APP_' .env | xargs)
fi

TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_NAME="lms_backup_${TIMESTAMP}"
BACKUP_PATH="${BACKUP_DIR}/${BACKUP_NAME}"

log "Starting backup: ${BACKUP_NAME}"

# Create backup directory
mkdir -p "$BACKUP_PATH"

# 1. Backup database
log "Backing up database..."
docker compose exec -T mysql mysqldump \
    -u root \
    -p"${DB_ROOT_PASSWORD}" \
    --single-transaction \
    --routines \
    --triggers \
    vajar_lms > "${BACKUP_PATH}/database.sql"

gzip "${BACKUP_PATH}/database.sql"
log "✓ Database backed up"

# 2. Backup uploaded files
log "Backing up uploaded files..."
docker compose exec -T app tar -czf - /var/www/html/public/storages > "${BACKUP_PATH}/uploads.tar.gz" 2>/dev/null || true
log "✓ Uploads backed up"

# 3. Backup storage files (if needed)
log "Backing up storage files..."
docker compose exec -T app tar -czf - /var/www/html/storage/app > "${BACKUP_PATH}/storage.tar.gz" 2>/dev/null || true
log "✓ Storage backed up"

# 4. Backup environment file
cp "${APP_DIR}/.env" "${BACKUP_PATH}/.env.backup"
log "✓ Environment backed up"

# 5. Create single archive
log "Creating final archive..."
cd "$BACKUP_DIR"
tar -czf "${BACKUP_NAME}.tar.gz" "$BACKUP_NAME"
rm -rf "$BACKUP_PATH"
log "✓ Archive created: ${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"

# 6. Cleanup old backups
log "Cleaning up old backups (keeping ${RETENTION_DAYS} days)..."
find "$BACKUP_DIR" -name "lms_backup_*.tar.gz" -mtime +${RETENTION_DAYS} -delete
log "✓ Cleanup complete"

# Show backup size
BACKUP_SIZE=$(du -h "${BACKUP_DIR}/${BACKUP_NAME}.tar.gz" | cut -f1)
log "Backup complete! Size: ${BACKUP_SIZE}"
log "Location: ${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"
