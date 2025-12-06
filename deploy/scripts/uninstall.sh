#!/bin/bash
#
# Vajar LMS - Uninstall Script
# Completely removes Vajar LMS from the server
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

echo -e "${RED}"
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║                    ⚠️  UNINSTALL WARNING                       ║"
echo "╠═══════════════════════════════════════════════════════════════╣"
echo "║  This will PERMANENTLY DELETE:                                ║"
echo "║                                                               ║"
echo "║  • All Docker containers and images                          ║"
echo "║  • All database data                                         ║"
echo "║  • All uploaded files                                        ║"
echo "║  • All configuration files                                   ║"
echo "║                                                               ║"
echo "║  THIS ACTION CANNOT BE UNDONE!                                ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo -e "${NC}"

read -p "Are you sure you want to uninstall? Type 'UNINSTALL' to confirm: " CONFIRM

if [ "$CONFIRM" != "UNINSTALL" ]; then
    log "Uninstall cancelled"
    exit 0
fi

# Ask about backup
read -p "Create a backup before uninstalling? [Y/n]: " CREATE_BACKUP
CREATE_BACKUP=${CREATE_BACKUP:-Y}

if [[ "$CREATE_BACKUP" =~ ^[Yy]$ ]]; then
    log "Creating final backup..."
    
    if [ -f "${APP_DIR}/docker-compose.yml" ]; then
        cd "$APP_DIR"
        
        TIMESTAMP=$(date +%Y%m%d_%H%M%S)
        BACKUP_FILE="${BACKUP_DIR}/final_backup_${TIMESTAMP}.sql.gz"
        
        docker compose exec -T mysql mysqldump \
            -u root \
            -p"$(grep DB_ROOT_PASSWORD .env | cut -d '=' -f2)" \
            --single-transaction \
            vajar_lms 2>/dev/null | gzip > "$BACKUP_FILE" || true
        
        log "✓ Backup saved to: $BACKUP_FILE"
    fi
fi

log "Stopping and removing containers..."
cd "$APP_DIR" 2>/dev/null && docker compose down -v 2>/dev/null || true

log "Removing Docker volumes..."
docker volume rm lms-app_mysql_data lms-app_redis_data lms-app_app_storage lms-app_app_public 2>/dev/null || true

log "Removing application directory..."
rm -rf "$APP_DIR"

log "Removing Nginx configuration..."
DOMAIN=$(grep server_name /etc/nginx/sites-available/* 2>/dev/null | grep -v default | head -1 | awk '{print $3}' | tr -d ';')
if [ -n "$DOMAIN" ]; then
    rm -f "/etc/nginx/sites-available/${DOMAIN}"
    rm -f "/etc/nginx/sites-available/${DOMAIN}-temp"
    rm -f "/etc/nginx/sites-enabled/${DOMAIN}"
fi

log "Reloading Nginx..."
systemctl reload nginx 2>/dev/null || true

log "Removing CLI tool..."
rm -f /usr/local/bin/lms

log "Removing cron jobs..."
crontab -l 2>/dev/null | grep -v "lms backup" | grep -v "certbot renew" | crontab - 2>/dev/null || true

# Ask about keeping backups
read -p "Remove backup directory ($BACKUP_DIR)? [y/N]: " REMOVE_BACKUPS
if [[ "$REMOVE_BACKUPS" =~ ^[Yy]$ ]]; then
    rm -rf "$BACKUP_DIR"
    log "✓ Backups removed"
else
    log "Backups preserved at: $BACKUP_DIR"
fi

echo -e "\n${GREEN}"
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║              ✅ UNINSTALL COMPLETED                           ║"
echo "╠═══════════════════════════════════════════════════════════════╣"
echo "║  Vajar LMS has been removed from this server.                 ║"
echo "║                                                               ║"
echo "║  Note: Docker and Nginx are still installed.                  ║"
echo "║  To remove them:                                              ║"
echo "║    apt remove docker-ce docker-ce-cli nginx                   ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo -e "${NC}"
