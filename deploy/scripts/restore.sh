#!/bin/bash
#
# Vajar LMS - Restore Script
# Restores from a backup archive
#

set -e

APP_DIR="/opt/lms-app"
BACKUP_DIR="/opt/lms-backups"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check arguments
if [ -z "$1" ]; then
    echo "Usage: $0 <backup_file.tar.gz>"
    echo ""
    echo "Available backups:"
    ls -lh "$BACKUP_DIR"/*.tar.gz 2>/dev/null || echo "  No backups found"
    exit 1
fi

BACKUP_FILE="$1"

# Check if file exists
if [ ! -f "$BACKUP_FILE" ]; then
    # Try with backup dir prefix
    if [ -f "${BACKUP_DIR}/${BACKUP_FILE}" ]; then
        BACKUP_FILE="${BACKUP_DIR}/${BACKUP_FILE}"
    else
        log_error "Backup file not found: $BACKUP_FILE"
        exit 1
    fi
fi

log "Restoring from: $BACKUP_FILE"

# Confirm
read -p "This will overwrite current data. Continue? [y/N]: " CONFIRM
if [[ ! "$CONFIRM" =~ ^[Yy]$ ]]; then
    log "Restore cancelled"
    exit 0
fi

cd "$APP_DIR"

# Load environment
if [ -f .env ]; then
    export $(grep -E '^DB_' .env | xargs)
fi

# Extract backup
TEMP_DIR=$(mktemp -d)
log "Extracting backup..."
tar -xzf "$BACKUP_FILE" -C "$TEMP_DIR"

# Find the backup folder
BACKUP_FOLDER=$(ls "$TEMP_DIR")
BACKUP_PATH="${TEMP_DIR}/${BACKUP_FOLDER}"

# Stop queue and scheduler
log "Stopping background services..."
docker compose stop queue scheduler 2>/dev/null || true

# 1. Restore database
if [ -f "${BACKUP_PATH}/database.sql.gz" ]; then
    log "Restoring database..."
    gunzip -c "${BACKUP_PATH}/database.sql.gz" | docker compose exec -T mysql mysql \
        -u root \
        -p"${DB_ROOT_PASSWORD}" \
        vajar_lms
    log "✓ Database restored"
else
    log_warn "No database backup found"
fi

# 2. Restore uploads
if [ -f "${BACKUP_PATH}/uploads.tar.gz" ]; then
    log "Restoring uploads..."
    docker compose exec -T app rm -rf /var/www/html/public/storages/*
    cat "${BACKUP_PATH}/uploads.tar.gz" | docker compose exec -T app tar -xzf - -C /
    log "✓ Uploads restored"
else
    log_warn "No uploads backup found"
fi

# 3. Restore storage
if [ -f "${BACKUP_PATH}/storage.tar.gz" ]; then
    log "Restoring storage..."
    cat "${BACKUP_PATH}/storage.tar.gz" | docker compose exec -T app tar -xzf - -C /
    log "✓ Storage restored"
else
    log_warn "No storage backup found"
fi

# 4. Fix permissions
log "Fixing permissions..."
docker compose exec -T app chown -R www-data:www-data /var/www/html/storage
docker compose exec -T app chown -R www-data:www-data /var/www/html/public/storages
docker compose exec -T app chmod -R 2775 /var/www/html/storage
docker compose exec -T app chmod -R 2775 /var/www/html/public/storages

# 5. Clear caches
log "Clearing caches..."
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache

# 6. Restart services
log "Restarting services..."
docker compose up -d queue scheduler

# Cleanup
rm -rf "$TEMP_DIR"

log "✓ Restore complete!"
